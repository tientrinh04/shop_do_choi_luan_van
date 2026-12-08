<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;
use App\Models\LoaiSanPham;
use App\Models\ChiTietKM;

class SanPhamController extends Controller
{
    public function index(Request $request)
    {
        $query = SanPham::with([
            'danhGia.phanHois',
            'loaiSanPham',
            'hinhAnh',
            'giaSanPham',
            'giaiDoanPhatTrien'
        ]);

        $selectedProduct = null;
        $otherProductsForAge = collect(); // Danh sách sản phẩm "ngoài ra" cùng độ tuổi

        /*
        |--------------------------------------------------------------------------
        | 0.1 Xử lý khi bấm chọn sản phẩm từ Chatbot (focus_sp)
        |--------------------------------------------------------------------------
        */
        if ($request->filled('focus_sp')) {
            $focusSpMa = $request->input('focus_sp');
            $selectedProduct = SanPham::with([
                'danhGia.phanHois', 'loaiSanPham', 'hinhAnh', 'giaSanPham', 'giaiDoanPhatTrien'
            ])->where('SP_MA', $focusSpMa)->first();

            if ($selectedProduct && $selectedProduct->GDPT_MA) {
                // Lấy các sản phẩm còn lại cùng giai đoạn phát triển (trừ sản phẩm đang chọn)
                $otherProductsForAge = SanPham::with([
                    'danhGia.phanHois', 'loaiSanPham', 'hinhAnh', 'giaSanPham', 'giaiDoanPhatTrien'
                ])
                ->where('GDPT_MA', $selectedProduct->GDPT_MA)
                ->where('SP_MA', '!=', $focusSpMa)
                ->get();

                // Gán trực tiếp vào query chính để hiển thị sản phẩm được chọn lên đầu (hoặc bạn có thể dùng biến riêng ở view)
                $query->where('SP_MA', $focusSpMa);
            }
        }
        /*
        |--------------------------------------------------------------------------
        | 0.2 Lọc theo chương trình khuyến mãi (Khi bấm từ trang khuyến mãi sang)
        |--------------------------------------------------------------------------
        */
        elseif ($request->filled('km')) {
            $kmMa = $request->input('km');
            $spMaList = ChiTietKM::where('KM_MA', $kmMa)->pluck('SP_MA');
            $query->whereIn('SP_MA', $spMaList);
        }
        /*
        |--------------------------------------------------------------------------
        | 1. Tìm kiếm bằng hình ảnh
        |--------------------------------------------------------------------------
        */
        elseif ($request->filled('image_result')) {
            $query->where('SP_MA', $request->input('image_result'));
        } else {
            /*
            |--------------------------------------------------------------------------
            | 2. Tìm kiếm đa năng theo từ khóa
            |--------------------------------------------------------------------------
            */
            if ($request->filled('search')) {
                $keyword = trim($request->input('search'));

                $query->where(function ($q) use ($keyword) {
                    $q->where('SP_TEN', 'like', '%' . $keyword . '%')
                      ->orWhereHas('giaiDoanPhatTrien', function ($sub) use ($keyword) {
                          $sub->where('GDPT_TEN', 'like', '%' . $keyword . '%');
                      })
                      ->orWhere('SP_GIOITINH', 'like', '%' . $keyword . '%')
                      ->orWhereHas('loaiSanPham', function ($subQuery) use ($keyword) {
                          $subQuery->where('LSP_TEN', 'like', '%' . $keyword . '%');
                      });
                });
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Bộ lọc riêng từng tiêu chí (Filter)
            |--------------------------------------------------------------------------
            */
            if ($request->filled('loai')) {
                $query->where('LSP_MA', $request->input('loai'));
            }

            if ($request->filled('dotuoi')) {
                $query->whereHas('giaiDoanPhatTrien', function ($sub) use ($request) {
                    $sub->where('GDPT_TEN', 'like', '%' . $keyword = trim($request->input('dotuoi')) . '%');
                });
            }

            if ($request->filled('gioitinh')) {
                $query->where('SP_GIOITINH', $request->input('gioitinh'));
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Sắp xếp, Lấy dữ liệu & Map các thuộc tính hiển thị
        |--------------------------------------------------------------------------
        */
        $sanPhams = $query
            ->orderByRaw("CAST(SUBSTRING(SP_MA, 3) AS UNSIGNED) ASC")
            ->get()
            ->map(function ($sp) {
                // Xử lý ảnh đại diện và thông tin phụ...
                $hinhAnhDaiDien = $sp->hinhAnh->firstWhere('HA_GOCCHUP', 'Trước');
                if (!$hinhAnhDaiDien) {
                    $hinhAnhDaiDien = $sp->hinhAnh->first();
                }
                $duongDan = $hinhAnhDaiDien ? $hinhAnhDaiDien->HA_DUONGDAN : null;
                $sp->SP_HINHANH = $duongDan ? asset($duongDan) : 'https://via.placeholder.com/300x200?text=No+Image';

                $listImages = $sp->hinhAnh->map(function ($ha) {
                    return $ha->HA_DUONGDAN ? asset($ha->HA_DUONGDAN) : 'https://via.placeholder.com/300x200?text=No+Image';
                })->toArray();

                if (empty($listImages)) {
                    $listImages = [$sp->SP_HINHANH];
                }
                $sp->listImages = $listImages;

                $giaMoiNhat = $sp->giaSanPham->sortByDesc('TD_NGAY')->first();
                $sp->SP_GIA = $giaMoiNhat ? $giaMoiNhat->GSP_DG : 0;

                $sp->SP_DOTUOI = $sp->giaiDoanPhatTrien ? $sp->giaiDoanPhatTrien->GDPT_TEN : 'Đang cập nhật';

                $sp->formatted_reviews = $sp->danhGia ? $sp->danhGia->map(function ($dg) {
                    return [
                        'sao' => $dg->DG_SAO ?? 5,
                        'noidung' => $dg->DG_NOIDUNG ?? '',
                        'phanhois' => $dg->phanHois ? $dg->phanHois->map(function ($ph) {
                            return [
                                'noidung' => $ph->PH_NOIDUNG ?? '',
                                'ngay' => $ph->PH_NGAY ?? ''
                            ];
                        }) : []
                    ];
                }) : [];

                return $sp;
            });

        // (Tùy chọn) Xử lý map tương tự cho danh sách $otherProductsForAge nếu cần hiển thị đầy đủ hình ảnh/giá ngoài view
        $otherProductsForAge = $otherProductsForAge->map(function ($sp) {
            $hinhAnhDaiDien = $sp->hinhAnh->firstWhere('HA_GOCCHUP', 'Trước') ?? $sp->hinhAnh->first();
            $sp->SP_HINHANH = $hinhAnhDaiDien ? asset($hinhAnhDaiDien->HA_DUONGDAN) : 'https://via.placeholder.com/300x200?text=No+Image';
            $giaMoiNhat = $sp->giaSanPham->sortByDesc('TD_NGAY')->first();
            $sp->SP_GIA = $giaMoiNhat ? $giaMoiNhat->GSP_DG : 0;
            return $sp;
        });

        $loaiSPs = LoaiSanPham::all();

        return view('frontend.product', [
            'sanPhams' => $sanPhams,
            'loaiSPs'  => $loaiSPs,
            'search'   => $request->input('search'),
            'otherProductsForAge' => $otherProductsForAge // Truyền thêm biến này ra view blade
        ]);
    }

    public function searchSuggestions(Request $request)
    {
        $keyword = trim($request->input('query', ''));

        if (empty($keyword)) {
            return response()->json([]);
        }

        $results = SanPham::where('SP_TEN', 'like', '%' . $keyword . '%')
            ->limit(5)
            ->pluck('SP_TEN');

        return response()->json($results);
    }
}