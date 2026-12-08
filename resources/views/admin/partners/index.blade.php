@extends('admin.layout')

@section('title', 'Quản lý đối tác')

@section('content')

<div class="container">

    <h2 class="mb-4">
        <i class="bi bi-people-fill"></i>
        Quản lý đối tác
    </h2>

    {{-- Menu chức năng --}}
    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="card shadow h-100 border-0 text-center">
                <div class="card-body py-4">

                    <i class="bi bi-building fs-1 text-primary"></i>

                    <h4 class="mt-3">
                        Nhà sản xuất
                    </h4>

                    <p class="text-muted">
                        Quản lý thông tin các nhà sản xuất sản phẩm.
                    </p>

                    <a href="{{ route('admin.producer.index') }}"
                       class="btn btn-primary">
                        Quản lý
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 border-0 text-center">
                <div class="card-body py-4">

                    <i class="bi bi-truck fs-1 text-success"></i>

                    <h4 class="mt-3">
                        Nhà vận chuyển
                    </h4>

                    <p class="text-muted">
                        Quản lý các công ty vận chuyển.
                    </p>

                    <a href="{{ route('admin.shipping.index') }}"
                       class="btn btn-success">
                        Quản lý
                    </a>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100 border-0 text-center">
                <div class="card-body py-4">

                    <i class="bi bi-box-seam fs-1 text-warning"></i>

                    <h4 class="mt-3">
                        Đơn vận chuyển
                    </h4>

                    <p class="text-muted">
                        Quản lý thông tin đơn vận chuyển.
                    </p>

                    <a href="{{ route('admin.shipping_order.index') }}"
                       class="btn btn-warning text-white">
                        Quản lý
                    </a>

                </div>
            </div>
        </div>

    </div>

    {{-- Thống kê nhanh --}}
    <div class="card shadow border-0">

        <div class="card-header bg-dark text-white text-center">
            Thống kê số lượng của các đối tác
        </div>

        <div class="card-body">

            <div class="row text-center">

                <div class="col-md-4">
                    <h3 class="text-primary">
                        {{ $producers->count() }}
                    </h3>
                    <p>Nhà sản xuất</p>
                </div>

                <div class="col-md-4">
                    <h3 class="text-success">
                        {{ $shippers->count() }}
                    </h3>
                    <p>Nhà vận chuyển</p>
                </div>

                <div class="col-md-4">
                    <h3 class="text-warning">
                        {{ $donvanchuyen->count() }}
                    </h3>
                    <p>Đơn vị vận chuyển</p>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection