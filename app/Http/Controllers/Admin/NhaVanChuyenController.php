<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NhaVanChuyen;
class NhaVanChuyenController extends Controller
{
    // Danh sách nhà vận chuyển
     public function index(Request $request){
        $search = $request->search;

        $shippers = NhaVanChuyen::when($search, function ($query) use ($search) {
            $query->where('NVC_MA', 'like', "%{$search}%")
                ->orWhere('NVC_TEN', 'like', "%{$search}%");
        })->get();

        return view('admin.partners.shipping.index', compact('shippers'));
    }

    // Form tạo mới
    public function create()
    {
        // Lấy nhà vận chuyển mới nhất
        $lastShipper = NhaVanChuyen::orderBy('NVC_MA', 'desc')->first();

        if ($lastShipper) {
            $number = (int) substr($lastShipper->NVC_MA, 3);
            $nextNumber = $number + 1;
        } else {
            $nextNumber = 1;
        }

        $nextNVC = 'NVC' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

        return view('admin.partners.shipping.create', compact('nextNVC'));
    }

    // Lưu mới
   public function store(Request $request)
    {
        $request->validate([
            'NVC_MA' => 'required|unique:NHAVANCHUYEN,NVC_MA',
            'NVC_TEN' => 'required|string|max:100',
            'NVC_CHIPHI' => 'required|integer|min:0',
            'NVC_MOTA' => 'nullable|string|max:200',
        ]);

        NhaVanChuyen::create($request->all());

        return redirect()->route('admin.shipping.index')
                         ->with('success', 'Thêm nhà vận chuyển thành công!');
    }

    // Form sửa
    public function edit($id)
    {
        $shipper = NhaVanChuyen::findOrFail($id);
        return view('admin.partners.shipping.edit', compact('shipper'));
    }

    // Cập nhật
    public function update(Request $request, $id)
    {
        $shipper = NhaVanChuyen::findOrFail($id);

        $request->validate([
            'NVC_TEN' => 'required|string|max:100',
            'NVC_CHIPHI' => 'required|integer|min:0',
            'NVC_MOTA' => 'nullable|string|max:200',
        ]);

        $shipper->update($request->all());

        return redirect()->route('admin.shipping.index')
                         ->with('success', 'Cập nhật nhà vận chuyển thành công!');
    }


    // Xóa
   public function destroy($id)
    {
        $shipper = NhaVanChuyen::findOrFail($id);

        if ($shipper->donvivanchuyen()->count() > 0) {
            return redirect()->route('admin.shipping.index')
                             ->with('error', 'Không thể xóa nhà vận chuyển đã có đơn vận chuyển đang sử dụng!');
        }

        $shipper->delete();

        return redirect()->route('admin.shipping.index')
                         ->with('success', 'Xóa nhà vận chuyển thành công!');
    }
}
