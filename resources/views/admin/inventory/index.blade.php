@extends('admin.layout')

@section('title', 'Trang quản lý kho')
@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4">
        <i class="bi bi-bar-chart-fill me-2"></i> Tổng quan hệ thống kho
    </h2>

    <!-- Thẻ thống kê tổng quan -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body">
                    <h5 class="card-title">Tổng sản phẩm</h5>
                    <p class="card-text display-6">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body">
                    <h5 class="card-title">Tổng tồn kho</h5>
                    <p class="card-text display-6">{{ $totalStock }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning h-100">
                <div class="card-body">
                    <h5 class="card-title">Số phiếu nhập</h5>
                    <p class="card-text display-6">{{ $totalReceipts }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info h-100">
                <div class="card-body">
                    <h5 class="card-title">Số nhà phân phối</h5>
                    <p class="card-text display-6">{{ $totalSuppliers }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Liên kết nhanh -->
    <div class="card">
        <div class="card-header text-center">
            <h5>Liên kết nhanh</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="{{ route('admin.inventory.receipts.index') }}" class="btn btn-outline-primary w-100">
                        <i class="bi bi-journal-text me-2"></i> Quản lý Phiếu nhập
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.inventory.suppliers.index') }}" class="btn btn-outline-success w-100">
                        <i class="bi bi-truck me-2"></i> Quản lý Nhà phân phối
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.inventory.stock.index') }}" class="btn btn-outline-warning w-100">
                        <i class="bi bi-box-seam me-2"></i> Sản phẩm tồn kho
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
