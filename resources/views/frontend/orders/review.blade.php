@extends('layouts.app')

@section('title', 'Xem lịch sử mua hàng | Shop Đồ Chơi')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Đánh giá đơn hàng: <strong>{{ $order->HD_MA }}</strong></h2>

    <form action="{{ route('order.review.submit', $order->HD_MA) }}" method="POST">
        @csrf

        <table class="table table-striped table-bordered align-middle">
            <thead class="text-center table-secondary">
                <tr>
                    <th>Sản phẩm</th>
                    <th>Đánh giá (1 – 5 sao)</th>
                    <th>Bình luận</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                <tr>
                    <td>{{ $item->SP_TEN }}</td>
                    <td>
                        <select name="rating[{{ $item->SP_MA }}]" class="form-select">
                            @for ($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ old("rating.$item->SP_MA") == $i ? 'selected' : '' }}>
                                    {{ $i }} Sao
                                </option>
                            @endfor
                        </select>
                    </td>
                    <td>
                        <textarea name="comment[{{ $item->SP_MA }}]" 
                                  class="form-control form-control-sm" rows="2">{{ old("comment.$item->SP_MA") }}</textarea>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            <button type="submit" class="btn btn-success me-2">Gửi đánh giá</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>
@endsection
