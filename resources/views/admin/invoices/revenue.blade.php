@extends('admin.layout')
@section('title', 'Doanh thu theo phương thức thanh toán')

@section('content')
@php
    $tongDoanhThu = (float) $stats->sum('total');
    $tongHoaDon = (int) $stats->sum('orders');
    $soPhuongThuc = $stats->count();
@endphp

<div class="container-fluid py-3">
    {{-- Header & nút quay lại --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
        <div>
            <h4 class="mb-0 fw-bold text-dark">Doanh thu theo phương thức thanh toán</h4>
            <div class="text-muted small mt-1">
                Tổng hợp doanh thu và số lượng hóa đơn theo từng hình thức thanh toán
            </div>
        </div>
        <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">
            Quay lại danh sách
        </a>
    </div>

    {{-- Thẻ thống kê tổng quan --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small text-uppercase fw-semibold">Tổng doanh thu</div>
                    <div class="fs-4 fw-bold text-danger mt-1">{{ number_format($tongDoanhThu, 0, ',', '.') }} đ</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small text-uppercase fw-semibold">Tổng số hóa đơn</div>
                    <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($tongHoaDon) }} hóa đơn</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small text-uppercase fw-semibold">Phương thức phát sinh</div>
                    <div class="fs-4 fw-bold text-dark mt-1">{{ $soPhuongThuc }} phương thức</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bảng thống kê doanh thu theo phương thức thanh toán --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold py-2">
            Chi tiết theo phương thức thanh toán
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;" class="text-center">STT</th>
                            <th>Phương thức thanh toán</th>
                            <th class="text-center" style="width: 160px;">Số lượng hóa đơn</th>
                            <th class="text-end" style="width: 210px;">Tổng doanh thu</th>
                            <th class="text-center" style="width: 150px;">Tỷ trọng</th>
                            <th class="text-center" style="width: 140px;">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats as $index => $stat)
                        @php
                            $tyTrong = $tongDoanhThu > 0 ? round(($stat->total / $tongDoanhThu) * 100, 1) : 0;
                            $widthCss = number_format((float) $tyTrong, 1, '.', '') . '%';
                        @endphp
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $stat->PTTT_TEN }}</div>
                                <small class="text-muted">Mã: {{ $stat->PTTT_MA }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border px-2 py-1">
                                    {{ number_format($stat->orders) }} đơn
                                </span>
                            </td>
                            <td class="text-end fw-semibold text-dark">
                                {{ number_format($stat->total, 0, ',', '.') }} đ
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px; max-width: 75px;">
                                        <div class="progress-bar bg-primary" @style(["width: {$widthCss}"])></div>
                                    </div>
                                    <span class="small text-muted">{{ $tyTrong }}%</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalPayment{{ $stat->PTTT_MA }}">
                                    Xem chi tiết
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Chưa có dữ liệu doanh thu.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($stats->count() > 0)
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="2" class="text-end">Tổng cộng:</th>
                            <th class="text-center">{{ number_format($tongHoaDon) }} đơn</th>
                            <th class="text-end text-danger fs-6">{{ number_format($tongDoanhThu, 0, ',', '.') }} đ</th>
                            <th class="text-center">100%</th>
                            <th></th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal chi tiết mã hóa đơn & tổng tiền theo phương thức thanh toán --}}
@foreach($stats as $stat)
    @php
        $dsHoaDon = $invoicesByPayment->get($stat->PTTT_MA, collect());
    @endphp
    <div class="modal fade" id="modalPayment{{ $stat->PTTT_MA }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light">
                    <div>
                        <h5 class="modal-title fw-bold mb-0">
                            Danh sách hóa đơn — {{ $stat->PTTT_TEN }}
                        </h5>
                        <small class="text-muted">Tổng cộng {{ number_format($stat->orders) }} hóa đơn</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;" class="text-center">STT</th>
                                    <th style="width: 140px;">Mã hóa đơn</th>
                                    <th class="text-center">Trạng thái</th>
                                    <th class="text-end" style="width: 180px;">Tổng tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dsHoaDon as $idx => $hd)
                                @php
                                    $badgeClass = match($hd->HD_TRANGTHAI) {
                                        'Chờ xử lý'     => 'bg-warning text-dark',
                                        'Đã xác nhận'   => 'bg-info text-dark',
                                        'Đang chuẩn bị' => 'bg-primary',
                                        'Đang giao'     => 'bg-primary',
                                        'Hoàn thành'    => 'bg-success',
                                        'Đã hủy'        => 'bg-danger',
                                        default         => 'bg-secondary',
                                    };
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $idx + 1 }}</td>
                                    <td class="fw-semibold">{{ $hd->HD_MA }}</td>
                                    <td class="text-center">
                                        <span class="badge {{ $badgeClass }}">{{ $hd->HD_TRANGTHAI }}</span>
                                    </td>
                                    <td class="text-end fw-semibold">{{ number_format($hd->HD_TONGTIEN, 0, ',', '.') }} đ</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Không có hóa đơn.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($dsHoaDon->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">Tổng cộng:</th>
                                    <th class="text-end text-danger">{{ number_format($stat->total, 0, ',', '.') }} đ</th>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection