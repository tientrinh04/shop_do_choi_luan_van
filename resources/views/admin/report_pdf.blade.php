<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<style>
@page {
    size: A4 landscape;
    margin: 12mm 15mm 12mm 15mm;
}

* {
    box-sizing: border-box;
}

body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 11.5px;
    color: #1f2937;
    line-height: 1.45;
    margin: 0;
}

.header-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 4px;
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
    color: #111827;
    margin-left: 35px;
}

.company-sub {
    font-size: 10.5px;
    color: #4b5563;
    margin-top: 2px;
}

.state-block {
    text-align: right;
    font-size: 11px;
    line-height: 1.4;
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

.report-title-wrap {
    text-align: center;
    margin-bottom: 14px;
}

.report-title {
    font-size: 16px;
    font-weight: bold;
    text-transform: uppercase;
    color: #111827;
    margin: 0 0 4px 0;
}

.report-period {
    font-size: 11.5px;
    color: #374151;
}

.section-heading {
    font-size: 11.5px;
    font-weight: bold;
    text-transform: uppercase;
    color: #111827;
    margin: 10px 0 8px 0;
}

.summary-lines {
    margin-bottom: 14px;
    font-size: 11.5px;
    line-height: 1.65;
}

table.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 10px;
}

table.data-table th {
    background-color: #e6f0e6;
    color: #111827;
    font-weight: bold;
    font-size: 11px;
    text-transform: uppercase;
    border: 1px solid #374151;
    padding: 7px 8px;
    text-align: center;
}

table.data-table td {
    border: 1px solid #4b5563;
    padding: 6px 8px;
    font-size: 11.5px;
    vertical-align: middle;
}

table.data-table tbody tr:nth-child(even) {
    background-color: #fafafa;
}

table.data-table tfoot td {
    background-color: #f1f5f9;
    font-weight: bold;
    border: 1px solid #374151;
    padding: 7px 8px;
}

.text-center { text-align: center; }
.text-right  { text-align: right; }
.text-left   { text-align: left; }

.note-text {
    font-size: 10.5px;
    color: #4b5563;
    margin-top: 6px;
}

.sign-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 28px;
}

.sign-table td {
    border: none;
    width: 50%;
    text-align: center;
    vertical-align: top;
    font-size: 11.5px;
}

.sign-role {
    font-weight: bold;
    text-transform: uppercase;
}

.sign-hint {
    font-size: 10.5px;
    font-style: italic;
    color: #6b7280;
    margin-top: 2px;
}

.sign-space {
    height: 56px;
}
</style>
</head>
<body>

@php
    $currentType = $type ?? 'month';
    $periodText = '';

    if ($currentType === 'day') {
        if (!empty($from) && !empty($to)) {
            $periodText = 'Từ ngày ' . \Carbon\Carbon::parse($from)->format('d/m/Y') . ' đến ngày ' . \Carbon\Carbon::parse($to)->format('d/m/Y');
        } elseif (!empty($from)) {
            $periodText = 'Từ ngày ' . \Carbon\Carbon::parse($from)->format('d/m/Y');
        } elseif (!empty($to)) {
            $periodText = 'Đến ngày ' . \Carbon\Carbon::parse($to)->format('d/m/Y');
        } else {
            $periodText = 'Tất cả các ngày';
        }
    } elseif ($currentType === 'month') {
        $y = $year ?: date('Y');
        $periodText = !empty($month) ? "Tháng {$month}/{$y}" : "Các tháng trong năm {$y}";
    } elseif ($currentType === 'quarter') {
        $y = $year ?: date('Y');
        $periodText = !empty($quarter) ? "Quý {$quarter}/{$y}" : "Các quý trong năm {$y}";
    } elseif ($currentType === 'year') {
        $periodText = !empty($year) ? "Năm {$year}" : 'Tất cả các năm';
    }

    $invoiceList = $invoices ?? collect();
    $avgOrderValue = ($orderCount ?? 0) > 0 ? ($totalRevenue ?? 0) / $orderCount : 0;
@endphp

<!-- HEADER -->
<table class="header-table">
    <tr>
        <td style="width: 48%;">
            <div class="company-name">CÔNG TY TNHH BÁN ĐỒ CHƠI TRẺ EM TCT</div>
            <div class="company-sub">
                Địa chỉ: Đường 3/2, phường Xuân Khánh, quận Ninh Kiều, TP. Cần Thơ
            </div>
        </td>

        <td style="width: 52%;" class="state-block">
            <div>
                <b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b>
            </div>
            <div class="national-sub">
                <b>Độc lập - Tự do - Hạnh phúc</b>
            </div>
        </td>
    </tr>
</table>

<div class="date-line">
    Ninh Kiều, ngày {{ now()->format('d') }}
    tháng {{ now()->format('m') }}
    năm {{ now()->format('Y') }}
</div>

<!-- TIÊU ĐỀ -->
<div class="report-title-wrap">
    <div class="report-title">BÁO CÁO TỔNG HỢP DOANH THU {{ strtoupper($title ?? 'THEO THÁNG') }}</div>
    <div class="report-period">Kỳ báo cáo: <b>{{ $periodText }}</b></div>
</div>

<!-- THỐNG KÊ TỔNG QUAN -->
<div class="section-heading">THỐNG KÊ TỔNG QUAN</div>
<div class="summary-lines">
    <div>Tổng số hóa đơn phát sinh: <b>{{ number_format($orderCount ?? 0) }} đơn</b></div>
    <div>Tổng doanh thu kỳ báo cáo: <b>{{ number_format($totalRevenue ?? 0) }} VND</b></div>
    <div>Doanh thu trung bình mỗi hóa đơn: <b>{{ number_format($avgOrderValue) }} VND</b></div>
    <div>Tổng số khách hàng đăng ký: <b>{{ number_format($customerCount ?? 0) }}</b></div>
</div>

<!-- BẢNG KÊ CHI TIẾT -->
<div class="section-heading">BẢNG KÊ CHI TIẾT</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 5%;">STT</th>
            <th style="width: 12%;">MÃ HÓA ĐƠN</th>
            <th style="width: 27%;">TÊN SẢN PHẨM</th>
            <th style="width: 14%;">TÊN KHÁCH HÀNG</th>
            <th style="width: 14%;">NGÀY HOÀN THÀNH</th>
            <th style="width: 14%;">TỔNG TIỀN (VND)</th>
            <th style="width: 14%;">TRẠNG THÁI ĐƠN</th>
        </tr>
    </thead>
    <tbody>
        @forelse($invoiceList as $index => $inv)
            @php
                $productNames = $inv->SP_TEN
                    ?? $inv->san_pham
                    ?? (isset($inv->details) ? $inv->details->pluck('SP_TEN')->filter()->implode('. ') : null)
                    ?? 'Không rõ';

                $completedDateRaw = $inv->DVC_TGHOANTHANH
                    ?? $inv->HD_NGAYHOANTHANH
                    ?? $inv->NGAY_HOAN_THANH
                    ?? $inv->HD_NGAYGIAO
                    ?? null;

                $completedDateText = !empty($completedDateRaw)
                    ? \Carbon\Carbon::parse($completedDateRaw)->format('d/m/Y')
                    : '-';
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center"><b>{{ $inv->HD_MA }}</b></td>
                <td class="text-left">{{ $productNames }}</td>
                <td class="text-left">{{ $inv->KH_TEN ?? 'Không rõ' }}</td>
                <td class="text-center">{{ $completedDateText }}</td>
                <td class="text-right">{{ number_format($inv->HD_TONGTIEN ?? 0) }}</td>
                <td class="text-center">{{ $inv->HD_TRANGTHAI ?? 'Không rõ' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">Không có hóa đơn nào trong khoảng thời gian đã chọn.</td>
            </tr>
        @endforelse
    </tbody>
    @if(count($invoiceList) > 0)
        <tfoot>
            <tr>
                <td colspan="5" class="text-right">TỔNG CỘNG ({{ number_format($orderCount ?? count($invoiceList)) }} HÓA ĐƠN)</td>
                <td class="text-right">{{ number_format($totalRevenue ?? 0) }}</td>
                <td></td>
            </tr>
        </tfoot>
    @endif
</table>

<div class="note-text">
- Ghi chú: Báo cáo tổng hợp theo mốc thời gian đã lọc trên hệ thống. Đơn vị tiền tệ: Việt Nam Đồng (VND).
</div>

<!-- CHỮ KÝ -->
<table class="sign-table">
    <tr>
        <td>
            <div class="sign-role">Người lập báo cáo</div>
            <div class="sign-hint">(Ký và ghi rõ họ tên)</div>
            <div class="sign-space"></div>
        </td>
        <td>
            <div class="sign-role">Kế toán trưởng</div>
            <div class="sign-hint">(Ký và ghi rõ họ tên)</div>
            <div class="sign-space"></div>
        </td>
    </tr>
</table>

</body>
</html>