<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DonVanChuyen;
use App\Models\NhaVanChuyen;
use Illuminate\Support\Facades\DB;

class DonVanChuyenController extends Controller
{
    /**
     * Danh sách đơn vị vận chuyển (hiển thị từ mã lớn mới tạo xuống mã nhỏ: 11, 10, 9 ... 1)
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));
        $shippers = NhaVanChuyen::orderBy('NVC_MA')->get();

        $query = DonVanChuyen::query();

        // Nếu model DonViVanChuyen đã khai báo quan hệ nhaVanChuyen() thì dùng with('nhaVanChuyen')
        if (method_exists(DonVanChuyen::class, 'nhaVanChuyen')) {
            $query->with('nhaVanChuyen');
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('DVC_MA', 'LIKE', "%{$search}%")
                  ->orWhere('DVC_TEN', 'LIKE', "%{$search}%")
                  ->orWhere('DVC_DIACHI', 'LIKE', "%{$search}%")
                  ->orWhere('NVC_MA', 'LIKE', "%{$search}%");
            });
        }

        $donvanchuyen = $query
            ->orderByRaw('CAST(SUBSTRING(DVC_MA, 4) AS UNSIGNED) DESC')
            ->orderByDesc('DVC_MA')
            ->get();

        return view('admin.partners.shipping_order.index', compact(
            'shippers',
            'donvanchuyen',
            'search'
        ));
    }

    /**
     * Form tạo mới
     */
    public function create()
    {
        $shippers = NhaVanChuyen::orderBy('NVC_MA')->get();

        // Tạo mã DVC tự động (VD: DVC01, DVC02..., DVC11)
        $lastDVC = DonVanChuyen::orderByRaw('CAST(SUBSTRING(DVC_MA, 4) AS UNSIGNED) DESC')->first();
        $nextNumber = $lastDVC ? ((int) substr($lastDVC->DVC_MA, 3)) + 1 : 1;
        $nextDVC = 'DVC' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

        return view('admin.partners.shipping_order.create', compact('shippers', 'nextDVC'));
    }

    /**
     * Lưu mới đơn vị vận chuyển
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'DVC_MA'          => 'required|string|max:5|unique:DONVIVANCHUYEN,DVC_MA',
            'NVC_MA'          => 'required|string|max:5|exists:NHAVANCHUYEN,NVC_MA',
            'DVC_TEN'         => 'required|string|max:100',
            'DVC_DIACHI'      => 'nullable|string|max:200',
            'DVC_SDT'         => 'nullable|string|max:15',
            'DVC_TGBD'        => 'nullable|date',
            'DVC_TGHOANTHANH' => 'nullable|date|after_or_equal:DVC_TGBD',
        ], [
            'DVC_MA.required'                => 'Vui lòng nhập mã đơn vị vận chuyển.',
            'DVC_MA.unique'                  => 'Mã đơn vị vận chuyển đã tồn tại.',
            'NVC_MA.required'                => 'Vui lòng chọn nhà vận chuyển.',
            'NVC_MA.exists'                  => 'Nhà vận chuyển không hợp lệ.',
            'DVC_TEN.required'               => 'Vui lòng nhập tên đơn vị vận chuyển.',
            'DVC_TGHOANTHANH.after_or_equal' => 'Ngày hoàn thành phải bằng hoặc sau ngày bắt đầu.',
        ]);

        DonVanChuyen::create($validated);

        return redirect()
            ->route('admin.shipping_order.index')
            ->with('success', 'Thêm đơn vị vận chuyển thành công!');
    }

    /**
     * Form sửa
     */
    public function edit($id)
    {
        $dvc = DonVanChuyen::findOrFail($id);
        $shippers = NhaVanChuyen::orderBy('NVC_MA')->get();

        return view('admin.partners.shipping_order.edit', compact('dvc', 'shippers'));
    }

    /**
     * Cập nhật đơn vị vận chuyển
     */
    public function update(Request $request, $id)
    {
        $dvc = DonVanChuyen::findOrFail($id);

        $validated = $request->validate([
            'NVC_MA'          => 'required|string|max:5|exists:NHAVANCHUYEN,NVC_MA',
            'DVC_TEN'         => 'required|string|max:100',
            'DVC_DIACHI'      => 'nullable|string|max:200',
            'DVC_SDT'         => 'nullable|string|max:15',
            'DVC_TGBD'        => 'nullable|date',
            'DVC_TGHOANTHANH' => 'nullable|date|after_or_equal:DVC_TGBD',
        ], [
            'NVC_MA.required'                => 'Vui lòng chọn nhà vận chuyển.',
            'NVC_MA.exists'                  => 'Nhà vận chuyển không hợp lệ.',
            'DVC_TEN.required'               => 'Vui lòng nhập tên đơn vị vận chuyển.',
            'DVC_TGHOANTHANH.after_or_equal' => 'Ngày hoàn thành phải bằng hoặc sau ngày bắt đầu.',
        ]);

        $dvc->update($validated);

        return redirect()
            ->route('admin.shipping_order.index')
            ->with('success', 'Cập nhật đơn vị vận chuyển thành công!');
    }

    /**
     * Xóa đơn vị vận chuyển
     */
    public function destroy($id)
    {
        $dvc = DonVanChuyen::findOrFail($id);

        // Kiểm tra xem đơn vị vận chuyển có đang được dùng trong hóa đơn không
        $hasOrders = DB::table('HOADON')->where('DVC_MA', $dvc->DVC_MA)->exists();
        if ($hasOrders) {
            return redirect()
                ->route('admin.shipping_order.index')
                ->with('error', 'Không thể xóa vì đơn vị vận chuyển này đã có hóa đơn liên kết!');
        }

        $dvc->delete();

        return redirect()
            ->route('admin.shipping_order.index')
            ->with('success', 'Xóa đơn vị vận chuyển thành công!');
    }
}