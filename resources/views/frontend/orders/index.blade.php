@extends('layouts.app')

@section('title', 'Xem lịch sử mua hàng | Shop Đồ Chơi')
@section('content')
<div class="container py-4">
    <h2 class="mb-3">Lịch sử đơn hàng</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered mt-2 text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày lập</th>
                    <th>Trạng thái</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Vận chuyển</th>
                    <th>Chi tiết</th>
                    <th>Đánh giá</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                <tr>
                    <td><strong>{{ $order->HD_MA }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($order->HD_NGAYLAP)->format('d/m/Y') }}</td>
                    <td>
                        @php
                            $badgeClass = match($order->HD_TRANGTHAI) {
                                'Chờ xử lý'     => 'bg-warning text-dark',
                                'Đã xác nhận'   => 'bg-info text-dark',
                                'Đang chuẩn bị' => 'bg-primary',
                                'Đang giao'     => 'bg-primary',
                                'Hoàn thành'    => 'bg-success',
                                'Đã hủy'        => 'bg-danger',
                                default         => 'bg-secondary',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $order->HD_TRANGTHAI }}</span>
                    </td>
                    <td>{{ number_format($order->HD_TONGTIEN, 0, ',', '.') }} VND</td>
                    <td>{{ $order->PTTT_TEN }}</td>
                    <td>{{ $order->DVC_TEN }}</td>
                    <td>
                        <a href="{{ route('order.history.detail', $order->HD_MA) }}"
                           class="btn btn-primary btn-sm">Xem</a>
                    </td>

                    <td>
                        @if($order->HD_TRANGTHAI === 'Đã giao' || $order->HD_TRANGTHAI === 'Hoàn thành')
                            @if(isset($order->da_danh_gia) && $order->da_danh_gia)
                                <span class="text-muted">Đã đánh giá</span>
                            @else
                                <a href="{{ route('order.review', $order->HD_MA) }}" class="btn btn-success btn-sm">Đánh giá</a>
                            @endif
                        @else
                            <span class="text-muted">Chưa thể đánh giá</span>
                        @endif
                    </td>

                    <td>
                        @if($order->HD_TRANGTHAI === 'Chờ xử lý')
                            <form action="{{ route('orders.cancel', $order->HD_MA) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Bạn có chắc chắn muốn hủy đơn hàng {{ $order->HD_MA }} không?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger btn-sm">Hủy đơn</button>
                            </form>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">Chưa có đơn hàng nào</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection