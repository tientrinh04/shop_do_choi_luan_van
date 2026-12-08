<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // LỌC DỮ LIỆU THEO NGÀY, THÁNG, QUÝ, NĂM
    private function applyDynamicFilter($query, Request $request, string $type, $year, string $dateColumn = 'hd.HD_NGAYLAP')
    {
        return $query->where(function ($q) use ($request, $type, $year, $dateColumn) {
            switch ($type) {
                case 'day':
                    if ($request->filled('from') && $request->filled('to')) {
                        $q->whereDate($dateColumn, '>=', $request->from)
                          ->whereDate($dateColumn, '<=', $request->to);
                    } elseif ($request->filled('from')) {
                        $q->whereDate($dateColumn, '>=', $request->from);
                    } elseif ($request->filled('to')) {
                        $q->whereDate($dateColumn, '<=', $request->to);
                    }
                    break;

                case 'month':
                    $y = $year ?: date('Y');
                    $q->whereYear($dateColumn, (int) $y);
                    if ($request->filled('month')) {
                        $q->whereMonth($dateColumn, (int) $request->month);
                    }
                    break;

                case 'quarter':
                    $y = $year ?: date('Y');
                    $q->whereYear($dateColumn, (int) $y);
                    if ($request->filled('quarter')) {
                        $quarter = (int) $request->quarter;
                        $startMonth = ($quarter - 1) * 3 + 1;
                        $endMonth = $startMonth + 2;
                        $q->whereMonth($dateColumn, '>=', $startMonth)
                          ->whereMonth($dateColumn, '<=', $endMonth);
                    }
                    break;

                case 'year':
                    if (!empty($year)) {
                        $q->whereYear($dateColumn, (int) $year);
                    }
                    break;
            }
        });
    }

    // CHỈ TÍNH DOANH THU KHI ĐƠN HÀNG HOÀN THÀNH VÀ ĐÃ THANH TOÁN
    private function revenueBaseQuery()
    {
        return DB::table('HOADON as hd')
            ->where('hd.HD_TRANGTHAI', '=', 'Hoàn thành')
            ->where('hd.HD_TRANGTHAI_TT', '=', 'Đã thanh toán');
    }

    // TRANG THỐNG KÊ DOANH THU
    public function index(Request $request)
    {
        $type = $request->type ?? 'month';
        $year = $request->year;

        $baseQuery = $this->revenueBaseQuery();

        // THỐNG KÊ TỔNG QUAN
        $kpiQuery = $this->applyDynamicFilter(clone $baseQuery, $request, $type, $year, 'hd.HD_NGAYLAP');
        $totalRevenue = (float) (clone $kpiQuery)->sum('hd.HD_TONGTIEN');
        $orderCount = (int) (clone $kpiQuery)->count('hd.HD_MA');

        // DOANH THU HÔM NAY
        $todayRevenue = (float) $this->revenueBaseQuery()
            ->whereDate('hd.HD_NGAYLAP', Carbon::today())
            ->sum('hd.HD_TONGTIEN');

        // TỔNG SỐ KHÁCH HÀNG ĐĂNG KÝ
        $customerCount = (int) DB::table('KHACHHANG')->count();

        // DỮ LIỆU BIỂU ĐỒ DOANH THU
        $chartQuery = $this->applyDynamicFilter(clone $baseQuery, $request, $type, $year, 'hd.HD_NGAYLAP');
        $monthlyRevenue = $chartQuery
            ->select(
                DB::raw('YEAR(hd.HD_NGAYLAP) as year'),
                DB::raw('MONTH(hd.HD_NGAYLAP) as month'),
                DB::raw('SUM(hd.HD_TONGTIEN) as total')
            )
            ->groupBy(DB::raw('YEAR(hd.HD_NGAYLAP)'), DB::raw('MONTH(hd.HD_NGAYLAP)'))
            ->orderBy(DB::raw('YEAR(hd.HD_NGAYLAP)'), 'asc')
            ->orderBy(DB::raw('MONTH(hd.HD_NGAYLAP)'), 'asc')
            ->get();

        $labels = $monthlyRevenue->map(function ($item) {
            return "Tháng {$item->month}/{$item->year}";
        })->toArray();

        $data = $monthlyRevenue->pluck('total')->toArray();

        // TOP 10 SẢN PHẨM BÁN CHẠY
        $productQuery = DB::table('CHITIET_HD as ct')
            ->join('SANPHAM as sp', 'ct.SP_MA', '=', 'sp.SP_MA')
            ->join('HOADON as hd', 'ct.HD_MA', '=', 'hd.HD_MA')
            ->where('hd.HD_TRANGTHAI', '=', 'Hoàn thành')
            ->where('hd.HD_TRANGTHAI_TT', '=', 'Đã thanh toán');

        $productQuery = $this->applyDynamicFilter($productQuery, $request, $type, $year, 'hd.HD_NGAYLAP');

        $bestSellingProducts = $productQuery
            ->select(
                'sp.SP_TEN',
                DB::raw('SUM(ct.CTHD_SL) as total_sold'),
                DB::raw('SUM(ct.CTHD_SL * ct.CTHD_DG) as revenue')
            )
            ->groupBy('sp.SP_MA', 'sp.SP_TEN')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        return view('admin.reports', compact(
            'type',
            'year',
            'totalRevenue',
            'todayRevenue',
            'orderCount',
            'customerCount',
            'bestSellingProducts',
            'labels',
            'data'
        ));
    }

    // XUẤT BÁO CÁO DOANH THU PDF
    public function exportPdf(Request $request)
    {
        $type = $request->type ?? 'month';
        $year = $request->year;
        $month = $request->month;
        $quarter = $request->quarter;
        $from = $request->from;
        $to = $request->to;

        $baseQuery = $this->revenueBaseQuery();

        // BẢNG KÊ CHI TIẾT HÓA ĐƠN (DÒ TỪ HÓA ĐƠN QUA ĐƠN VẬN CHUYỂN LẤY DVC_TGHOANTHANH)
        $invoiceQuery = DB::table('HOADON as hd')
            ->leftJoin('GIOHANG as gh', 'hd.GH_MA', '=', 'gh.GH_MA')
            ->leftJoin('KHACHHANG as kh', 'gh.KH_MA', '=', 'kh.KH_MA')
            ->leftJoin('DONVANCHUYEN as dvc', 'hd.DVC_MA', '=', 'dvc.DVC_MA')
            ->where('hd.HD_TRANGTHAI', '=', 'Hoàn thành')
            ->where('hd.HD_TRANGTHAI_TT', '=', 'Đã thanh toán');

        $invoiceQuery = $this->applyDynamicFilter($invoiceQuery, $request, $type, $year, 'hd.HD_NGAYLAP');

        $invoices = $invoiceQuery
            ->select(
                'hd.HD_MA',
                'hd.HD_NGAYLAP',
                'hd.HD_TONGTIEN',
                'hd.HD_TRANGTHAI',
                'hd.HD_TRANGTHAI_TT',
                'hd.DVC_MA',
                'dvc.DVC_TGHOANTHANH',
                'kh.KH_TEN',
                DB::raw("(
                    SELECT GROUP_CONCAT(DISTINCT sp.SP_TEN ORDER BY sp.SP_TEN SEPARATOR '. ')
                    FROM CHITIET_HD as ct
                    JOIN SANPHAM as sp ON ct.SP_MA = sp.SP_MA
                    WHERE ct.HD_MA = hd.HD_MA
                ) AS SP_TEN")
            )
            ->orderBy('hd.HD_NGAYLAP', 'asc')
            ->orderBy('hd.HD_MA', 'asc')
            ->get();

        // THỐNG KÊ TỔNG QUAN KHỚP VỚI DANH SÁCH HÓA ĐƠN ĐÃ LỌC
        $orderCount = $invoices->count();
        $totalRevenue = (float) $invoices->sum('HD_TONGTIEN');

        // DOANH THU HÔM NAY
        $todayRevenue = (float) $this->revenueBaseQuery()
            ->whereDate('hd.HD_NGAYLAP', Carbon::today())
            ->sum('hd.HD_TONGTIEN');

        // TỔNG KHÁCH HÀNG
        $customerCount = (int) DB::table('KHACHHANG')->count();

        // DOANH THU THEO NGÀY
        $dailyQuery = $this->applyDynamicFilter(clone $baseQuery, $request, $type, $year, 'hd.HD_NGAYLAP');
        $dailyRevenue = $dailyQuery
            ->select(
                DB::raw('DATE(hd.HD_NGAYLAP) as day'),
                DB::raw('COUNT(hd.HD_MA) as order_count'),
                DB::raw('SUM(hd.HD_TONGTIEN) as total')
            )
            ->groupBy(DB::raw('DATE(hd.HD_NGAYLAP)'))
            ->orderBy(DB::raw('DATE(hd.HD_NGAYLAP)'), 'asc')
            ->get();

        // DOANH THU THEO THÁNG
        $chartQuery = $this->applyDynamicFilter(clone $baseQuery, $request, $type, $year, 'hd.HD_NGAYLAP');
        $monthlyRevenue = $chartQuery
            ->select(
                DB::raw('YEAR(hd.HD_NGAYLAP) as year'),
                DB::raw('MONTH(hd.HD_NGAYLAP) as month'),
                DB::raw('COUNT(hd.HD_MA) as order_count'),
                DB::raw('SUM(hd.HD_TONGTIEN) as total')
            )
            ->groupBy(DB::raw('YEAR(hd.HD_NGAYLAP)'), DB::raw('MONTH(hd.HD_NGAYLAP)'))
            ->orderBy(DB::raw('YEAR(hd.HD_NGAYLAP)'), 'asc')
            ->orderBy(DB::raw('MONTH(hd.HD_NGAYLAP)'), 'asc')
            ->get();

        // DOANH THU THEO QUÝ
        $quarterQuery = $this->applyDynamicFilter(clone $baseQuery, $request, $type, $year, 'hd.HD_NGAYLAP');
        $quarterlyRevenue = $quarterQuery
            ->select(
                DB::raw('YEAR(hd.HD_NGAYLAP) as year'),
                DB::raw('QUARTER(hd.HD_NGAYLAP) as quarter'),
                DB::raw('COUNT(hd.HD_MA) as order_count'),
                DB::raw('SUM(hd.HD_TONGTIEN) as total')
            )
            ->groupBy(DB::raw('YEAR(hd.HD_NGAYLAP)'), DB::raw('QUARTER(hd.HD_NGAYLAP)'))
            ->orderBy(DB::raw('YEAR(hd.HD_NGAYLAP)'), 'asc')
            ->orderBy(DB::raw('QUARTER(hd.HD_NGAYLAP)'), 'asc')
            ->get();

        // DOANH THU THEO NĂM
        $yearQuery = $this->applyDynamicFilter(clone $baseQuery, $request, $type, $year, 'hd.HD_NGAYLAP');
        $yearlyRevenue = $yearQuery
            ->select(
                DB::raw('YEAR(hd.HD_NGAYLAP) as year'),
                DB::raw('COUNT(hd.HD_MA) as order_count'),
                DB::raw('SUM(hd.HD_TONGTIEN) as total')
            )
            ->groupBy(DB::raw('YEAR(hd.HD_NGAYLAP)'))
            ->orderBy(DB::raw('YEAR(hd.HD_NGAYLAP)'), 'asc')
            ->get();

        // TOP 10 SẢN PHẨM BÁN CHẠY
        $productQuery = DB::table('CHITIET_HD as ct')
            ->join('SANPHAM as sp', 'ct.SP_MA', '=', 'sp.SP_MA')
            ->join('HOADON as hd', 'ct.HD_MA', '=', 'hd.HD_MA')
            ->where('hd.HD_TRANGTHAI', '=', 'Hoàn thành')
            ->where('hd.HD_TRANGTHAI_TT', '=', 'Đã thanh toán');

        $productQuery = $this->applyDynamicFilter($productQuery, $request, $type, $year, 'hd.HD_NGAYLAP');

        $bestSellingProducts = $productQuery
            ->select(
                'sp.SP_TEN',
                DB::raw('SUM(ct.CTHD_SL) as total_sold'),
                DB::raw('SUM(ct.CTHD_SL * ct.CTHD_DG) as revenue')
            )
            ->groupBy('sp.SP_MA', 'sp.SP_TEN')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        // TIÊU ĐỀ BÁO CÁO
        $title = match ($type) {
            'day' => 'THEO NGÀY',
            'month' => 'THEO THÁNG',
            'quarter' => 'THEO QUÝ',
            'year' => 'THEO NĂM',
            default => 'THEO THÁNG',
        };

        $pdf = Pdf::loadView('admin.report_pdf', compact(
            'type',
            'dailyRevenue',
            'monthlyRevenue',
            'quarterlyRevenue',
            'yearlyRevenue',
            'bestSellingProducts',
            'invoices',
            'totalRevenue',
            'orderCount',
            'todayRevenue',
            'customerCount',
            'title',
            'from',
            'to',
            'year',
            'month',
            'quarter'
        ));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('BaoCaoDoanhThu.pdf');
    }
}