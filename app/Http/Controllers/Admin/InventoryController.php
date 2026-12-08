<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhieuNhap;
use App\Models\NhaPhanPhoi;
use App\Models\SanPham;
use App\Models\NhanVien;
use App\Models\ChiTietPN; // Đã sửa thành ChiTietPN
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InventoryController extends Controller
{
    // Trang quản lý kho
    public function index()
    {
        $totalProducts = SanPham::count();
        $totalStock = SanPham::sum('SP_SOLUONGTON');
        $totalReceipts = PhieuNhap::count();
        $totalSuppliers = NhaPhanPhoi::count();

        return view('admin.inventory.index', compact(
            'totalProducts',
            'totalStock',
            'totalReceipts',
            'totalSuppliers'
        ));
    }

    // Xem danh sách phiếu nhập
    public function receipts(Request $request)
    {
        $search = $request->query('search');

        // Đã sửa: tách nhaPhanPhoi và nhanVien ra cấp độ PhieuNhap
        $receipts = PhieuNhap::with(['chiTiet.sanPham', 'nhaPhanPhoi', 'nhanVien'])
                    ->when($search, function($query, $search) {
                        $query->where('PN_STT', 'like', "%{$search}%");
                    })
                    ->orderByRaw('CAST(SUBSTRING(PN_STT, 3) AS UNSIGNED) DESC')
                    ->get();

        return view('admin.inventory.receipts.index', compact('receipts', 'search'));
    }

    // Xem chi tiết phiếu nhập
    public function receiptDetails($id)
    {
        // Đã sửa: đúng cấu trúc quan hệ
        $receipt = PhieuNhap::with(['chiTiet.sanPham', 'nhanVien', 'nhaPhanPhoi'])
            ->findOrFail($id);

        return view('admin.inventory.receipts.show', compact('receipt'));
    }

    // Xem danh sách nhà phân phối
    public function suppliers()
    {
        $suppliers = NhaPhanPhoi::all();
        return view('admin.inventory.suppliers.index', compact('suppliers'));
    }

    // Xem tồn kho sản phẩm
    public function stock()
    {
        $products = SanPham::select('SP_MA', 'SP_TEN', 'SP_SOLUONGTON')->get();
        return view('admin.inventory.stock.index', compact('products'));
    }
    
    // Trang tạo phiếu nhập mới
    public function createReceipt()
    {
        $products = SanPham::all();
        $employees = NhanVien::all();
        $suppliers = NhaPhanPhoi::all();

        $lastReceipt = PhieuNhap::orderByRaw('CAST(SUBSTRING(PN_STT, 3) AS UNSIGNED) DESC')->first();

        if ($lastReceipt) {
            $number = substr($lastReceipt->PN_STT, 2);
            $number = intval(ltrim($number, '0'));
            $nextNumber = $number + 1;
        } else {
            $nextNumber = 1;
        }

        // Tạo mã PN với dạng PN + 3 số
        $nextPN = 'PN' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
        $today = now()->format('Y-m-d');

        return view('admin.inventory.receipts.create', compact(
            'products', 'employees', 'suppliers', 'nextPN', 'today'
        ));
    }

    // Lưu phiếu nhập mới
    public function storeReceipt(Request $request)
    {
        $request->validate([
            'PN_STT' => 'required|unique:PHIEUNHAP,PN_STT',
            'PN_NGAYNHAP' => 'required|date',
            'NV_MA' => 'required|exists:NHANVIEN,NV_MA',       // NV_MA thuộc PhieuNhap
            'NPP_MASO' => 'required|exists:NHAPHANPHOI,NPP_MASO', // NPP_MASO thuộc PhieuNhap
            'details' => 'required|array',
            'details.*.SP_MA' => 'required|exists:SANPHAM,SP_MA',
            'details.*.CTPN_SL' => 'required|integer|min:1',     // Khớp với cột CTPN_SL trong ChiTietPN
            'details.*.CTPN_DG' => 'required|numeric|min:0',     // Khớp với cột CTPN_DG trong ChiTietPN
        ]);

        // Tạo phiếu nhập chính
        $receipt = PhieuNhap::create([
            'PN_STT' => $request->PN_STT,
            'PN_NGAYNHAP' => $request->PN_NGAYNHAP,
            'NV_MA' => $request->NV_MA,
            'NPP_MASO' => $request->NPP_MASO,
        ]);

        // Tạo chi tiết phiếu nhập
        foreach ($request->details as $detail) {
            ChiTietPN::create([
                'PN_STT' => $receipt->PN_STT,
                'SP_MA' => $detail['SP_MA'],
                'CTPN_SL' => $detail['CTPN_SL'],
                'CTPN_DG' => $detail['CTPN_DG'],
            ]);

            // Cập nhật tồn kho sản phẩm
            $product = SanPham::find($detail['SP_MA']);
            if ($product) {
                $product->SP_SOLUONGTON += $detail['CTPN_SL'];
                $product->save();
            }
        }

        return redirect()->route('admin.inventory.receipts.index')
            ->with('success', 'Tạo phiếu nhập thành công!');
    }
    // Trang chỉnh sửa phiếu nhập
    public function editReceipt($PN_STT)
    {
        $receipt = PhieuNhap::with('chiTiet')->findOrFail($PN_STT);
        $products = SanPham::all();
        $employees = NhanVien::all();
        $suppliers = NhaPhanPhoi::all();

        return view('admin.inventory.receipts.edit', compact('receipt', 'products', 'employees', 'suppliers'));
    }

    // Xử lý cập nhật phiếu nhập
    public function updateReceipt(Request $request, $PN_STT)
    {
        $receipt = PhieuNhap::with('chiTiet')->findOrFail($PN_STT);

        $request->validate([
            'PN_NGAYNHAP' => 'required|date',
            'NV_MA' => 'required|exists:NHANVIEN,NV_MA',
            'NPP_MASO' => 'required|exists:NHAPHANPHOI,NPP_MASO',
            'details' => 'required|array|min:1',
            'details.*.SP_MA' => 'required|exists:SANPHAM,SP_MA',
            'details.*.CTPN_SL' => 'required|integer|min:1',
            'details.*.CTPN_DG' => 'required|numeric|min:0',
        ], [
            'NV_MA.required' => 'Vui lòng chọn nhân viên lập phiếu.',
            'NPP_MASO.required' => 'Vui lòng chọn nhà phân phối.',
            'details.required' => 'Phải có ít nhất một sản phẩm trong chi tiết phiếu nhập.',
        ]);

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            // 1. Hoàn lại tồn kho cũ trước khi thay đổi
            foreach ($receipt->chiTiet as $oldDetail) {
                $product = SanPham::find($oldDetail->SP_MA);
                if ($product) {
                    $product->SP_SOLUONGTON -= $oldDetail->CTPN_SL;
                    $product->save();
                }
            }

            // 2. Xóa các chi tiết cũ
            $receipt->chiTiet()->delete();

            // 3. Cập nhật thông tin chung của phiếu nhập
            $receipt->update([
                'PN_NGAYNHAP' => $request->PN_NGAYNHAP,
                'NV_MA' => $request->NV_MA,
                'NPP_MASO' => $request->NPP_MASO,
            ]);

            // 4. Thêm chi tiết mới và cộng lại tồn kho mới
            foreach ($request->details as $detail) {
                ChiTietPN::create([
                    'PN_STT' => $receipt->PN_STT,
                    'SP_MA' => $detail['SP_MA'],
                    'CTPN_SL' => $detail['CTPN_SL'],
                    'CTPN_DG' => $detail['CTPN_DG'],
                ]);

                $product = SanPham::find($detail['SP_MA']);
                if ($product) {
                    $product->SP_SOLUONGTON += $detail['CTPN_SL'];
                    $product->save();
                }
            }

            \Illuminate\Support\Facades\DB::commit();

            return redirect()->route('admin.inventory.receipts.index')
                ->with('success', 'Cập nhật phiếu nhập thành công!');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return back()->withInput()->with('error', 'Lỗi hệ thống khi cập nhật: ' . $e->getMessage());
        }
    }

    // Xóa phiếu nhập
    public function destroyReceipt($PN_STT)
    {
        $phieuNhap = PhieuNhap::with('chiTiet')->findOrFail($PN_STT);

        // Xóa các chi tiết trước
        $phieuNhap->chiTiet()->delete();

        // Xóa phiếu nhập
        $phieuNhap->delete();

        return redirect()->route('admin.inventory.receipts.index')
                        ->with('success', 'Xóa phiếu nhập thành công.');
    }
    // Xuất phiếu nhập PDF
    public function exportReceiptPdf($PN_STT)
    {
        $receipt = PhieuNhap::with([
            'chiTiet.sanPham',
            'nhanVien',
            'nhaPhanPhoi'
        ])->findOrFail($PN_STT);

        $pdf = Pdf::loadView('admin.inventory.receipts.exportPdf', compact('receipt'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('PhieuNhap_' . $PN_STT . '.pdf');
    }
}