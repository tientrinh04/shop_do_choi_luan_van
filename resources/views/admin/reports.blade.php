@extends('admin.layout')
@section('title', 'Quản lý báo cáo')

@push('styles')
<style>
    /* Custom Styling cho Dashboard Admin */
    .report-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease-in-out;
    }
    .report-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
    }
    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    /* Thanh cuộn nhỏ mỏng cho Bảng top bán chạy */
    .custom-scroll::-webkit-scrollbar {
        width: 5px;
    }
    .custom-scroll::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .custom-scroll::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 10px;
    }
    .custom-scroll::-webkit-scrollbar-thumb:hover {
        background: #999;
    }
    /* Badge xếp hạng top 1, 2, 3 */
    .rank-badge {
        width: 24px;
        height: 24px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 0.75rem;
        font-weight: bold;
    }
    .rank-1 { background-color: #ffe066; color: #856404; }
    .rank-2 { background-color: #e2e3e5; color: #383d41; }
    .rank-3 { background-color: #f8d7da; color: #721c24; }
    .rank-other { background-color: #f1f3f5; color: #495057; }
</style>
@endpush

@section('content')
<div class="container-fluid " style="background-color: #f8f9fa;">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0 fw-bold text-dark">📊 Báo cáo thống kê doanh thu</h3>
        </div>
    </div>

    {{-- Form lọc dữ liệu --}}
    <div class="card report-card mb-3">
        <div class="card-body p-2 px-3">
            <form action="{{ route('admin.reports') }}" method="GET">
                <div class="row g-2 align-items-end">
                    <div class="col-md-2 col-6">
                        <label class="form-label form-label-sm mb-1 text-secondary fw-semibold">Loại thống kê</label>
                        <select name="type" class="form-select form-select-sm bg-light border-0">
                            <option value="day" {{ $type=='day'?'selected':'' }}>Theo ngày</option>
                            <option value="month" {{ $type=='month'?'selected':'' }}>Theo tháng</option>
                            <option value="quarter" {{ $type=='quarter'?'selected':'' }}>Theo quý</option>
                            <option value="year" {{ $type=='year'?'selected':'' }}>Theo năm</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <label class="form-label form-label-sm mb-1 text-secondary fw-semibold">Từ ngày</label>
                        <input type="date" class="form-control form-control-sm bg-light border-0" name="from" value="{{ request('from') }}">
                    </div>
                    <div class="col-md-2 col-6">
                        <label class="form-label form-label-sm mb-1 text-secondary fw-semibold">Đến ngày</label>
                        <input type="date" class="form-control form-control-sm bg-light border-0" name="to" value="{{ request('to') }}">
                    </div>
                    <div class="col-md-2 col-6">
                        <label class="form-label form-label-sm mb-1 text-secondary fw-semibold">Tháng</label>
                        <select class="form-select form-select-sm bg-light border-0" name="month">
                            <option value="">Tháng</option>
                            @for($i=1;$i<=12;$i++)
                                <option value="{{ $i }}" {{ request('month')==$i?'selected':'' }}>Tháng {{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <label class="form-label form-label-sm mb-1 text-secondary fw-semibold">Quý</label>
                        <select class="form-select form-select-sm bg-light border-0" name="quarter">
                            <option value="">Quý</option>
                            <option value="1" {{ request('quarter')==1?'selected':'' }}>Qúy I</option>
                            <option value="2" {{ request('quarter')==2?'selected':'' }}>Qúy II</option>
                            <option value="3" {{ request('quarter')==3?'selected':'' }}>Qúy III</option>
                            <option value="4" {{ request('quarter')==4?'selected':'' }}>Qúy IV</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <label class="form-label form-label-sm mb-1 text-secondary fw-semibold">Năm</label>
                        <select class="form-select form-select-sm bg-light border-0" name="year">
                            <option value="" {{ request('year') == '' ? 'selected' : '' }}>Năm</option>
                            @for($i = date('Y'); $i >= 2024; $i--)
                                <option value="{{ $i }}" {{ request('year') == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    
                    <div class="col-12">
                        <div class="d-flex justify-content-center gap-3 mt-2">
                            <button type="submit" class="btn btn-primary btn-sm fw-semibold shadow-sm px-4">
                                <i class="bi bi-funnel"></i> Lọc dữ liệu
                            </button>

                            <a href="{{ route('admin.reports_pdf', [
                                'type' => $type,
                                'year' => $year,
                                'month' => request('month'),
                                'quarter' => request('quarter'),
                                'from' => request('from'),
                                'to' => request('to'),
                            ]) }}" class="btn btn-danger btn-sm fw-semibold shadow-sm px-4">
                                <i class="bi bi-file-earmark-pdf"></i> Xuất PDF
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- 4 Card Thống Kê Tổng Quan --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6">
            <div class="card report-card h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold">Tổng doanh thu</span>
                        <h5 class="fw-bold text-primary mb-0 mt-1">{{ number_format($totalRevenue) }} đ</h5>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        💰
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card report-card h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold">Doanh thu hôm nay</span>
                        <h5 class="fw-bold text-success mb-0 mt-1">{{ number_format($todayRevenue) }} đ</h5>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        📈
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card report-card h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold">Tổng đơn hàng</span>
                        <h5 class="fw-bold text-danger mb-0 mt-1">{{ number_format($orderCount) }}</h5>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        📦
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card report-card h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold">Khách hàng đăng ký</span>
                        <h5 class="fw-bold text-warning mb-0 mt-1">{{ number_format($customerCount) }}</h5>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        👥
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Layout Chính: Biểu đồ BÊN TRÁI (8 col) - Top sản phẩm BÊN PHẢI (4 col) --}}
    <div class="row g-3">
        {{-- BÊN TRÁI: Biểu đồ --}}
        <div class="col-lg-7">
            <div class="card report-card h-100">
                <div class="card-header bg-transparent border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0">
                        📊 
                        @if($type == 'day') Doanh thu theo ngày
                        @elseif($type == 'month') Doanh thu tháng {{ request('month') ?? '' }}/{{ request('year') ?? $year }}
                        @elseif($type == 'quarter') Doanh thu quý {{ request('quarter') ?? '' }}/{{ request('year') ?? $year }}
                        @elseif($type == 'year') Doanh thu năm {{ request('year') ?? $year }}
                        @else Doanh thu tổng hợp
                        @endif
                    </h6>
                </div>
                <div class="card-body p-3">
                    <div id="chart-data" data-labels='@json($labels)' data-values='@json($data)' style="display:none;"></div>
                    <div style="height: 230px; position: relative;">
                        <canvas id="chartRevenue"></canvas>
                    </div>
                </div>
            </div>
        </div>

       {{-- BÊN PHẢI: Top sản phẩm bán chạy --}}
        <div class="col-lg-5">
            <div class="card report-card h-100">
                <div class="card-header bg-transparent border-bottom pt-3 pb-2 text-center">
                    <h6 class="fw-bold text-dark  mb-0">🏆 Top 10 sản phẩm bán chạy</h6>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive custom-scroll" style="max-height: 230px; overflow-y: auto;">
                        {{-- Đã thêm style đè trực tiếp viền cho từng ô th/td --}}
                        <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.85rem; border: 1px solid #ced4da;">
                            <thead class="table-light sticky-top text-secondary text-center">
                                <tr>
                                    <th width="12%" class="py-2" style="border: 1px solid #ced4da;">Top</th>
                                    <th class="text-start py-2" style="border: 1px solid #ced4da;">Sản phẩm</th>
                                    <th width="20%" class="py-2" style="border: 1px solid #ced4da;">Bán</th>
                                    <th width="30%" class="py-2" style="border: 1px solid #ced4da;">Doanh thu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bestSellingProducts as $key => $item)
                                    <tr>
                                        <td class="text-center py-2" style="border: 1px solid #ced4da;">
                                            <span class="rank-badge {{ $key == 0 ? 'rank-1' : ($key == 1 ? 'rank-2' : ($key == 2 ? 'rank-3' : 'rank-other')) }}">
                                                {{ $key + 1 }}
                                            </span>
                                        </td>
                                        <td class="py-2" style="border: 1px solid #ced4da;">
                                            <div class="fw-semibold text-dark text-truncate" style="max-width: 130px;" title="{{ $item->SP_TEN }}">
                                                {{ $item->SP_TEN }}
                                            </div>
                                        </td>
                                        <td class="text-center py-2" style="border: 1px solid #ced4da;">
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1">
                                                {{ number_format($item->total_sold) }}
                                            </span>
                                        </td>
                                        <td class="text-end fw-bold text-success py-2" style="border: 1px solid #ced4da;">
                                            {{ number_format($item->revenue) }}đ
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted" style="border: 1px solid #ced4da;">Không có dữ liệu</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const dataContainer = document.getElementById("chart-data");
        if (!dataContainer) return;

        const labels = JSON.parse(dataContainer.dataset.labels);
        const revenue = JSON.parse(dataContainer.dataset.values);
        const ctx = document.getElementById("chartRevenue");

        if (!ctx) return;

        // Tạo hiệu ứng màu Gradient đẹp cho Biểu đồ Column Chart
        const chartCtx = ctx.getContext('2d');
        const gradient = chartCtx.createLinearGradient(0, 0, 0, 220);
        gradient.addColorStop(0, '#0d6efd');
        gradient.addColorStop(1, 'rgba(13, 110, 253, 0.2)');

        new Chart(ctx, {
            type: "bar",
            data: {
                labels: labels,
                datasets: [{
                    label: "Doanh thu (đ)",
                    data: revenue,
                    backgroundColor: gradient,
                    borderColor: '#0d6efd',
                    borderWidth: 1,
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#212529',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return ' Doanh thu: ' + context.parsed.y.toLocaleString('vi-VN') + ' đ';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.03)' },
                        ticks: {
                            font: { size: 10, family: 'sans-serif' },
                            color: '#6c757d'
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            font: { size: 10, family: 'sans-serif' },
                            color: '#6c757d'
                        }
                    }
                }
            }
        });
    });
</script>
@endpush