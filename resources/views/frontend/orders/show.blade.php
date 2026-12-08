@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng | Shop Đồ Chơi')
@section('content')
<div class="container py-4">
    <h2>Chi tiết đơn hàng: {{ $order->HD_MA }}</h2>
    <p><strong>Ngày lập:</strong> {{ \Carbon\Carbon::parse($order->HD_NGAYLAP)->format('d/m/Y') }}</p>
    <p><strong>Trạng thái:</strong> {{ $order->HD_TRANGTHAI }}</p>
    <p><strong>Phương thức thanh toán:</strong> {{ $order->PTTT_TEN }}</p>
    <p><strong>Đơn vận chuyển:</strong> {{ $order->DVC_TEN ?? 'Chưa cập nhật' }}</p>
    @if(!empty($order->NVC_TEN))
        <p><strong>Nhà vận chuyển:</strong> {{ $order->NVC_TEN }}</p>
    @endif
    @if(!empty($order->KM_TEN))
        <p><strong>Khuyến mãi:</strong> {{ $order->KM_TEN }}</p>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @php $tienHang = 0; @endphp
            @foreach($items as $item)
                @php
                    $thanhTien = $item->CTHD_GIA * $item->CTHD_SOLUONG;
                    $tienHang += $thanhTien;
                @endphp
                <tr>
                    <td>{{ $item->SP_TEN }}</td>
                    <td>{{ $item->CTHD_SOLUONG }}</td>
                    <td>{{ number_format($item->CTHD_GIA, 0, ',', '.') }} VND</td>
                    <td>{{ number_format($thanhTien, 0, ',', '.') }} VND</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @php
        $phiVanChuyen = (float) ($order->PHI_VAN_CHUYEN ?? 0);
    @endphp

    <div class="mt-3">
        <p class="mb-1"><strong>Tiền hàng:</strong> {{ number_format($tienHang, 0, ',', '.') }} VND</p>
        <p class="mb-1"><strong>Phí vận chuyển:</strong> {{ number_format($phiVanChuyen, 0, ',', '.') }} VND</p>
        <p class="fs-5"><strong>Tổng tiền:</strong> {{ number_format($order->HD_TONGTIEN, 0, ',', '.') }} VND</p>
    </div>

    <a href="{{ route('orders.index') }}" class="btn btn-secondary mt-2">Quay lại</a>
</div>
@endsection