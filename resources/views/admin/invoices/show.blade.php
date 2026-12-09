@extends('admin.layout')
@section('title', 'Chi tiết hóa đơn #' . $invoice->HD_MA)

@section('content')
@php
    $statusBadge = match($invoice->HD_TRANGTHAI) {
        'Chờ xử lý'     => 'bg-warning text-dark',
        'Đã xác nhận'   => 'bg-info text-dark',
        'Đang chuẩn bị' => 'bg-primary',
        'Đang giao'     => 'bg-primary',
        'Hoàn thành'    => 'bg-success',
        'Đã hủy'        => 'bg-danger',
        default         => 'bg-secondary',
    };

    $paymentStatus = $invoice->HD_TRANGTHAI_TT ?? null;
    $paymentBadge = match($paymentStatus) {
        'Đã thanh toán'       => 'bg-success',
        'Chưa thanh toán'     => 'bg-warning text-dark',
        'Đã hoàn tiền'        => 'bg-info text-dark',
        'Thanh toán thất bại' => 'bg-danger',
        default               => 'bg-secondary',
    };

    $subtotal = collect($details)->sum(function ($item) {
        return (float) ($item->CTHD_SOLUONG ?? 0) * (float) ($item->CTHD_GIA ?? 0);
    });

    $shippingFee = (float) ($invoice->PHI_VAN_CHUYEN ?? $invoice->NVC_CHIPHI ?? 0);
    $totalAmount = (float) ($invoice->HD_TONGTIEN ?? ($subtotal + $shippingFee));
    $discountAmount = max(0, ($subtotal + $shippingFee) - $totalAmount);
@endphp

<style>
    .invoice-compact { font-size: 0.875rem; }
    .invoice-compact .card-header { padding: 0.5rem 0.85rem; font-size: 0.875rem; }
    .invoice-compact .card-body { padding: 0.65rem 0.85rem; }
    .invoice-compact .card-footer { padding: 0.6rem 0.85rem; }
    .invoice-compact .table th,
    .invoice-compact .table td { padding: 0.38rem 0.55rem; }
    .invoice-compact .info-row { margin-bottom: 0.3rem; }
    .invoice-compact .info-row:last-child { margin-bottom: 0; }
    .invoice-compact .status-pill-lg {
        padding: 0.36rem 0.68rem;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 0.35rem;
    }
    .invoice-compact .btn-back-balanced {
        padding: 0.36rem 0.85rem;
        font-size: 0.875rem;
        line-height: 1.3;
        border-radius: 0.35rem;
        white-space: nowrap;
    }
</style>

<div class="container-fluid py-2 invoice-compact">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 pb-2 border-bottom">
        <div>
            <h4 class="mb-0 fw-bold text-dark">Chi tiết hóa đơn #{{ $invoice->HD_MA }}</h4>
            <div class="text-muted small mt-1">
                Ngày lập: <strong>{{ \Carbon\Carbon::parse($invoice->HD_NGAYLAP)->format('d/m/Y') }}</strong>
                @if(!empty($invoice->DVC_MA))
                    <span class="mx-2">|</span>
                    Mã VC: <strong>{{ $invoice->DVC_MA }}</strong>
                @endif
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge {{ $statusBadge }} status-pill-lg">{{ $invoice->HD_TRANGTHAI }}</span>
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary btn-back-balanced">
                Quay lại danh sách
            </a>
        </div>
    </div>

    <div class="row g-2 mb-2">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Thông tin khách hàng & đơn hàng</div>
                <div class="card-body">
                    <div class="row info-row">
                        <div class="col-4 text-muted">Khách hàng:</div>
                        <div class="col-8 fw-semibold">{{ $invoice->KH_TEN ?? 'Không rõ' }}</div>
                    </div>
                    @if(!empty($invoice->KH_SDT))
                    <div class="row info-row">
                        <div class="col-4 text-muted">Điện thoại:</div>
                        <div class="col-8">{{ $invoice->KH_SDT }}</div>
                    </div>
                    @endif
                    @if(!empty($invoice->DVC_DIACHI) || !empty($invoice->KH_DIACHI))
                    <div class="row info-row">
                        <div class="col-4 text-muted">Địa chỉ giao:</div>
                        <div class="col-8 text-truncate" title="{{ $invoice->DVC_DIACHI ?? $invoice->KH_DIACHI }}">
                            {{ $invoice->DVC_DIACHI ?? $invoice->KH_DIACHI }}
                        </div>
                    </div>
                    @endif
                    <div class="row info-row">
                        <div class="col-4 text-muted">Ngày lập:</div>
                        <div class="col-8">{{ \Carbon\Carbon::parse($invoice->HD_NGAYLAP)->format('d/m/Y') }}</div>
                    </div>
                    <div class="row info-row">
                        <div class="col-4 text-muted">Trạng thái đơn:</div>
                        <div class="col-8"><span class="badge {{ $statusBadge }}">{{ $invoice->HD_TRANGTHAI }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Thanh toán & vận chuyển</div>
                <div class="card-body">
                    <div class="row info-row">
                        <div class="col-4 text-muted">Thanh toán:</div>
                        <div class="col-8 fw-semibold">{{ $invoice->PTTT_TEN ?? 'Không rõ' }}</div>
                    </div>
                    @if(!empty($paymentStatus))
                    <div class="row info-row">
                        <div class="col-4 text-muted">TT thanh toán:</div>
                        <div class="col-8"><span class="badge {{ $paymentBadge }}">{{ $paymentStatus }}</span></div>
                    </div>
                    @endif
                    <div class="row info-row">
                        <div class="col-4 text-muted">Đơn vận chuyển:</div>
                        <div class="col-8 text-truncate" title="{{ $invoice->DVC_TEN ?? '' }}">{{ $invoice->DVC_TEN ?? 'Chưa cập nhật' }}</div>
                    </div>
                    @if(!empty($invoice->NVC_TEN))
                    <div class="row info-row">
                        <div class="col-4 text-muted">Nhà vận chuyển:</div>
                        <div class="col-8">{{ $invoice->NVC_TEN }}</div>
                    </div>
                    @endif
                    @if(!empty($invoice->DVC_TGHOANTHANH))
                    <div class="row info-row">
                        <div class="col-4 text-muted">Ngày hoàn thành:</div>
                        <div class="col-8">{{ \Carbon\Carbon::parse($invoice->DVC_TGHOANTHANH)->format('d/m/Y') }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">
            Danh sách sản phẩm ({{ count($details) }})
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0 align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th style="width: 6%;">STT</th>
                            <th class="text-start">Sản phẩm</th>
                            <th style="width: 12%;">SL</th>
                            <th style="width: 18%;">Đơn giá</th>
                            <th style="width: 20%;">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($details as $index => $item)
                        @php
                            $lineTotal = (float) ($item->CTHD_SOLUONG ?? 0) * (float) ($item->CTHD_GIA ?? 0);
                        @endphp
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>
                                <span class="fw-semibold">{{ $item->SP_TEN }}</span>
                                @if(!empty($item->SP_MA))
                                    <span class="text-muted small">({{ $item->SP_MA }})</span>
                                @endif
                            </td>
                            <td class="text-center">{{ number_format($item->CTHD_SOLUONG) }}</td>
                            <td class="text-end">{{ number_format($item->CTHD_GIA, 0, ',', '.') }} đ</td>
                            <td class="text-end fw-semibold">{{ number_format($lineTotal, 0, ',', '.') }} đ</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Không có sản phẩm nào trong hóa đơn</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-light">
            <div class="row justify-content-end">
                <div class="col-md-5 col-lg-4">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Tiền hàng:</span>
                        <span>{{ number_format($subtotal, 0, ',', '.') }} đ</span>
                    </div>
                    @if($shippingFee > 0)
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Phí vận chuyển:</span>
                        <span>{{ number_format($shippingFee, 0, ',', '.') }} đ</span>
                    </div>
                    @endif
                    @if($discountAmount > 0)
                    <div class="d-flex justify-content-between small mb-1 text-success">
                        <span>Ưu đãi / Khuyến mãi:</span>
                        <span>-{{ number_format($discountAmount, 0, ',', '.') }} đ</span>
                    </div>
                    @endif
                    <hr class="my-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Tổng thanh toán:</span>
                        <span class="fw-bold fs-6 text-danger">{{ number_format($totalAmount, 0, ',', '.') }} đ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection