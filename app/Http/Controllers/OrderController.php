<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $customer = Auth::guard('khachhang')->user();

        if (!$customer) {
            return redirect()->route('login');
        }

        $orders = DB::table('HOADON as hd')
            ->join('GIOHANG as gh', 'hd.GH_MA', '=', 'gh.GH_MA')
            ->join('PHUONGTHUCTHANHTOAN as pt', 'hd.PTTT_MA', '=', 'pt.PTTT_MA')
            ->leftJoin('DONVANCHUYEN as dvc', 'hd.DVC_MA', '=', 'dvc.DVC_MA')
            ->leftJoin('NHAVANCHUYEN as nvc', 'dvc.NVC_MA', '=', 'nvc.NVC_MA')
            ->leftJoin('KHUYENMAI as km', 'hd.KM_MA', '=', 'km.KM_MA')
            ->where('gh.KH_MA', $customer->KH_MA)
            ->select(
                'hd.HD_MA',
                'hd.HD_NGAYLAP',
                'hd.HD_TRANGTHAI',
                'hd.HD_TRANGTHAI_TT',
                'hd.HD_TONGTIEN',
                'pt.PTTT_TEN',
                'dvc.DVC_TEN',
                'nvc.NVC_TEN',
                DB::raw('COALESCE(nvc.NVC_CHIPHI, 0) as PHI_VAN_CHUYEN'),
                'km.KM_TEN'
            )
            ->orderByRaw("CAST(SUBSTRING(hd.HD_MA, 3) AS UNSIGNED) DESC")
            ->get();

        $ratedOrders = DB::table('DANHGIA')
            ->where('KH_MA', $customer->KH_MA)
            ->pluck('HD_MA')
            ->toArray();

        foreach ($orders as $order) {
            $order->da_danh_gia = in_array($order->HD_MA, $ratedOrders);
        }

        return view('frontend.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $customer = Auth::guard('khachhang')->user();

        if (!$customer) {
            return redirect()->route('login');
        }

        $order = DB::table('HOADON as hd')
            ->join('GIOHANG as gh', 'hd.GH_MA', '=', 'gh.GH_MA')
            ->join('PHUONGTHUCTHANHTOAN as pt', 'hd.PTTT_MA', '=', 'pt.PTTT_MA')
            ->leftJoin('DONVANCHUYEN as dvc', 'hd.DVC_MA', '=', 'dvc.DVC_MA')
            ->leftJoin('NHAVANCHUYEN as nvc', 'dvc.NVC_MA', '=', 'nvc.NVC_MA')
            ->leftJoin('KHUYENMAI as km', 'hd.KM_MA', '=', 'km.KM_MA')
            ->where('hd.HD_MA', $id)
            ->where('gh.KH_MA', $customer->KH_MA)
            ->select(
                'hd.HD_MA',
                'hd.HD_NGAYLAP',
                'hd.HD_TRANGTHAI',
                'hd.HD_TRANGTHAI_TT',
                'hd.HD_TONGTIEN',
                'pt.PTTT_TEN',
                'dvc.DVC_TEN',
                'nvc.NVC_TEN',
                DB::raw('COALESCE(nvc.NVC_CHIPHI, 0) as PHI_VAN_CHUYEN'),
                'km.KM_TEN'
            )
            ->first();

        if (!$order) {
            abort(404);
        }

        $items = DB::table('CHITIET_HD as ct')
            ->join('SANPHAM as sp', 'ct.SP_MA', '=', 'sp.SP_MA')
            ->leftJoin('HINHANHSANPHAM as ha', function ($join) {
                $join->on('sp.SP_MA', '=', 'ha.SP_MA')
                     ->where('ha.HA_GOCCHUP', '=', 'Trước');
            })
            ->where('ct.HD_MA', $id)
            ->select(
                'sp.SP_MA',
                'sp.SP_TEN',
                'ha.HA_DUONGDAN as SP_HINHANH',
                'ct.CTHD_SL as CTHD_SOLUONG',
                'ct.CTHD_DG as CTHD_GIA'
            )
            ->get();

        return view('frontend.orders.show', compact('order', 'items'));
    }

    public function cancel($id)
    {
        $customer = Auth::guard('khachhang')->user();

        if (!$customer) {
            return redirect()->route('login');
        }

        try {
            DB::transaction(function () use ($id, $customer) {
                $order = DB::table('HOADON as hd')
                    ->join('GIOHANG as gh', 'hd.GH_MA', '=', 'gh.GH_MA')
                    ->where('hd.HD_MA', $id)
                    ->where('gh.KH_MA', $customer->KH_MA)
                    ->lockForUpdate()
                    ->select('hd.*')
                    ->first();

                if (!$order) {
                    abort(404);
                }

                if ($order->HD_TRANGTHAI !== 'Chờ xử lý') {
                    throw new \RuntimeException('Chỉ có thể hủy đơn hàng đang ở trạng thái Chờ xử lý.');
                }

                $details = DB::table('CHITIET_HD')
                    ->where('HD_MA', $id)
                    ->get();

                foreach ($details as $item) {
                    DB::table('SANPHAM')
                        ->where('SP_MA', $item->SP_MA)
                        ->increment('SP_SOLUONGTON', (int) $item->CTHD_SL);
                }

                $updateData = [
                    'HD_TRANGTHAI' => 'Đã hủy',
                ];

                if ($order->HD_TRANGTHAI_TT === 'Đã thanh toán') {
                    $updateData['HD_TRANGTHAI_TT'] = 'Đã hoàn tiền';
                }

                DB::table('HOADON')
                    ->where('HD_MA', $id)
                    ->update($updateData);
            });

            return redirect()->route('orders.index')
                ->with('success', "Đã hủy đơn hàng {$id} thành công.");
        } catch (\RuntimeException $e) {
            return redirect()->route('orders.index')
                ->with('error', $e->getMessage());
        }
    }

    public function review($id)
    {
        $customer = Auth::guard('khachhang')->user();

        if (!$customer) {
            return redirect()->route('login');
        }

        $order = DB::table('HOADON as hd')
            ->join('GIOHANG as gh', 'hd.GH_MA', '=', 'gh.GH_MA')
            ->where('hd.HD_MA', $id)
            ->where('gh.KH_MA', $customer->KH_MA)
            ->select('hd.*')
            ->first();

        if (!$order) {
            abort(404);
        }

        if (
            $order->HD_TRANGTHAI != 'Đã giao' &&
            $order->HD_TRANGTHAI != 'Hoàn thành'
        ) {
            return redirect()->route('orders.index')
                ->with('error', 'Đơn hàng chưa thể đánh giá.');
        }

        $exists = DB::table('DANHGIA')
            ->where('HD_MA', $id)
            ->where('KH_MA', $customer->KH_MA)
            ->exists();

        if ($exists) {
            return redirect()->route('orders.index')
                ->with('error', 'Đơn hàng đã được đánh giá.');
        }

        $items = DB::table('CHITIET_HD as ct')
            ->join('SANPHAM as sp', 'ct.SP_MA', '=', 'sp.SP_MA')
            ->leftJoin('HINHANHSANPHAM as ha', function ($join) {
                $join->on('sp.SP_MA', '=', 'ha.SP_MA')
                     ->where('ha.HA_GOCCHUP', '=', 'Trước');
            })
            ->where('ct.HD_MA', $id)
            ->select(
                'sp.SP_MA',
                'sp.SP_TEN',
                'ha.HA_DUONGDAN as SP_HINHANH'
            )
            ->get();

        return view('frontend.orders.review', compact('order', 'items'));
    }

    public function submitReview(Request $request, $id)
    {
        $customer = Auth::guard('khachhang')->user();

        if (!$customer) {
            return redirect()->route('login');
        }

        $request->validate([
            'rating' => 'required|array'
        ]);

        $max = DB::table('DANHGIA')
            ->select(DB::raw("MAX(CAST(SUBSTRING(DG_MA,3) AS UNSIGNED)) as maxid"))
            ->first();

        $next = $max->maxid ?? 0;

        foreach ($request->rating as $sp => $rating) {
            $next++;

            DB::table('DANHGIA')->insert([
                'DG_MA' => 'DG' . str_pad($next, 3, '0', STR_PAD_LEFT),
                'HD_MA' => $id,
                'KH_MA' => $customer->KH_MA,
                'SP_MA' => $sp,
                'DG_SOSAO' => $rating,
                'DG_NOIDUNG' => $request->comment[$sp] ?? null,
                'DG_NGAY' => now()->toDateString()
            ]);
        }

        return redirect()->route('orders.index')
            ->with('success', 'Đánh giá thành công!');
    }
}