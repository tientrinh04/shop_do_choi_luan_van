<?php

namespace App\Http\Controllers;

use App\Models\KhuyenMai;
use Carbon\Carbon;

class KhuyenMaiController extends Controller
{
    /**
     * Hiển thị danh sách khuyến mãi đang diễn ra
     */
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $khuyenMais = KhuyenMai::where('KM_TGBD', '<=', $today)
                                ->where('KM_TGKT', '>=', $today)
                                ->with(['chiTietKMs.sanPham']) // Load kèm chi tiết và sản phẩm
                                ->orderBy('KM_TGBD', 'desc')
                                ->get();

        return view('frontend.promotions', compact('khuyenMais'));
    }
}