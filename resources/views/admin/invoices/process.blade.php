@extends('admin.layout')

@section('title', 'Xử lý đơn hàng')

@section('content')

<style>
    .order-process-compact {
        font-size: 0.85rem;
    }
    .order-process-compact .card-body {
        padding: 1rem 1.25rem !important;
    }
    .order-process-compact h3 {
        font-size: 1.25rem;
        margin-bottom: 0.75rem !important;
    }
    .order-process-compact h6 {
        font-size: 0.875rem;
        margin-bottom: 0.4rem !important;
    }
    .order-process-compact .info-box {
        padding: 0.6rem 0.75rem !important;
    }
    .order-process-compact .info-box p {
        margin-bottom: 0.22rem !important;
        line-height: 1.35;
    }
    .order-process-compact .table th,
    .order-process-compact .table td {
        padding: 0.32rem 0.5rem !important;
    }
    .order-process-compact .form-select,
    .order-process-compact .form-label {
        font-size: 0.85rem;
    }
    .order-process-compact .form-select {
        padding-top: 0.3rem;
        padding-bottom: 0.3rem;
    }
    .order-process-compact .form-text {
        font-size: 0.76rem;
        margin-top: 0.2rem;
    }
    .order-process-compact .btn {
        padding: 0.38rem 1.1rem;
        font-size: 0.85rem;
    }
</style>

<div class="container-fluid py-2 px-3 order-process-compact">
    <div class="row justify-content-center">
        <div class="col-xl-11 col-lg-12">

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body">

                    <h3 class="text-center fw-bold">
                        Xử lý đơn hàng {{ $invoice->HD_MA }}
                    </h3>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 px-3 mb-2">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Thông tin chung hóa đơn & khách hàng --}}
                    <div class="row g-2 mb-2">
                        <div class="col-md-7">
                            <div class="border rounded-2 bg-light h-100 info-box">
                                <h6 class="fw-bold text-primary">Thông tin hóa đơn</h6>
                                <p><strong>Mã hóa đơn:</strong> {{ $invoice->HD_MA }}</p>
                                @if(!empty($invoice->HD_NGAYLAP))
                                    <p><strong>Ngày lập:</strong> {{ $invoice->HD_NGAYLAP }}</p>
                                @endif
                                @if(!empty($invoice->PTTT_TEN))
                                    <p><strong>Thanh toán:</strong> {{ $invoice->PTTT_TEN }}</p>
                                @endif
                                @if(!empty($invoice->NVC_TEN))
                                    <p><strong>Nhà vận chuyển:</strong> {{ $invoice->NVC_TEN }}</p>
                                @endif
                                @if(!empty($invoice->DVC_TEN))
                                    <p><strong>Đơn vận chuyển:</strong> {{ $invoice->DVC_TEN }}</p>
                                @endif
                                <p>
                                    <strong>Trạng thái xử lý hiện tại:</strong>
                                    <span class="badge bg-info text-dark text-nowrap">{{ $invoice->HD_TRANGTHAI }}</span>
                                </p>
                                <p class="mb-0">
                                    <strong>Trạng thái thanh toán hiện tại:</strong>
                                    <span class="badge text-nowrap {{ ($invoice->HD_TRANGTHAI_TT ?? '') === 'Đã thanh toán' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $invoice->HD_TRANGTHAI_TT ?? 'Chưa thanh toán' }}
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="border rounded-2 bg-light h-100 info-box">
                                <h6 class="fw-bold text-primary">Thông tin khách hàng</h6>
                                <p><strong>Khách hàng:</strong> {{ $invoice->KH_TEN ?? 'Không rõ' }}</p>
                                <p><strong>Số điện thoại:</strong> {{ $invoice->KH_SDT ?? 'Không rõ' }}</p>
                                <p class="mb-0"><strong>Địa chỉ:</strong> {{ $invoice->KH_DIACHI ?? 'Không rõ' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Danh sách sản phẩm và số lượng --}}
                    <h6 class="fw-bold">Danh sách sản phẩm trong đơn</h6>
                    <div class="table-responsive mb-2">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;" class="text-center">#</th>
                                    <th>Sản phẩm</th>
                                    <th style="width: 100px;" class="text-center">Số lượng</th>
                                    <th style="width: 140px;" class="text-end">Đơn giá</th>
                                    <th style="width: 150px;" class="text-end">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $tongTienSanPham = 0; @endphp
                                @forelse($details as $index => $item)
                                    @php
                                        $soLuong = (int) ($item->CTHD_SOLUONG ?? 0);
                                        $donGia = (float) ($item->CTHD_GIA ?? 0);
                                        $thanhTien = $soLuong * $donGia;
                                        $tongTienSanPham += $thanhTien;
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $item->SP_TEN }}</td>
                                        <td class="text-center fw-semibold">{{ $soLuong }}</td>
                                        <td class="text-end">{{ number_format($donGia) }} ₫</td>
                                        <td class="text-end fw-semibold">{{ number_format($thanhTien) }} ₫</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-2">
                                            Hóa đơn chưa có sản phẩm nào.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($details->count() > 0)
                                @php
                                    $phiVanChuyen = $invoice->HD_PHIVANCHUYEN
                                        ?? $invoice->DVC_PHIVANCHUYEN
                                        ?? max(0, ($invoice->HD_TONGTIEN ?? $tongTienSanPham) - $tongTienSanPham);
                                    $tongTienHoaDon = $invoice->HD_TONGTIEN ?? ($tongTienSanPham + $phiVanChuyen);
                                @endphp
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="4" class="text-end fw-normal">Tổng tiền sản phẩm:</th>
                                        <th class="text-end fw-semibold">
                                            {{ number_format($tongTienSanPham) }} ₫
                                        </th>
                                    </tr>
                                    <tr>
                                        <th colspan="4" class="text-end fw-normal">Phí vận chuyển:</th>
                                        <th class="text-end fw-semibold">
                                            {{ $phiVanChuyen > 0 ? number_format($phiVanChuyen) . ' ₫' : 'Miễn phí' }}
                                        </th>
                                    </tr>
                                    <tr>
                                        <th colspan="4" class="text-end">Tổng tiền hóa đơn:</th>
                                        <th class="text-end text-danger">
                                            {{ number_format($tongTienHoaDon) }} ₫
                                        </th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>

                    {{-- Form cập nhật trạng thái --}}
                    <form action="{{ route('admin.invoices.updateProcess', $invoice->HD_MA) }}" method="POST">
                        @csrf

                        @php
                            $trangThaiMacDinh = old('HD_TRANGTHAI', $suggestedStatus ?? $invoice->HD_TRANGTHAI);
                            $dsTrangThai = $allowedStatuses ?? [
                                'Chờ xử lý',
                                'Đã xác nhận',
                                'Đang chuẩn bị',
                                'Đang giao',
                                'Hoàn thành',
                                'Đã hủy',
                            ];

                            $trangThaiTtMacDinh = old('HD_TRANGTHAI_TT', $invoice->HD_TRANGTHAI_TT ?? 'Chưa thanh toán');
                            $dsTrangThaiTt = $paymentStatuses ?? [
                                'Chưa thanh toán',
                                'Đã thanh toán',
                                'Thanh toán thất bại',
                                'Đã hoàn tiền',
                            ];
                        @endphp

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold mb-1">
                                    Trạng thái xử lý đơn hàng
                                </label>
                                <select name="HD_TRANGTHAI" class="form-select" required>
                                    @foreach($dsTrangThai as $tt)
                                        <option value="{{ $tt }}" {{ $trangThaiMacDinh == $tt ? 'selected' : '' }}>
                                            {{ $tt }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">
                                    Gợi ý bước tiếp theo từ <strong>{{ $invoice->HD_TRANGTHAI }}</strong>: <strong>{{ $trangThaiMacDinh }}</strong>.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold mb-1">
                                    Trạng thái thanh toán
                                </label>
                                <select name="HD_TRANGTHAI_TT" class="form-select" required>
                                    @foreach($dsTrangThaiTt as $ttTt)
                                        <option value="{{ $ttTt }}" {{ $trangThaiTtMacDinh == $ttTt ? 'selected' : '' }}>
                                            {{ $ttTt }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">
                                    Cập nhật độc lập với trạng thái đóng gói/giao hàng của đơn.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i>
                                Cập nhật
                            </button>

                            <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i>
                                Quay lại
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection