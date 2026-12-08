<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SanPham;
use App\Models\GioHang;
use App\Models\ChiTietKM;
use App\Models\NhaVanChuyen;
use App\Models\PhuongThucThanhToan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private function getUserCart($khMa)
    {
        $gioHang = GioHang::where('KH_MA', $khMa)->lockForUpdate()->first();

        if (!$gioHang) {
            $lastGH = GioHang::selectRaw('MAX(CAST(SUBSTRING(GH_MA, 3) AS UNSIGNED)) as max_number')
                ->lockForUpdate()
                ->first();
            $newGHNumber = ($lastGH && $lastGH->max_number) ? $lastGH->max_number + 1 : 1;
            $ghMa = 'GH' . str_pad($newGHNumber, 3, '0', STR_PAD_LEFT);

            $gioHang = GioHang::create([
                'GH_MA' => $ghMa,
                'KH_MA' => $khMa,
            ]);
        }

        return $gioHang;
    }

    private function getAllActivePromos($now)
    {
        $allActivePromos = collect();

        $activePromotions = ChiTietKM::with('khuyenMai')
            ->whereHas('khuyenMai', function ($query) use ($now) {
                $query->where('KM_TGBD', '<=', $now)
                      ->where('KM_TGKT', '>=', $now);
            })
            ->get();

        foreach ($activePromotions as $ctkm) {
            if (!$ctkm->khuyenMai) {
                continue;
            }

            $percent = (float) ($ctkm->CTKM_TLGIAM > 0 ? $ctkm->CTKM_TLGIAM : ($ctkm->khuyenMai->KM_TLGIAM ?? 0));

            $promoObject = (object) [
                'KM_MA'     => $ctkm->khuyenMai->KM_MA,
                'KM_TEN'    => $ctkm->khuyenMai->KM_TEN,
                'SP_MA'     => $ctkm->SP_MA,
                'KM_TLGIAM' => $percent,
            ];

            if (!$allActivePromos->has($ctkm->SP_MA)) {
                $allActivePromos->put($ctkm->SP_MA, collect());
            }

            $allActivePromos[$ctkm->SP_MA]->push($promoObject);
        }

        return $allActivePromos;
    }

    private function calculateItemDiscount($price, $selectedKm, $availablePromos)
    {
        $discountPerItem = 0;
        $selectedKmMessage = '';
        $selectedPromo = null;

        if ($selectedKm) {
            $selectedPromo = $availablePromos->firstWhere('KM_MA', $selectedKm);

            if ($selectedPromo) {
                $percent = max(0, min(100, (float) $selectedPromo->KM_TLGIAM));
                $discountPerItem = ($price * $percent) / 100;

                $formattedPercent = rtrim(rtrim(number_format($percent, 2, '.', ''), '0'), '.');
                $selectedKmMessage = "Đã giảm {$formattedPercent}% (" . number_format($discountPerItem, 0, ',', '.') . " VNĐ)";
            }
        }

        $finalPrice = max(0, $price - $discountPerItem);

        return [
            'discount'            => $discountPerItem,
            'final_price'         => $finalPrice,
            'selected_km_message' => $selectedKmMessage,
            'selected_promo'      => $selectedPromo,
        ];
    }

    private function generateNextDvcCode()
    {
        $lastDVC = DB::table('DONVANCHUYEN')
            ->selectRaw('MAX(CAST(SUBSTRING(DVC_MA, 4) AS UNSIGNED)) as max_number')
            ->lockForUpdate()
            ->first();

        $nextNumber = ($lastDVC && $lastDVC->max_number) ? ((int) $lastDVC->max_number) + 1 : 1;

        return 'DVC' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
    }

    private function pushCartOrder($productId)
    {
        $productId = (string) $productId;
        $order = session()->get('cart_order', []);
        $order = array_values(array_filter($order, fn($id) => (string) $id !== $productId));
        $order[] = $productId;
        session()->put('cart_order', $order);
    }

    private function removeCartOrder($productId)
    {
        $productId = (string) $productId;
        $order = session()->get('cart_order', []);
        $order = array_values(array_filter($order, fn($id) => (string) $id !== $productId));
        session()->put('cart_order', $order);
    }

    private function sortCartNewestFirst(array $cart)
    {
        if (empty($cart)) {
            return [];
        }

        $order = session()->get('cart_order', []);
        $sorted = [];

        foreach (array_reverse($order) as $id) {
            if (array_key_exists($id, $cart)) {
                $sorted[$id] = $cart[$id];
            }
        }

        foreach (array_reverse($cart, true) as $id => $item) {
            if (!array_key_exists($id, $sorted)) {
                $sorted[$id] = $item;
            }
        }

        return $sorted;
    }

    public function index()
    {
        $cart = [];
        $now = now()->toDateString();
        $allActivePromos = $this->getAllActivePromos($now);
        $sessionProductKms = session()->get('product_km', []);

        if (Auth::guard('khachhang')->check()) {
            $user = Auth::guard('khachhang')->user();
            $gioHang = $this->getUserCart($user->KH_MA);
            $chiTietDB = DB::table('CHITIET_GH')->where('GH_MA', $gioHang->GH_MA)->get();

            foreach ($chiTietDB as $item) {
                $product = SanPham::with(['hinhAnh', 'giaSanPham'])->find($item->SP_MA);
                if (!$product) {
                    continue;
                }

                $hinhAnhDaiDien = $product->hinhAnh->firstWhere('HA_GOCCHUP', 'Trước') ?? $product->hinhAnh->first();
                $image = $hinhAnhDaiDien ? $hinhAnhDaiDien->HA_DUONGDAN : null;
                $price = (float) $item->CTGH_DG;

                $availablePromos = $allActivePromos->get($item->SP_MA, collect());
                $selectedKm = $sessionProductKms[$item->SP_MA] ?? null;

                $calc = $this->calculateItemDiscount($price, $selectedKm, $availablePromos);

                $cart[$item->SP_MA] = [
                    'name'                 => $product->SP_TEN,
                    'price'                => $price,
                    'qty'                  => (int) $item->CTGH_SL,
                    'image'                => $image,
                    'available_promotions' => $availablePromos,
                    'selected_km'          => $selectedKm,
                    'discount'             => $calc['discount'],
                    'final_price'          => $calc['final_price'],
                    'selected_km_message'  => $calc['selected_km_message'],
                ];
            }
        } else {
            $sessionCart = session()->get('cart', []);

            foreach ($sessionCart as $id => $item) {
                $availablePromos = $allActivePromos->get($id, collect());
                $selectedKm = $sessionProductKms[$id] ?? null;
                $price = (float) ($item['price'] ?? 0);

                $calc = $this->calculateItemDiscount($price, $selectedKm, $availablePromos);

                $cart[$id] = array_merge($item, [
                    'available_promotions' => $availablePromos,
                    'selected_km'          => $selectedKm,
                    'discount'             => $calc['discount'],
                    'final_price'          => $calc['final_price'],
                    'selected_km_message'  => $calc['selected_km_message'],
                ]);
            }
        }

        $cart = $this->sortCartNewestFirst($cart);

        $tongTienSanPham = 0;
        $tongGiamGia = 0;
        $tongSoLuong = 0;

        foreach ($cart as $item) {
            $qty = (int) ($item['qty'] ?? 0);
            $finalPrice = (float) ($item['final_price'] ?? ($item['price'] ?? 0));
            $discount = (float) ($item['discount'] ?? 0);

            $tongSoLuong += $qty;
            $tongTienSanPham += $finalPrice * $qty;
            $tongGiamGia += $discount * $qty;
        }

        $nhaVanChuyen = NhaVanChuyen::orderBy('NVC_MA')->get();
        $phuongThucThanhToan = PhuongThucThanhToan::all();

        return view('frontend.cart', compact(
            'cart',
            'nhaVanChuyen',
            'phuongThucThanhToan',
            'tongTienSanPham',
            'tongGiamGia',
            'tongSoLuong'
        ));
    }

    public function add(Request $request, $id)
    {
        $product = SanPham::with(['hinhAnh', 'giaSanPham'])->findOrFail($id);

        $giaMoiNhat = $product->giaSanPham->sortByDesc('TD_NGAY')->first();
        $price = $giaMoiNhat ? (float) $giaMoiNhat->GSP_DG : 0;

        $hinhAnhDaiDien = $product->hinhAnh->firstWhere('HA_GOCCHUP', 'Trước') ?? $product->hinhAnh->first();
        $image = $hinhAnhDaiDien ? $hinhAnhDaiDien->HA_DUONGDAN : null;

        if (Auth::guard('khachhang')->check()) {
            $user = Auth::guard('khachhang')->user();
            $gioHang = $this->getUserCart($user->KH_MA);

            $exist = DB::table('CHITIET_GH')
                ->where('GH_MA', $gioHang->GH_MA)
                ->where('SP_MA', $id)
                ->first();

            if ($exist) {
                DB::table('CHITIET_GH')
                    ->where('GH_MA', $gioHang->GH_MA)
                    ->where('SP_MA', $id)
                    ->update(['CTGH_SL' => $exist->CTGH_SL + 1]);
            } else {
                DB::table('CHITIET_GH')->insert([
                    'GH_MA'   => $gioHang->GH_MA,
                    'SP_MA'   => $id,
                    'CTGH_SL' => 1,
                    'CTGH_DG' => $price,
                ]);
            }
        } else {
            $cart = session()->get('cart', []);

            if (isset($cart[$id])) {
                $cart[$id]['qty']++;
            } else {
                $cart[$id] = [
                    'name'  => $product->SP_TEN,
                    'price' => $price,
                    'qty'   => 1,
                    'image' => $image,
                ];
            }

            session()->put('cart', $cart);
        }

        $this->pushCartOrder($id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã thêm vào giỏ hàng!',
            ]);
        }

        return back()->with('success', 'Đã thêm vào giỏ hàng!');
    }

    public function updateQty(Request $request, $id)
    {
        $qty = max(1, intval($request->qty));

        if (Auth::guard('khachhang')->check()) {
            $user = Auth::guard('khachhang')->user();
            $gioHang = GioHang::where('KH_MA', $user->KH_MA)->first();

            if ($gioHang) {
                DB::table('CHITIET_GH')
                    ->where('GH_MA', $gioHang->GH_MA)
                    ->where('SP_MA', $id)
                    ->update(['CTGH_SL' => $qty]);

                return response()->json(['success' => true]);
            }
        } else {
            $cart = session()->get('cart', []);

            if (isset($cart[$id])) {
                $cart[$id]['qty'] = $qty;
                session()->put('cart', $cart);
                return response()->json(['success' => true]);
            }
        }

        return response()->json(['success' => false], 404);
    }

    public function remove($id)
    {
        if (Auth::guard('khachhang')->check()) {
            $user = Auth::guard('khachhang')->user();
            $gioHang = GioHang::where('KH_MA', $user->KH_MA)->first();

            if ($gioHang) {
                DB::table('CHITIET_GH')
                    ->where('GH_MA', $gioHang->GH_MA)
                    ->where('SP_MA', $id)
                    ->delete();
            }
        } else {
            $cart = session()->get('cart', []);
            if (isset($cart[$id])) {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
        }

        $this->removeCartOrder($id);

        $sessionProductKms = session()->get('product_km', []);
        if (isset($sessionProductKms[$id])) {
            unset($sessionProductKms[$id]);
            session()->put('product_km', $sessionProductKms);
        }

        return redirect('/cart')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
    }

    public function applyProductPromotion(Request $request)
    {
        $productId = $request->input('product_id');
        $kmCode = $request->input('km_code');

        if (!$productId) {
            return response()->json([
                'success' => false,
                'message' => 'Không xác định được sản phẩm!',
            ]);
        }

        $sessionProductKms = session()->get('product_km', []);

        if (empty($kmCode)) {
            unset($sessionProductKms[$productId]);
            session()->put('product_km', $sessionProductKms);

            return response()->json([
                'success' => true,
                'message' => 'Đã bỏ mã giảm giá!',
            ]);
        }

        $now = now()->toDateString();

        $ctkm = ChiTietKM::with('khuyenMai')
            ->where('SP_MA', $productId)
            ->where('KM_MA', $kmCode)
            ->whereHas('khuyenMai', function ($query) use ($now) {
                $query->where('KM_TGBD', '<=', $now)
                      ->where('KM_TGKT', '>=', $now);
            })
            ->first();

        if (!$ctkm) {
            return response()->json([
                'success' => false,
                'message' => 'Mã khuyến mãi không hợp lệ cho sản phẩm này!',
            ]);
        }

        $percent = (float) ($ctkm->CTKM_TLGIAM > 0 ? $ctkm->CTKM_TLGIAM : ($ctkm->khuyenMai->KM_TLGIAM ?? 0));

        if ($percent <= 0 || $percent > 100) {
            return response()->json([
                'success' => false,
                'message' => 'Phần trăm giảm giá không hợp lệ!',
            ]);
        }

        $sessionProductKms[$productId] = $kmCode;
        session()->put('product_km', $sessionProductKms);

        return response()->json([
            'success' => true,
            'message' => 'Áp dụng mã giảm giá thành công!',
            'percent' => $percent,
        ]);
    }

    public function confirmQrPayment(Request $request)
    {
        if (!Auth::guard('khachhang')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để xác nhận thanh toán!',
            ], 401);
        }

        $request->validate([
            'hd_ma' => 'required|string|max:10',
        ]);

        $user = Auth::guard('khachhang')->user();
        $hdMa = trim($request->input('hd_ma'));

        $order = DB::table('HOADON as hd')
            ->join('GIOHANG as gh', 'hd.GH_MA', '=', 'gh.GH_MA')
            ->where('hd.HD_MA', $hdMa)
            ->where('gh.KH_MA', $user->KH_MA)
            ->select('hd.HD_MA', 'hd.HD_TRANGTHAI')
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng hợp lệ!',
            ], 404);
        }

        if ($order->HD_TRANGTHAI !== 'Đã thanh toán' && $order->HD_TRANGTHAI !== 'Hoàn thành') {
            DB::table('HOADON')
                ->where('HD_MA', $hdMa)
                ->update(['HD_TRANGTHAI' => 'Đã thanh toán']);
        }

        $summary = session()->get('order_summary');
        if (is_array($summary) && ($summary['hd_ma'] ?? null) === $hdMa) {
            $summary['trang_thai'] = 'Đã thanh toán';
            $summary['da_xac_nhan_ck'] = true;
            session()->put('order_summary', $summary);
        }

        return response()->json([
            'success'    => true,
            'trang_thai' => 'Đã thanh toán',
            'message'    => 'Đã cập nhật trạng thái thanh toán cho đơn ' . $hdMa . '!',
        ]);
    }

    public function checkout(Request $request)
    {
        if (!Auth::guard('khachhang')->check()) {
            return redirect()->route('login')->with('error', 'Bạn cần đăng nhập để đặt hàng!');
        }

        $user = Auth::guard('khachhang')->user();

        $request->validate([
            'nvc_ma'            => 'required|string|exists:NHAVANCHUYEN,NVC_MA',
            'payment'           => 'required',
            'selected_products' => 'required|string',
            'KH_TEN'            => 'nullable|string|max:150',
            'KH_SDT'            => 'nullable|string|max:20',
            'sdt'               => 'nullable|string|max:20',
            'diachi'            => 'nullable|string|max:255',
            'dia_chi'           => 'nullable|string|max:255',
        ], [
            'nvc_ma.required'            => 'Vui lòng chọn nhà vận chuyển!',
            'nvc_ma.exists'              => 'Nhà vận chuyển không hợp lệ!',
            'payment.required'           => 'Vui lòng chọn phương thức thanh toán!',
            'selected_products.required' => 'Vui lòng chọn ít nhất một sản phẩm để đặt hàng!',
        ]);

        $rawSdt = $request->input('KH_SDT') ?? $request->input('sdt');
        $rawDiaChi = $request->input('diachi') ?? $request->input('dia_chi');

        $tenNguoiNhan = trim((string) ($request->input('KH_TEN') ?: ($user->KH_TEN ?? $user->KH_HOTEN ?? $user->KH_MA)));
        $sdtGiaoHang = trim((string) ($rawSdt ?: $user->KH_SDT));
        $diaChiGiaoHang = trim((string) ($rawDiaChi ?: $user->KH_DIACHI));

        if ($sdtGiaoHang === '' || $diaChiGiaoHang === '') {
            return redirect('/cart')
                ->with('error', 'Vui lòng nhập đầy đủ số điện thoại và địa chỉ giao hàng!');
        }

        $selectedProductIds = array_values(array_filter(explode(',', $request->input('selected_products'))));
        if (empty($selectedProductIds)) {
            return redirect('/cart')
                ->with('error', 'Vui lòng chọn ít nhất một sản phẩm hợp lệ!');
        }

        $now = now()->toDateString();
        $allActivePromos = $this->getAllActivePromos($now);
        $sessionProductKms = session()->get('product_km', []);

        DB::beginTransaction();
        try {
            $gioHang = $this->getUserCart($user->KH_MA);

            $chiTietGH = DB::table('CHITIET_GH')
                ->where('GH_MA', $gioHang->GH_MA)
                ->whereIn('SP_MA', $selectedProductIds)
                ->lockForUpdate()
                ->get();

            if ($chiTietGH->isEmpty()) {
                DB::rollBack();
                return redirect('/cart')
                    ->with('error', 'Không tìm thấy sản phẩm được chọn trong giỏ hàng!');
            }

            $nhaVanChuyen = NhaVanChuyen::findOrFail($request->input('nvc_ma'));

            if ($user->KH_SDT !== $sdtGiaoHang || $user->KH_DIACHI !== $diaChiGiaoHang) {
                DB::table('KHACHHANG')
                    ->where('KH_MA', $user->KH_MA)
                    ->update([
                        'KH_SDT'    => $sdtGiaoHang,
                        'KH_DIACHI' => $diaChiGiaoHang,
                    ]);
            }

            $lastHD = DB::table('HOADON')
                ->selectRaw('MAX(CAST(SUBSTRING(HD_MA, 3) AS UNSIGNED)) as max_number')
                ->lockForUpdate()
                ->first();
            $newHDNumber = ($lastHD && $lastHD->max_number) ? ((int) $lastHD->max_number) + 1 : 1;
            $hdMa = 'HD' . str_pad($newHDNumber, 3, '0', STR_PAD_LEFT);

            $tongTienHang = 0;
            $chiTietDonHangData = [];
            $orderedItemsSummary = [];

            foreach ($chiTietGH as $item) {
                $price = (float) $item->CTGH_DG;
                $qty = (int) $item->CTGH_SL;

                $product = SanPham::with('hinhAnh')->lockForUpdate()->find($item->SP_MA);
                if (!$product) {
                    throw new \Exception("Sản phẩm mã {$item->SP_MA} không tồn tại!");
                }
                if ($product->SP_SOLUONGTON < $qty) {
                    throw new \Exception("Sản phẩm '{$product->SP_TEN}' không đủ số lượng tồn kho (chỉ còn lại {$product->SP_SOLUONGTON})!");
                }

                $product->SP_SOLUONGTON -= $qty;
                $product->save();

                $availablePromos = $allActivePromos->get($item->SP_MA, collect());
                $selectedKm = $sessionProductKms[$item->SP_MA] ?? null;
                $calc = $this->calculateItemDiscount($price, $selectedKm, $availablePromos);

                $finalPrice = $calc['final_price'];
                $thanhTien = $finalPrice * $qty;
                $tongTienHang += $thanhTien;

                $chiTietDonHangData[] = [
                    'HD_MA'   => $hdMa,
                    'SP_MA'   => $item->SP_MA,
                    'CTHD_SL' => $qty,
                    'CTHD_DG' => $finalPrice,
                ];

                $img = $product->hinhAnh->firstWhere('HA_GOCCHUP', 'Trước') ?? $product->hinhAnh->first();

                $orderedItemsSummary[] = [
                    'sp_ma'      => $item->SP_MA,
                    'sp_ten'     => $product->SP_TEN,
                    'hinh_anh'   => $img?->HA_DUONGDAN,
                    'so_luong'   => $qty,
                    'don_gia'    => $finalPrice,
                    'thanh_tien' => $thanhTien,
                ];
            }

            $phiVanChuyen = (float) ($nhaVanChuyen->NVC_CHIPHI ?? 0);
            $tongThanhToan = $tongTienHang + $phiVanChuyen;

            $dvcMa = $this->generateNextDvcCode();

            DB::table('DONVANCHUYEN')->insert([
                'DVC_MA'          => $dvcMa,
                'NVC_MA'          => $nhaVanChuyen->NVC_MA,
                'DVC_TEN'         => 'Đơn vận chuyển ' . $hdMa . ' - ' . $tenNguoiNhan,
                'DVC_DIACHI'      => $diaChiGiaoHang,
                'DVC_SDT'         => $sdtGiaoHang,
                'DVC_TGBD'        => now()->toDateString(),
                'DVC_TGHOANTHANH' => null,
            ]);

            DB::table('HOADON')->insert([
                'HD_MA'        => $hdMa,
                'KM_MA'        => null,
                'PTTT_MA'      => $request->input('payment'),
                'DVC_MA'       => $dvcMa,
                'NV_MA'        => null,
                'GH_MA'        => $gioHang->GH_MA,
                'HD_NGAYLAP'   => now()->toDateString(),
                'HD_TONGTIEN'  => $tongThanhToan,
                'HD_TRANGTHAI' => 'Chờ xử lý',
            ]);

            DB::table('CHITIET_HD')->insert($chiTietDonHangData);

            DB::table('CHITIET_GH')
                ->where('GH_MA', $gioHang->GH_MA)
                ->whereIn('SP_MA', $selectedProductIds)
                ->delete();

            foreach ($selectedProductIds as $spId) {
                $this->removeCartOrder($spId);
                if (isset($sessionProductKms[$spId])) {
                    unset($sessionProductKms[$spId]);
                }
            }
            session()->put('product_km', $sessionProductKms);

            $paymentMethod = DB::table('PHUONGTHUCTHANHTOAN')
                ->where('PTTT_MA', $request->input('payment'))
                ->first();

            DB::commit();

            $orderSummary = [
                'hd_ma'          => $hdMa,
                'dvc_ma'         => $dvcMa,
                'ngay_lap'       => now()->format('d/m/Y H:i'),
                'trang_thai'     => 'Chờ xử lý',
                'da_xac_nhan_ck' => false,
                'kh_ten'         => $tenNguoiNhan,
                'kh_sdt'         => $sdtGiaoHang,
                'dia_chi'        => $diaChiGiaoHang,
                'nvc_ten'        => $nhaVanChuyen->NVC_TEN,
                'phi_van_chuyen' => $phiVanChuyen,
                'pttt_ma'        => $request->input('payment'),
                'pttt_ten'       => $paymentMethod->PTTT_TEN ?? $request->input('payment'),
                'ghi_chu'        => trim((string) $request->input('note', '')),
                'tien_hang'      => $tongTienHang,
                'tong_tien'      => $tongThanhToan,
                'items'          => $orderedItemsSummary,
            ];

            return redirect('/cart')
                ->with('order_summary', $orderSummary)
                ->with('success', 'Đặt hàng thành công! Mã đơn hàng của bạn là: ' . $hdMa);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect('/cart')
                ->with('error', 'Có lỗi xảy ra khi đặt hàng: ' . $e->getMessage());
        }
    }
}
