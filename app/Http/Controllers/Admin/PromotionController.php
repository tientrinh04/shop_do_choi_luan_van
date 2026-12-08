<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KhuyenMai;
use App\Models\ChiTietKM;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class PromotionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:nhanvien'); // dùng guard nhân viên
    }

    // Chỉ admin CV000 được thao tác
    private function checkAdmin()
    {
        $user = Auth::guard('nhanvien')->user();
        if (!$user || $user->CV_MA !== 'CV000') {
            abort(403, 'Chỉ admin mới được phép truy cập.');
        }
    }

    // Danh sách khuyến mãi
    public function index(Request $request)
    {
        $this->checkAdmin();

        $search = $request->input('search'); 

        // Eager load quan hệ chiTietKMs để lấy tỉ lệ giảm từ bảng CHITIET_KM
        $query = KhuyenMai::with('chiTietKMs');

        // Nếu có từ khóa tìm kiếm
        if (!empty($search)) {
            $query->where('KM_MA', 'like', "%{$search}%")
                ->orWhere('KM_TEN', 'like', "%{$search}%");
        }

        // Sắp xếp KM_MA theo số sau "KM"
        $promotions = $query->orderByRaw('CAST(SUBSTRING(KM_MA, 3) AS UNSIGNED) ASC')->get();

        return view('admin.promotions.index', compact('promotions', 'search'));
    }

    // Form tạo mới
    public function create()
    {
        $this->checkAdmin();

        // Lấy khuyến mãi mới nhất theo KM_MA
        $lastPromotion = KhuyenMai::orderByRaw('CAST(SUBSTRING(KM_MA, 3) AS UNSIGNED) DESC')->first();

        if ($lastPromotion) {
            $number = (int) substr($lastPromotion->KM_MA, 3);
            $nextNumber = $number + 1;
        } else {
            $nextNumber = 1;
        }

        $nextKM = 'KM' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view('admin.promotions.create', compact('nextKM'));
    }

    // Lưu khuyến mãi mới
    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'KM_MA' => 'required|unique:KHUYENMAI,KM_MA|max:5',
            'KM_TEN' => 'required|string|max:100',
            'KM_TGBD' => 'required|date',
            'KM_TGKT' => 'required|date|after_or_equal:KM_TGBD',
            'KM_TILEGIAM' => 'required|numeric|min:0|max:100',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // 1. Tạo thông tin chung ở bảng KHUYENMAI
                $promotion = KhuyenMai::create([
                    'KM_MA' => $request->KM_MA,
                    'KM_TEN' => $request->KM_TEN,
                    'KM_TGBD' => $request->KM_TGBD,
                    'KM_TGKT' => $request->KM_TGKT,
                ]);

                // 2. Lấy tất cả sản phẩm và thêm vào bảng CHITIET_KM
                $products = DB::table('SANPHAM')->pluck('SP_MA');
                foreach ($products as $spMa) {
                    ChiTietKM::create([
                        'KM_MA' => $promotion->KM_MA,
                        'SP_MA' => $spMa,
                        'CTKM_TLGIAM' => $request->KM_TILEGIAM,
                    ]);
                }
            });

            return redirect()->route('admin.promotions.index')
                             ->with('success', 'Tạo khuyến mãi thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                             ->withInput()
                             ->withErrors(['error' => 'Có lỗi xảy ra: ' . $e->getMessage()]);
        }
    }

    // Form chỉnh sửa
    public function edit(KhuyenMai $promotion)
    {
        $this->checkAdmin();
        
        // Load kèm quan hệ chiTietKMs để truyền dữ liệu tỉ lệ giảm ra form edit
        $promotion->load('chiTietKMs');

        return view('admin.promotions.edit', compact('promotion'));
    }

    // Cập nhật khuyến mãi
    public function update(Request $request, KhuyenMai $promotion)
    {
        $this->checkAdmin();

        $request->validate([
            'KM_TEN' => 'required|string|max:100',
            'KM_TGBD' => 'required|date',
            'KM_TGKT' => 'required|date|after_or_equal:KM_TGBD',
            'KM_TILEGIAM' => 'required|numeric|min:0|max:100',
        ]);

        DB::transaction(function () use ($request, $promotion) {
            // 1. Cập nhật bảng KHUYENMAI
            $promotion->update([
                'KM_TEN' => $request->KM_TEN,
                'KM_TGBD' => $request->KM_TGBD,
                'KM_TGKT' => $request->KM_TGKT,
            ]);

            // 2. Xóa các chi tiết cũ và thêm lại toàn bộ sản phẩm với tỉ lệ giảm mới
            ChiTietKM::where('KM_MA', $promotion->KM_MA)->delete();

            $products = DB::table('SANPHAM')->pluck('SP_MA');
            foreach ($products as $spMa) {
                ChiTietKM::create([
                    'KM_MA' => $promotion->KM_MA,
                    'SP_MA' => $spMa,
                    'CTKM_TLGIAM' => $request->KM_TILEGIAM,
                ]);
            }
        });

        return redirect()->route('admin.promotions.index')
                         ->with('success', 'Cập nhật khuyến mãi thành công!');
    }

    // Xóa khuyến mãi
    public function destroy(KhuyenMai $promotion)
    {
        $this->checkAdmin();

        try {
            DB::transaction(function () use ($promotion) {
                // Xóa các dòng chi tiết liên quan trước
                ChiTietKM::where('KM_MA', $promotion->KM_MA)->delete();
                
                // Sau đó xóa khuyến mãi chính
                $promotion->delete();
            });

            return redirect()->route('admin.promotions.index')
                            ->with('success', 'Xóa khuyến mãi thành công!');
        } catch (QueryException $e) {
            return redirect()->route('admin.promotions.index')
                            ->with('error', 'Không thể xóa khuyến mãi này vì đã có dữ liệu liên quan.');
        }
    }
}