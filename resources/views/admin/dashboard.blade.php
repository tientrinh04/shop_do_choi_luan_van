@extends('admin.layout')

@section('title', 'Trang chủ Admin')

@section('content')

@php
use Illuminate\Support\Js;
@endphp

<style>
.stat-card { border-radius: 14px; padding: 25px; color: white; box-shadow: 0 6px 16px rgba(0,0,0,0.15); transition: .3s; }
.stat-card:hover { transform: translateY(-6px); }
.bg1 { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
.bg2 { background: linear-gradient(135deg, #06b6d4, #22d3ee); }
.bg3 { background: linear-gradient(135deg, #16a34a, #22c55e); }
.bg4 { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
.bg5 { background: linear-gradient(135deg, #d946ef, #e879f9); }
.bg6 { background: linear-gradient(135deg, #ef4444, #f87171); }
.icon-xl { font-size: 50px; opacity: .85; }
.section-box { background: #fff; padding: 25px; border-radius: 14px; box-shadow: 0 5px 15px rgba(0,0,0,.08); }
table tr td { vertical-align: middle; }
</style>

<div class="container-fluid">

    <h2 class="fw-bold mb-4"><i class="bi bi-speedometer2"></i> Tổng quan hệ thống của Shop đồ chơi</h2>

    <!-- Thống kê tổng quan -->
    <div class="row g-4">
        <div class="col-md-4 col-xl-2">
            <div class="stat-card bg1"><i class="bi bi-bag-check icon-xl"></i><h5 class="mt-3">Tổng đơn hàng</h5><h2 class="fw-bold fs-5">{{ $totalOrders }}</h2></div>
        </div>
        <div class="col-md-4 col-xl-2">
            <div class="stat-card bg2"><i class="bi bi-cash-coin icon-xl"></i><h5 class="mt-3">Doanh thu</h5><h2 class="fw-bold fs-5">{{ number_format($totalRevenue) }}đ</h2></div>
        </div>
        <div class="col-md-4 col-xl-2">
            <div class="stat-card bg3"><i class="bi bi-graph-up-arrow icon-xl"></i><h5 class="mt-3">Hôm nay</h5><h2 class="fw-bold fs-5">{{ number_format($todayRevenue) }}đ</h2></div>
        </div>
        <div class="col-md-4 col-xl-2">
            <div class="stat-card bg4"><i class="bi bi-people-fill icon-xl"></i><h5 class="mt-3">Nhân viên</h5><h2 class="fw-bold fs-5">{{ $staffCount }}</h2></div>
        </div>
        <div class="col-md-4 col-xl-2">
            <div class="stat-card bg5"><i class="bi bi-box-seam icon-xl"></i><h5 class="mt-3">Sản phẩm</h5><h2 class="fw-bold fs-5">{{ $productCount }}</h2></div>
        </div>
        <div class="col-md-4 col-xl-2">
            <div class="stat-card bg6"><i class="bi bi-cart-check icon-xl"></i><h5 class="mt-3">Đơn mới</h5><h2 class="fw-bold fs-5">{{ $newOrders }}</h2></div>
        </div>
    </div>

    <!-- Biểu đồ -->
    <div class="row mt-4">
        <div class="col-xl-8 mb-4">
            <div class="section-box">
               <h5 class="fw-bold">📈 Doanh thu theo tháng</h5>
                <canvas
                    id="revenueChart"
                    height="100"
                    data-labels='@json($revenueLabels)'
                    data-values='@json($revenueData)'>
                </canvas>
            </div>
        </div>
        <div class="col-xl-4 mb-4">
            <div class="section-box">
                <h5 class="fw-bold">🧸 Tỉ lệ sản phẩm theo loại</h5>
                <canvas
                    id="typeChart"
                    height="230"
                    data-labels='@json($productTypeLabels)'
                    data-values='@json($productTypeData)'>
                </canvas>
            </div>
        </div>
    </div>

    <!-- Bảng dữ liệu -->
    <div class="row mt-2">
        <div class="col-xl-6 mb-4">
            <div class="section-box">
                <h5 class="fw-bold">🛍️ Đơn hàng mới nhất</h5>
                <table class="table table-hover">
                    <thead>
                        <tr><th>Mã</th><th>Khách hàng</th><th>Tổng tiền</th><th>Ngày</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($latestOrders as $order)
                        <tr>
                            <td><b>{{ $order->HD_MA }}</b></td>
                            <td>{{ $order->KH_TEN }}</td>
                            <td class="text-danger">{{ number_format($order->HD_TONGTIEN) }} đ</td>
                            <td>{{ $order->HD_NGAYLAP }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-xl-6 mb-4">
            <div class="section-box">
                <h5 class="fw-bold">🔥 Sản phẩm bán chạy</h5>
                <table class="table table-hover">
                    <thead>
                        <tr><th>Sản phẩm</th><th>Số lượng</th><th>Doanh thu</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($topProducts as $p)
                        <tr>
                            <td>{{ $p->SP_TEN }}</td>
                            <td>{{ $p->so_luong }}</td>
                            <td class="text-success">{{ number_format($p->doanhthu) }} đ</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // ======================
    // BIỂU ĐỒ DOANH THU
    // ======================
    const revenueCanvas = document.getElementById("revenueChart");

    if (revenueCanvas) {

        const revenueLabels = JSON.parse(revenueCanvas.dataset.labels);
        const revenueData = JSON.parse(revenueCanvas.dataset.values);

        new Chart(revenueCanvas, {
            type: "line",
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: "Doanh thu",
                    data: revenueData,
                    borderColor: "#2563eb",
                    backgroundColor: "rgba(37,99,235,0.2)",
                    fill: true,
                    borderWidth: 3,
                    tension: 0.4,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString("vi-VN") + " đ";
                            }
                        }
                    }
                }
            }
        });
    }

    // ======================
    // BIỂU ĐỒ LOẠI SẢN PHẨM
    // ======================
    const typeCanvas = document.getElementById("typeChart");

    if (typeCanvas) {

        const productLabels = JSON.parse(typeCanvas.dataset.labels);
        const productData = JSON.parse(typeCanvas.dataset.values);

        new Chart(typeCanvas, {
            type: "pie",
            data: {
                labels: productLabels,
                datasets: [{
                    data: productData,
                    backgroundColor: [
                        "#3b82f6",
                        "#06b6d4",
                        "#16a34a",
                        "#f59e0b",
                        "#d946ef",
                        "#ef4444",
                        "#8b5cf6",
                        "#14b8a6",
                        "#84cc16",
                        "#f97316"
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: "bottom"
                    }
                }
            }
        });
    }

});
</script>

@endsection
