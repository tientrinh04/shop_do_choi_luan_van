<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Eager load các bảng liên kết chính xác theo cấu trúc CSDL
        $query = SanPham::with(['hinhAnh', 'giaSanPham', 'giaiDoanPhatTrien', 'danhGia.phanHois']);

        if ($search) {
            $query->where('SP_TEN', 'like', "%{$search}%");
        } else {
            $query->orderByRaw("CAST(SUBSTRING(SP_MA, 3) AS UNSIGNED) ASC")->take(8);
        }

        $sanPhams = $query->get()->map(function ($sp) {
            // 1. Lấy ảnh đại diện có góc chụp là "Trước" từ bảng HINHANHSANPHAM
            $hinhAnhDaiDien = $sp->hinhAnh->firstWhere('HA_GOCCHUP', 'Trước');
            if (!$hinhAnhDaiDien) {
                $hinhAnhDaiDien = $sp->hinhAnh->first();
            }
            
            $duongDan = $hinhAnhDaiDien ? $hinhAnhDaiDien->HA_DUONGDAN : null;
            $sp->SP_HINHANH = $duongDan ? asset($duongDan) : 'https://via.placeholder.com/300x200?text=No+Image';

            // 2. Lấy giá mới nhất theo cột TD_NGAY và lấy đơn giá từ cột GSP_DG
            $giaMoiNhat = $sp->giaSanPham->sortByDesc('TD_NGAY')->first();
            $sp->SP_GIA = $giaMoiNhat ? $giaMoiNhat->GSP_DG : 0;

            // 3. Lấy tên độ tuổi từ bảng GIAIDOANPHATTRIEN (cột GDPT_TEN)
            $sp->SP_DOTUOI = $sp->giaiDoanPhatTrien ? $sp->giaiDoanPhatTrien->GDPT_TEN : 'Đang cập nhật';

            // Format đánh giá và phản hồi cho modal
            $sp->formatted_reviews = $sp->danhGia ? $sp->danhGia->map(function ($dg) {
                return [
                    'sao' => $dg->DG_SOSAO ?? 5,
                    'noidung' => $dg->DG_NOIDUNG,
                    'phanhois' => $dg->phanHois ? $dg->phanHois->map(function ($ph) {
                        return [
                            'noidung' => $ph->PH_NOIDUNG,
                            'ngay' => $ph->PH_NGAY
                        ];
                    }) : []
                ];
            }) : [];

            return $sp;
        });

        return view('frontend.home', compact('sanPhams', 'search'));
    }
}