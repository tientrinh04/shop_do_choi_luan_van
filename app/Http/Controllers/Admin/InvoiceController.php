<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HoaDon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    // ===========================
    // CÁC TRẠNG THÁI ĐƠN HÀNG
    // ===========================
    private const FULFILLMENT_STATUSES = [
        'Chờ xử lý',
        'Đã xác nhận',
        'Đang chuẩn bị',
        'Đang giao',
        'Hoàn thành',
        'Đã hủy',
    ];

    // ===========================
    // CÁC TRẠNG THÁI THANH TOÁN
    // ===========================
    private const PAYMENT_STATUSES = [
        'Chưa thanh toán',
        'Đã thanh toán',
        'Thanh toán thất bại',
        'Đã hoàn tiền',
    ];

    // ===========================
    // QUY TẮC CHUYỂN TRẠNG THÁI
    // ===========================
    private const ALLOWED_TRANSITIONS = [
        'Chờ xử lý'     => ['Chờ xử lý', 'Đã xác nhận', 'Đang chuẩn bị', 'Đã hủy'],
        'Đã xác nhận'   => ['Đã xác nhận', 'Đang chuẩn bị', 'Đang giao', 'Đã hủy'],
        'Đang chuẩn bị' => ['Đang chuẩn bị', 'Đang giao', 'Đã hủy'],
        'Đang giao'     => ['Đang giao', 'Hoàn thành'],
        'Hoàn thành'    => ['Hoàn thành'],
        'Đã hủy'        => ['Đã hủy'],
    ];

    // ===========================
    // GỢI Ý TRẠNG THÁI TIẾP THEO
    // ===========================
    private function suggestNextStatus(string $currentStatus): string
    {
        return match ($currentStatus) {
            'Chờ xử lý'     => 'Đã xác nhận',
            'Đã xác nhận'   => 'Đang chuẩn bị',
            'Đang chuẩn bị' => 'Đang giao',
            'Đang giao'     => 'Hoàn thành',
            default         => $currentStatus,
        };
    }

    // ===========================
    // XỬ LÝ TRẠNG THÁI THANH TOÁN
    // ===========================
    private function resolvePaymentStatus(
        string $newStatus,
        string $currentPaymentStatus,
        ?string $requestedPaymentStatus
    ): string {
        $paymentStatus = $requestedPaymentStatus
            ?: ($currentPaymentStatus ?: 'Chưa thanh toán');

        if (
            $newStatus === 'Hoàn thành'
            && $paymentStatus === 'Chưa thanh toán'
        ) {
            return 'Đã thanh toán';
        }

        if (
            $newStatus === 'Đã hủy'
            && $paymentStatus === 'Đã thanh toán'
        ) {
            return 'Đã hoàn tiền';
        }

        return $paymentStatus;
    }

    // ===========================
    // DANH SÁCH HÓA ĐƠN
    // ===========================
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = DB::table('HOADON as hd')
            ->join('GIOHANG as gh', 'hd.GH_MA', '=', 'gh.GH_MA')
            ->join('KHACHHANG as kh', 'gh.KH_MA', '=', 'kh.KH_MA')
            ->leftJoin(
                'PHUONGTHUCTHANHTOAN as pttt',
                'hd.PTTT_MA',
                '=',
                'pttt.PTTT_MA'
            )
            ->select(
                'hd.*',
                'kh.KH_TEN',
                'pttt.PTTT_TEN'
            );

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('hd.HD_MA', 'like', "%{$search}%")
                    ->orWhere('kh.KH_TEN', 'like', "%{$search}%");
            });
        }

        $invoices = $query
            ->orderByRaw(
                "CAST(SUBSTRING(hd.HD_MA,3) AS UNSIGNED) DESC"
            )
            ->get();

        return view(
            'admin.invoices.index',
            compact('invoices', 'search')
        );
    }

    // ===========================
    // CHI TIẾT HÓA ĐƠN
    // ===========================
    public function show($HD_MA)
    {
        $invoice = DB::table('HOADON as hd')
            ->join('GIOHANG as gh', 'hd.GH_MA', '=', 'gh.GH_MA')
            ->join('KHACHHANG as kh', 'gh.KH_MA', '=', 'kh.KH_MA')
            ->leftJoin(
                'PHUONGTHUCTHANHTOAN as pttt',
                'hd.PTTT_MA',
                '=',
                'pttt.PTTT_MA'
            )
            ->leftJoin(
                'DONVANCHUYEN as dvc',
                'hd.DVC_MA',
                '=',
                'dvc.DVC_MA'
            )
            ->leftJoin(
                'NHAVANCHUYEN as nvc',
                'dvc.NVC_MA',
                '=',
                'nvc.NVC_MA'
            )
            ->where('hd.HD_MA', $HD_MA)
            ->select(
                'hd.*',
                'kh.KH_TEN',
                'kh.KH_SDT',
                'kh.KH_DIACHI',
                'pttt.PTTT_TEN',
                'dvc.DVC_TEN',
                'dvc.DVC_TGBD',
                'dvc.DVC_TGHOANTHANH',
                'nvc.NVC_TEN',
                'nvc.NVC_CHIPHI'
            )
            ->firstOrFail();

        $details = DB::table('CHITIET_HD as ct')
            ->join(
                'SANPHAM as sp',
                'ct.SP_MA',
                '=',
                'sp.SP_MA'
            )
            ->where('ct.HD_MA', $HD_MA)
            ->select(
                'sp.SP_MA',
                'sp.SP_TEN',
                'ct.CTHD_SL as CTHD_SOLUONG',
                'ct.CTHD_DG as CTHD_GIA'
            )
            ->get();

        return view(
            'admin.invoices.show',
            compact('invoice', 'details')
        );
    }

    // ===========================
    // XUẤT PHIẾU GIAO HÀNG PDF
    // ===========================
    public function print($HD_MA)
    {
        // Lấy thông tin hóa đơn, khách hàng và vận chuyển
        $invoice = DB::table('HOADON as hd')
            ->join('GIOHANG as gh', 'hd.GH_MA', '=', 'gh.GH_MA')
            ->join('KHACHHANG as kh', 'gh.KH_MA', '=', 'kh.KH_MA')
            ->leftJoin(
                'PHUONGTHUCTHANHTOAN as pttt',
                'hd.PTTT_MA',
                '=',
                'pttt.PTTT_MA'
            )
            ->leftJoin(
                'DONVANCHUYEN as dvc',
                'hd.DVC_MA',
                '=',
                'dvc.DVC_MA'
            )
            ->leftJoin(
                'NHAVANCHUYEN as nvc',
                'dvc.NVC_MA',
                '=',
                'nvc.NVC_MA'
            )
            ->where('hd.HD_MA', $HD_MA)
            ->select(
                'hd.*',
                'kh.KH_TEN',
                'kh.KH_SDT',
                'kh.KH_DIACHI',
                'pttt.PTTT_TEN',
                'dvc.DVC_TEN',
                'dvc.DVC_TGBD',
                'dvc.DVC_TGHOANTHANH',
                'nvc.NVC_TEN',
                'nvc.NVC_CHIPHI'
            )
            ->firstOrFail();

        // Lấy danh sách sản phẩm trong hóa đơn
        $details = DB::table('CHITIET_HD as ct')
            ->join(
                'SANPHAM as sp',
                'ct.SP_MA',
                '=',
                'sp.SP_MA'
            )
            ->where('ct.HD_MA', $HD_MA)
            ->select(
                'sp.SP_MA',
                'sp.SP_TEN',
                'ct.CTHD_SL as CTHD_SOLUONG',
                'ct.CTHD_DG as CTHD_GIA'
            )
            ->get();

        // Tạo file PDF từ Blade
        $pdf = Pdf::loadView(
            'admin.invoices.print',
            compact('invoice', 'details')
        );

        // Thiết lập khổ giấy A4 dọc
        $pdf->setPaper('A4', 'portrait');

        // Tải file PDF về máy
        return $pdf->download(
            'Phieu_giao_hang_' . $HD_MA . '.pdf'
        );
    }

    // ===========================
    // TRANG XỬ LÝ ĐƠN HÀNG
    // ===========================
    public function process($HD_MA)
    {
        $invoice = DB::table('HOADON as hd')
            ->join('GIOHANG as gh', 'hd.GH_MA', '=', 'gh.GH_MA')
            ->join('KHACHHANG as kh', 'gh.KH_MA', '=', 'kh.KH_MA')
            ->leftJoin(
                'PHUONGTHUCTHANHTOAN as pttt',
                'hd.PTTT_MA',
                '=',
                'pttt.PTTT_MA'
            )
            ->leftJoin(
                'DONVANCHUYEN as dvc',
                'hd.DVC_MA',
                '=',
                'dvc.DVC_MA'
            )
            ->leftJoin(
                'NHAVANCHUYEN as nvc',
                'dvc.NVC_MA',
                '=',
                'nvc.NVC_MA'
            )
            ->where('hd.HD_MA', $HD_MA)
            ->select(
                'hd.*',
                'kh.KH_TEN',
                'kh.KH_SDT',
                'kh.KH_DIACHI',
                'pttt.PTTT_TEN',
                'dvc.DVC_TEN',
                'dvc.DVC_TGBD',
                'dvc.DVC_TGHOANTHANH',
                'nvc.NVC_TEN',
                'nvc.NVC_CHIPHI'
            )
            ->firstOrFail();

        $details = DB::table('CHITIET_HD as ct')
            ->join(
                'SANPHAM as sp',
                'ct.SP_MA',
                '=',
                'sp.SP_MA'
            )
            ->where('ct.HD_MA', $HD_MA)
            ->select(
                'sp.SP_MA',
                'sp.SP_TEN',
                'ct.CTHD_SL as CTHD_SOLUONG',
                'ct.CTHD_DG as CTHD_GIA'
            )
            ->get();

        $suggestedStatus = $this->suggestNextStatus(
            (string) $invoice->HD_TRANGTHAI
        );

        $allowedStatuses = self::ALLOWED_TRANSITIONS[
            $invoice->HD_TRANGTHAI
        ] ?? self::FULFILLMENT_STATUSES;

        $paymentStatuses = self::PAYMENT_STATUSES;

        return view(
            'admin.invoices.process',
            compact(
                'invoice',
                'details',
                'suggestedStatus',
                'allowedStatuses',
                'paymentStatuses'
            )
        );
    }

    // ===========================
    // CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG
    // ===========================
    public function updateProcess(Request $request, $HD_MA)
    {
        $request->validate([
            'HD_TRANGTHAI' => [
                'required',
                'string',
                Rule::in(self::FULFILLMENT_STATUSES)
            ],

            'HD_TRANGTHAI_TT' => [
                'nullable',
                'string',
                Rule::in(self::PAYMENT_STATUSES)
            ],
        ]);

        $invoice = DB::table('HOADON')
            ->where('HD_MA', $HD_MA)
            ->firstOrFail();

        $newStatus = $request->input('HD_TRANGTHAI');

        $allowed = self::ALLOWED_TRANSITIONS[
            $invoice->HD_TRANGTHAI
        ] ?? self::FULFILLMENT_STATUSES;

        if (!in_array($newStatus, $allowed, true)) {
            return back()
                ->withInput()
                ->withErrors([
                    'HD_TRANGTHAI' =>
                        "Không thể chuyển trạng thái xử lý từ \"{$invoice->HD_TRANGTHAI}\" sang \"{$newStatus}\"."
                ]);
        }

        $newPaymentStatus = $this->resolvePaymentStatus(
            $newStatus,
            (string) ($invoice->HD_TRANGTHAI_TT ?? 'Chưa thanh toán'),
            $request->input('HD_TRANGTHAI_TT')
        );

        DB::transaction(function () use (
            $invoice,
            $HD_MA,
            $newStatus,
            $newPaymentStatus
        ) {
            DB::table('HOADON')
                ->where('HD_MA', $HD_MA)
                ->update([
                    'HD_TRANGTHAI' => $newStatus,
                    'HD_TRANGTHAI_TT' => $newPaymentStatus,
                ]);

            if (!empty($invoice->DVC_MA)) {
                $dvcUpdate = [];

                if ($newStatus === 'Đang giao') {
                    $dvcUpdate['DVC_TGBD'] = now()->toDateString();
                } elseif ($newStatus === 'Hoàn thành') {
                    $dvcUpdate['DVC_TGHOANTHANH'] = now()->toDateString();
                }

                if (!empty($dvcUpdate)) {
                    DB::table('DONVANCHUYEN')
                        ->where('DVC_MA', $invoice->DVC_MA)
                        ->update($dvcUpdate);
                }
            }
        });

        return redirect()
            ->route('admin.invoices.index')
            ->with(
                'success',
                "Đã cập nhật đơn {$HD_MA} ({$newStatus} | {$newPaymentStatus})!"
            );
    }

    // ===========================
    // CẬP NHẬT TRẠNG THÁI (RESOURCE)
    // ===========================
    public function update(Request $request, $HD_MA)
    {
        $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in(self::FULFILLMENT_STATUSES)
            ],

            'HD_TRANGTHAI_TT' => [
                'nullable',
                'string',
                Rule::in(self::PAYMENT_STATUSES)
            ],
        ]);

        $invoice = DB::table('HOADON')
            ->where('HD_MA', $HD_MA)
            ->firstOrFail();

        $newStatus = $request->input('status');

        $allowed = self::ALLOWED_TRANSITIONS[
            $invoice->HD_TRANGTHAI
        ] ?? self::FULFILLMENT_STATUSES;

        if (!in_array($newStatus, $allowed, true)) {
            return back()
                ->withErrors([
                    'status' =>
                        "Không thể chuyển trạng thái từ {$invoice->HD_TRANGTHAI} sang {$newStatus}."
                ]);
        }

        $newPaymentStatus = $this->resolvePaymentStatus(
            $newStatus,
            (string) ($invoice->HD_TRANGTHAI_TT ?? 'Chưa thanh toán'),
            $request->input('HD_TRANGTHAI_TT')
        );

        DB::table('HOADON')
            ->where('HD_MA', $HD_MA)
            ->update([
                'HD_TRANGTHAI' => $newStatus,
                'HD_TRANGTHAI_TT' => $newPaymentStatus,
            ]);

        return redirect()
            ->route('admin.invoices.index')
            ->with('success', 'Cập nhật trạng thái thành công!');
    }

    // ===========================
    // THỐNG KÊ DOANH THU THEO PHƯƠNG THỨC THANH TOÁN
    // ===========================
    public function revenueByPayment()
    {
        $stats = DB::table('HOADON as hd')
            ->join(
                'PHUONGTHUCTHANHTOAN as pttt',
                'hd.PTTT_MA',
                '=',
                'pttt.PTTT_MA'
            )
            ->where('hd.HD_TRANGTHAI_TT', 'Đã thanh toán')
            ->where('hd.HD_TRANGTHAI', '!=', 'Đã hủy')
            ->select(
                'pttt.PTTT_MA',
                'pttt.PTTT_TEN',
                DB::raw('SUM(hd.HD_TONGTIEN) as total'),
                DB::raw('COUNT(hd.HD_MA) as orders')
            )
            ->groupBy(
                'pttt.PTTT_MA',
                'pttt.PTTT_TEN'
            )
            ->get();

        $invoicesByPayment = DB::table('HOADON as hd')
            ->join(
                'PHUONGTHUCTHANHTOAN as pttt',
                'hd.PTTT_MA',
                '=',
                'pttt.PTTT_MA'
            )
            ->where('hd.HD_TRANGTHAI_TT', 'Đã thanh toán')
            ->where('hd.HD_TRANGTHAI', '!=', 'Đã hủy')
            ->select(
                'pttt.PTTT_MA',
                'hd.HD_MA',
                'hd.HD_TONGTIEN',
                'hd.HD_TRANGTHAI',
                'hd.HD_TRANGTHAI_TT'
            )
            ->orderByRaw(
                "CAST(SUBSTRING(hd.HD_MA,3) AS UNSIGNED) DESC"
            )
            ->get()
            ->groupBy('PTTT_MA');

        return view(
            'admin.invoices.revenue',
            compact('stats', 'invoicesByPayment')
        );
    }

    // ===========================
    // XÓA HÓA ĐƠN
    // ===========================
    public function destroy($HD_MA)
    {
        $invoice = HoaDon::findOrFail($HD_MA);

        if ($invoice->HD_TRANGTHAI !== 'Đã hủy') {
            return redirect()
                ->route('admin.invoices.index')
                ->with(
                    'error',
                    'Không thể xóa hóa đơn. Chỉ được phép xóa hóa đơn ở trạng thái Đã hủy!'
                );
        }

        DB::transaction(function () use ($invoice, $HD_MA) {
            DB::table('CHITIET_HD')
                ->where('HD_MA', $HD_MA)
                ->delete();

            $invoice->delete();
        });

        return redirect()
            ->route('admin.invoices.index')
            ->with('success', 'Xóa hóa đơn thành công!');
    }
}
