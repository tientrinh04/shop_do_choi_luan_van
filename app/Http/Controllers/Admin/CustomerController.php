<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KhachHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:nhanvien');
    }

    // Chỉ Admin được phép truy cập
    private function checkAdmin()
    {
        $user = Auth::guard('nhanvien')->user();

        if (!$user || $user->CV_MA !== 'CV000') {
            abort(403, 'Chỉ admin mới được phép truy cập.');
        }
    }

    // ==========================
    // Danh sách khách hàng
    // ==========================
    public function index(Request $request)
    {
        $this->checkAdmin();

        $search = $request->search;

        $customers = KhachHang::when($search, function ($query) use ($search) {
                $query->where('KH_MA', 'like', "%{$search}%")
                      ->orWhere('KH_TEN', 'like', "%{$search}%");
            })
            ->orderBy('KH_MA')
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    // ==========================
    // Form sửa
    // ==========================
    public function edit($KH_MA)
    {
        $this->checkAdmin();

        $customer = KhachHang::findOrFail($KH_MA);

        return view('admin.customers.edit', compact('customer'));
    }

    // ==========================
    // Cập nhật
    // ==========================
    public function update(Request $request, $KH_MA)
    {
        $this->checkAdmin();

        $customer = KhachHang::findOrFail($KH_MA);

        $request->validate([
            'KH_TEN'     => 'required|max:255',
            'KH_EMAIL'   => 'required|email|unique:KHACHHANG,KH_EMAIL,' . $KH_MA . ',KH_MA',
            'KH_SDT'     => 'required|max:20',
            'KH_DIACHI'  => 'required|max:255',
            'KH_NGAYDK'  => 'required|date',
            'KH_MATKHAU' => 'nullable|min:6',
            'KH_AVATAR'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'KH_TEN'    => $request->KH_TEN,
            'KH_EMAIL'  => $request->KH_EMAIL,
            'KH_SDT'    => $request->KH_SDT,
            'KH_DIACHI' => $request->KH_DIACHI,
            'KH_NGAYDK' => $request->KH_NGAYDK,
        ];

        if ($request->filled('KH_MATKHAU')) {
            $data['KH_MATKHAU'] = $request->KH_MATKHAU;
        }

        if ($request->hasFile('KH_AVATAR')) {

            if ($customer->KH_AVATAR && file_exists(public_path($customer->KH_AVATAR))) {
                unlink(public_path($customer->KH_AVATAR));
            }

            $file = $request->file('KH_AVATAR');
            $filename = $file->getClientOriginalName();

            $file->move(public_path('images'), $filename);

            $data['KH_AVATAR'] = 'images/' . $filename;
        }

        $customer->update($data);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Cập nhật khách hàng thành công!');
    }

    // ==========================
    // Xóa khách hàng
    // ==========================
    public function destroy($KH_MA)
    {
        $this->checkAdmin();

        $customer = KhachHang::findOrFail($KH_MA);

        DB::beginTransaction();

        try {

            // Lấy tất cả mã giỏ hàng của khách
            $cartIds = DB::table('GIOHANG')
                ->where('KH_MA', $KH_MA)
                ->pluck('GH_MA');

            foreach ($cartIds as $GH_MA) {

                // Xóa chi tiết giỏ hàng
                DB::table('CHITIET_GH')
                    ->where('GH_MA', $GH_MA)
                    ->delete();

                // Xóa hóa đơn (nếu có) - Sửa lại đúng tên bảng HOADON
                DB::table('HOADON')
                    ->where('GH_MA', $GH_MA)
                    ->delete();
            }

            // Xóa giỏ hàng
            DB::table('GIOHANG')
                ->where('KH_MA', $KH_MA)
                ->delete();

            // Xóa khách hàng
            $customer->delete();

            DB::commit();

            return redirect()
                ->route('admin.customers.index')
                ->with('success', 'Xóa khách hàng thành công!');
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route('admin.customers.index')
                ->with('error', 'Không thể xóa khách hàng: ' . $e->getMessage());
        }
    }

    // ==========================
    // Lịch sử mua hàng
    // ==========================
    public function history($KH_MA)
    {
        $this->checkAdmin();

        $customer = KhachHang::findOrFail($KH_MA);

        // Sửa lại tên bảng thành HOADON và GIOHANG viết hoa đúng chuẩn DB của bạn
        $orders = DB::table('HOADON as hd')
            ->join('GIOHANG as gh', 'hd.GH_MA', '=', 'gh.GH_MA')
            ->where('gh.KH_MA', $KH_MA)
            ->select(
                'hd.HD_MA',
                'hd.HD_NGAYLAP',
                'hd.HD_TONGTIEN',
                'hd.HD_TRANGTHAI'
            )
            ->orderByDesc('hd.HD_NGAYLAP')
            ->get();

        return view('admin.customers.history', compact('customer', 'orders'));
    }
}