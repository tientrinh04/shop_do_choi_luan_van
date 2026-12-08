@extends('admin.layout')

@section('title', 'Lịch sử mua hàng')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="bi bi-clock-history"></i>
            Lịch sử mua hàng
        </h2>

        <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">
            Quay lại
        </a>
    </div>

    {{-- Thông tin khách hàng --}}
    <div class="card mb-4 shadow-sm">

        <div class="card-header bg-primary text-white">
            Thông tin khách hàng
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6">
                    <p><strong>Mã khách hàng:</strong> {{ $customer->KH_MA }}</p>
                    <p><strong>Họ tên:</strong> {{ $customer->KH_TEN }}</p>
                    <p><strong>Email:</strong> {{ $customer->KH_EMAIL }}</p>
                </div>

                <div class="col-md-6">
                    <p><strong>Số điện thoại:</strong> {{ $customer->KH_SDT }}</p>
                    <p><strong>Địa chỉ:</strong> {{ $customer->KH_DIACHI }}</p>
                    <p><strong>Ngày đăng ký:</strong>
                        {{ \Carbon\Carbon::parse($customer->KH_NGAYDK)->format('d/m/Y') }}
                    </p>
                </div>

            </div>

        </div>

    </div>

    {{-- Danh sách hóa đơn --}}
    <div class="card shadow-sm">

        <div class="card-header bg-success text-white">
            Danh sách hóa đơn
        </div>

        <div class="card-body p-0">

            <table class="table table-bordered table-hover mb-0">

                <thead class="table-light">

                <tr class="text-center">

                    <th>Mã hóa đơn</th>
                    <th>Ngày lập</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>

                </tr>

                </thead>

                <tbody>

                @forelse($orders as $order)

                    <tr>

                        <td class="text-center">
                            {{ $order->HD_MA }}
                        </td>

                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($order->HD_NGAYLAP)->format('d/m/Y') }}
                        </td>

                        <td class="text-end text-danger fw-bold">
                            {{ number_format($order->HD_TONGTIEN) }} đ
                        </td>

                        <td class="text-center">
                            {{ $order->HD_TRANGTHAI }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center text-muted">
                            Khách hàng chưa có hóa đơn nào.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection