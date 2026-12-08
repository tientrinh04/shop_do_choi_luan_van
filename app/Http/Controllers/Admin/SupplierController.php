<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NhaPhanPhoi;

class SupplierController extends Controller
{
    // Hiển thị danh sách nhà phân phối
    public function index(Request $request)
    {
        $query = NhaPhanPhoi::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('NPP_TEN', 'like', "%{$search}%")
                  ->orWhere('NPP_MASO', 'like', "%{$search}%");
        }

        // Sắp xếp theo mã NPP_MASO tăng dần
        $suppliers = $query->orderBy('NPP_MASO', 'asc')->paginate(10);

        return view('admin.inventory.suppliers.index', [
            'suppliers' => $suppliers,
            'search' => $request->search,
        ]);
    }

    // Thêm nhà phân phối
    public function create()
    {
        // Lấy nhà phân phối mới nhất theo mã
        $lastSupplier = NhaPhanPhoi::orderBy('NPP_MASO', 'desc')->first();

        if ($lastSupplier) {
            // Lấy số từ mã NPP_MASO
            $number = (int) substr($lastSupplier->NPP_MASO, 3);
            $nextNumber = $number + 1;
        } else {
            $nextNumber = 1;
        }

        $nextNPP = 'NPP' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

        return view('admin.inventory.suppliers.create', compact('nextNPP'));
    }

    // Lưu nhà phân phối mới
    public function store(Request $request)
    {
        $request->validate([
            'NPP_MASO' => 'required|unique:NHAPHANPHOI,NPP_MASO',
            'NPP_TEN' => 'required|string|max:100',
            'NPP_MOTA' => 'nullable|string|max:200',
        ]);

        NhaPhanPhoi::create($request->only('NPP_MASO', 'NPP_TEN', 'NPP_MOTA'));

        return redirect()->route('admin.inventory.suppliers.index')
                         ->with('success', 'Thêm nhà phân phối thành công!');
    }

    // Hiển thị form sửa nhà phân phối
    public function edit($id)
    {
        $supplier = NhaPhanPhoi::findOrFail($id);
        return view('admin.inventory.suppliers.edit', compact('supplier'));
    }

    // Cập nhật nhà phân phối
    public function update(Request $request, $id)
    {
        $supplier = NhaPhanPhoi::findOrFail($id);

        $request->validate([
            'NPP_TEN' => 'required|string|max:100',
            'NPP_MOTA' => 'nullable|string|max:200',
        ]);

        $supplier->update($request->only('NPP_TEN', 'NPP_MOTA'));

        return redirect()->route('admin.inventory.suppliers.index')
                         ->with('success', 'Cập nhật nhà phân phối thành công!');
    }

    // Xóa nhà phân phối
    public function destroy($id)
    {
        $supplier = NhaPhanPhoi::findOrFail($id);
        $supplier->delete();

        return redirect()->route('admin.inventory.suppliers.index')
                         ->with('success', 'Xóa nhà phân phối thành công!');
    }
}
