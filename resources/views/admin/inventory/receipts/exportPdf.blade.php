
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<style>
@page {
    size: A4 landscape;
    margin: 12mm 15mm;
}

* { box-sizing: border-box; }

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 12px;
    color: #1f2937;
    line-height: 1.5;
    margin: 0;
}

.header-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 5px;
}

.header-table td {
    border: none;
    padding: 0;
    vertical-align: top;
}

.company-name {
    font-size: 12px;
    font-weight: bold;
    text-transform: uppercase;
    margin-left: 30px;
}

.company-sub {
    font-size: 10px;
    color: #4b5563;
    margin-top: 3px;
}

.state-block {
    text-align: right;
    font-size: 11px;
    line-height: 1.5;
}

.national-sub {
    text-align: right;
    padding-right: 40px;
    margin: 0;
}

.date-line {
    text-align: right;
    padding-right: 12px;
    font-size: 11px;
    font-style: italic;
    color: #374151;
    margin: 4px 0 14px 0;
}

.document-title {
    text-align: center;
    margin: 18px 0 15px;
}

.document-title h2 {
    font-size: 19px;
    margin: 0 0 5px;
    text-transform: uppercase;
}

.document-title p {
    margin: 0;
    font-size: 12px;
}

.info-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 12px;
}

.info-table td {
    border: none;
    padding: 4px 3px;
    font-size: 12px;
}

.section-heading {
    font-weight: bold;
    text-transform: uppercase;
    margin: 12px 0 8px;
    font-size: 12px;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
}

.data-table th {
    background-color: #e6f0e6;
    border: 1px solid #374151;
    padding: 8px 5px;
    text-align: center;
    font-size: 10.5px;
}

.data-table td {
    border: 1px solid #4b5563;
    padding: 7px 5px;
    font-size: 11px;
    vertical-align: middle;
}

.data-table tfoot td {
    background-color: #f1f5f9;
    font-weight: bold;
}

.text-center { text-align: center; }
.text-right { text-align: right; }
.text-left { text-align: left; }

.total-box {
    text-align: right;
    margin-top: 10px;
    font-size: 12px;
    line-height: 1.8;
}

.sign-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

.sign-table td {
    border: none;
    width: 50%;
    text-align: center;
    vertical-align: top;
    font-size: 12px;
}

.sign-role {
    font-weight: bold;
    text-transform: uppercase;
}

.sign-hint {
    font-size: 10px;
    font-style: italic;
}

.sign-space {
    height: 55px;
}
</style>
</head>
<body>

@php
    $details = $receipt->chiTiet ?? collect();
    $totalQty = $details->sum('CTPN_SL');
    $totalAmount = $details->sum(function ($item) {
        return $item->CTPN_SL * $item->CTPN_DG;
    });
@endphp

<!-- HEADER -->
<table class="header-table">
    <tr>
        <td style="width: 50%;">
            <div class="company-name">CÔNG TY TNHH BÁN ĐỒ CHƠI TRẺ EM TCT</div>
            <div class="company-sub">
                Địa chỉ: Đường 3/2, phường Xuân Khánh,
                quận Ninh Kiều, TP. Cần Thơ
            </div>
        </td>
        <td style="width: 50%;" class="state-block">
            <div><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></div>
            <div class="national-sub"><b>Độc lập - Tự do - Hạnh phúc</b></div>
            <div class="date-line">
                Ninh Kiều, ngày {{ now()->format('d') }}
                tháng {{ now()->format('m') }}
                năm {{ now()->format('Y') }}
            </div>
        </td>
    </tr>
</table>

<!-- TIÊU ĐỀ -->
<div class="document-title">
    <h2>PHIẾU NHẬP KHO</h2>
    <p>Mã phiếu nhập: <b>{{ $receipt->PN_STT }}</b></p>
</div>

<!-- THÔNG TIN PHIẾU NHẬP -->
<table class="info-table">
    <tr>
        <td style="width: 75%;">
            <b>Ngày nhập:</b>
            {{ \Carbon\Carbon::parse($receipt->PN_NGAYNHAP)->format('d/m/Y') }}
        </td>
        <td style="width: 25%;">
            <b>Nhân viên lập phiếu:</b>
            {{ $receipt->nhanVien->NV_TEN ?? 'Không rõ' }}
        </td>
    </tr>
    <tr>
        <td>
            <b>Nhà phân phối:</b>
            {{ $receipt->nhaPhanPhoi->NPP_TEN ?? $receipt->NPP_MASO }}
        </td>
        <td>
            <b>Mã nhân viên:</b>
            {{ $receipt->NV_MA ?? '-' }}
        </td>
    </tr>
</table>

<!-- CHI TIẾT PHIẾU NHẬP -->
<div class="section-heading">CHI TIẾT SẢN PHẨM NHẬP KHO</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 7%;">STT</th>
            <th style="width: 15%;">MÃ SP</th>
            <th style="width: 32%;">TÊN SẢN PHẨM</th>
            <th style="width: 12%;">SỐ LƯỢNG</th>
            <th style="width: 17%;">ĐƠN GIÁ (VND)</th>
            <th style="width: 17%;">THÀNH TIỀN (VND)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($details as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $item->SP_MA }}</td>
                <td class="text-left">
                    {{ $item->sanPham->SP_TEN ?? 'Không rõ' }}
                </td>
                <td class="text-right">
                    {{ number_format($item->CTPN_SL) }}
                </td>
                <td class="text-right">
                    {{ number_format($item->CTPN_DG) }}
                </td>
                <td class="text-right">
                    {{ number_format($item->CTPN_SL * $item->CTPN_DG) }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">
                    Phiếu nhập chưa có sản phẩm.
                </td>
            </tr>
        @endforelse
    </tbody>

    @if($details->count() > 0)
    <tfoot>
        <tr>
            <td colspan="3" class="text-right">TỔNG CỘNG</td>
            <td class="text-right">{{ number_format($totalQty) }}</td>
            <td></td>
            <td class="text-right">{{ number_format($totalAmount) }}</td>
        </tr>
    </tfoot>
    @endif
</table>

<div class="total-box">
    <div>
        Tổng số lượng sản phẩm:
        <b>{{ number_format($totalQty) }}</b>
    </div>
    <div>
        Tổng giá trị phiếu nhập:
        <b>{{ number_format($totalAmount) }} VND</b>
    </div>
</div>

<!-- CHỮ KÝ -->
<table class="sign-table">
    <tr>
        <td>
            <div class="sign-role">Người lập phiếu</div>
            <div class="sign-hint">(Ký và ghi rõ họ tên)</div>
            <div class="sign-space"></div>
            <b>{{ $receipt->nhanVien->NV_TEN ?? '' }}</b>
        </td>
        <td>
            <div class="sign-role">Người giao hàng</div>
            <div class="sign-hint">(Ký và ghi rõ họ tên)</div>
            <div class="sign-space"></div>
        </td>
    </tr>
</table>

</body>
</html>
