<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NhaSanXuat;

class NhaSanXuatController extends Controller
{
    // Danh sách
    public function index(Request $request)
    {
        $query = NhaSanXuat::query();

        if ($request->search) {
            $query->where('NSX_MA', 'like', "%{$request->search}%")
                  ->orWhere('NSX_TEN', 'like', "%{$request->search}%");
        }

        $producers = $query->orderBy('NSX_MA', 'desc')->get();

        return view('admin.partners.producer.index', compact('producers'));
    }

    // Form create
    public function create()
    {
        $last = NhaSanXuat::orderBy('NSX_MA', 'desc')->first();

        $number = $last ? ((int) substr($last->NSX_MA, 3)) + 1 : 1;

        $nextNSX = 'NSX' . str_pad($number, 2, '0', STR_PAD_LEFT);

        return view('admin.partners.producer.create', compact('nextNSX'));
    }

    // Store
    public function store(Request $request)
    {
        $request->validate([
            'NSX_MA' => 'required|unique:NHASANXUAT,NSX_MA',
            'NSX_TEN' => 'required|string',
        ]);

        NhaSanXuat::create($request->all());

        return redirect()->route('admin.producer.index')
            ->with('success', 'Thêm nhà sản xuất thành công!');
    }

    // Edit
    public function edit($id)
    {
        $producer = NhaSanXuat::findOrFail($id);

        return view('admin.partners.producer.edit', compact('producer'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $producer = NhaSanXuat::findOrFail($id);

        $request->validate([
            'NSX_TEN' => 'required|string',
        ]);

        $producer->update($request->all());

        return redirect()->route('admin.producer.index')
            ->with('success', 'Cập nhật thành công!');
    }

    // Delete
    public function destroy($id)
    {
        $producer = NhaSanXuat::findOrFail($id);

        // Kiểm tra xem nhà sản xuất này đã có sản phẩm nào thuộc về nó chưa
        if ($producer->sanPham()->exists()) {
            return redirect()->route('admin.producer.index')
                ->with('error', 'Không thể xóa nhà sản xuất này vì đã có sản phẩm liên quan!');
        }

        // Nếu không có sản phẩm nào thì xóa bình thường
        $producer->delete();

        return redirect()->route('admin.producer.index')
            ->with('success', 'Xóa nhà sản xuất thành công!');
    }
}