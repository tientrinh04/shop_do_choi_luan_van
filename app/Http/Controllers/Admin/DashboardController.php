<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        // ==========================
        // 1. THỐNG KÊ TỔNG QUAN
        // ==========================

        $totalOrders = DB::table('HOADON')->count();

        $totalRevenue = DB::table('HOADON')
            ->whereIn('HD_TRANGTHAI', ['Đã thanh toán', 'Hoàn thành'])
            ->sum('HD_TONGTIEN');

        $todayRevenue = DB::table('HOADON')
            ->whereDate('HD_NGAYLAP', Carbon::today())
            ->whereIn('HD_TRANGTHAI', ['Đã thanh toán', 'Hoàn thành'])
            ->sum('HD_TONGTIEN');

        $staffCount = DB::table('NHANVIEN')->count();

        $productCount = DB::table('SANPHAM')->count();

        $newOrders = DB::table('HOADON')
            ->whereDate('HD_NGAYLAP', Carbon::today())
            ->count();

        // ==========================
        // 2. DOANH THU THEO 12 THÁNG TRONG NĂM
        // ==========================

        $selectedYear = now()->year;

        $monthlyRevenue = DB::table('HOADON')
            ->selectRaw('MONTH(HD_NGAYLAP) as month, SUM(HD_TONGTIEN) as total')
            ->whereYear('HD_NGAYLAP', $selectedYear)
            ->whereIn('HD_TRANGTHAI', ['Đã thanh toán', 'Hoàn thành'])
            ->groupBy(DB::raw('MONTH(HD_NGAYLAP)'))
            ->orderBy(DB::raw('MONTH(HD_NGAYLAP)'))
            ->get();

        $revenueLabels = [];
        $revenueData = [];

        for ($i = 1; $i <= 12; $i++) {
            $revenueLabels[] = "Tháng $i";
            $month = $monthlyRevenue->firstWhere('month', $i);
            $revenueData[] = $month ? (int)$month->total : 0;
        }

        // ==========================
        // 3. THỐNG KÊ LOẠI SẢN PHẨM
        // ==========================

        $productTypes = DB::table('LOAISANPHAM')
            ->leftJoin('SANPHAM', 'SANPHAM.LSP_MA', '=', 'LOAISANPHAM.LSP_MA')
            ->select(
                'LOAISANPHAM.LSP_TEN',
                DB::raw('COUNT(SANPHAM.SP_MA) AS so_luong')
            )
            ->groupBy('LOAISANPHAM.LSP_TEN')
            ->get();

        $productTypeLabels = $productTypes->pluck('LSP_TEN')->toArray();
        $productTypeData = $productTypes->pluck('so_luong')->toArray();

        // ==========================
        // 4. ĐƠN HÀNG MỚI NHẤT
        // ==========================

        $latestOrders = DB::table('HOADON as hd')
            ->join('GIOHANG as gh', 'gh.GH_MA', '=', 'hd.GH_MA')
            ->join('KHACHHANG as kh', 'kh.KH_MA', '=', 'gh.KH_MA')
            ->select(
                'hd.HD_MA',
                'kh.KH_TEN',
                'hd.HD_TONGTIEN',
                'hd.HD_NGAYLAP'
            )
            ->orderByDesc('hd.HD_NGAYLAP')
            ->limit(5)
            ->get();

        // ==========================
        // 5. TOP SẢN PHẨM BÁN CHẠY
        // ==========================

        $topProducts = DB::table('CHITIET_HD as cthd')
            ->join('SANPHAM as sp', 'sp.SP_MA', '=', 'cthd.SP_MA')
            ->select(
                'sp.SP_TEN',
                DB::raw('SUM(cthd.CTHD_SL) AS so_luong'),
                DB::raw('SUM(cthd.CTHD_SL * cthd.CTHD_DG) AS doanhthu')
            )
            ->groupBy('sp.SP_TEN')
            ->orderByDesc('so_luong')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'todayRevenue',
            'staffCount',
            'productCount',
            'newOrders',
            'revenueLabels',
            'revenueData',
            'productTypeLabels',
            'productTypeData',
            'latestOrders',
            'topProducts'
        ));
    }
}