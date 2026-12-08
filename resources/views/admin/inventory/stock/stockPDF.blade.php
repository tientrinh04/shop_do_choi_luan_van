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
    font-size: 11px;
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
    font-size: 11px;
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
    margin-bottom: 12px;
    font-size: 11px;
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
    font-size: 10.5px;
    text-transform: uppercase;
    border: 1px solid #374151;
    padding: 6px 7px;
    text-align: center;
}

table.data-table td {
    border: 1px solid #4b5563;
    padding: 5.5px 7px;
    font-size: 11px;
    vertical-align: middle;
}

table.data-table tbody tr:nth-child(even) {
    background-color: #fafafa;
}

table.data-table tfoot td {
    background-color: #f1f5f9;
    font-weight: bold;
    border: 1px solid #374151;
    padding: 7px;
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
    margin-top: 24px;
}

.sign-table td {
    border: none;
    width: 50%;
    text-align: center;
    vertical-align: top;
    font-size: 11px;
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
    height: 52px;
}
</style>
</head>
<body>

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

<div class="report-title-wrap">
    <div class="report-title">BÁO CÁO TỔNG HỢP SẢN PHẨM TỒN KHO</div>
    <div class="report-period">Phạm vi thống kê: <b>{{ $filterLabel }}</b> | Thời điểm lập: <b>{{ now()->format('d/m/Y H:i') }}</b></div>
</div>

<div class="section-heading">THỐNG KÊ TỔNG QUAN</div>
<div class="summary-lines">
    <div>Tổng số mặt hàng đồ chơi: <b>{{ number_format($totalSkus) }} sản phẩm</b></div>
    <div>Tổng số lượng tồn kho hiện tại: <b>{{ number_format($totalStockQty) }}</b></div>
    <div>Số mặt hàng sắp hết (&le; 20): <b>{{ number_format($lowStockCount) }}</b> | Hết hàng (= 0): <b>{{ number_format($outOfStockCount) }}</b></div>
    <div>Tổng giá trị tồn kho (theo đơn giá hiện hành): <b>{{ number_format($totalStockValue, 0, ',', '.') }} VND</b></div>
</div>

<div class="section-heading">BẢNG KÊ CHI TIẾT TỒN KHO</div>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 5%;">STT</th>
            <th style="width: 8%;">MÃ SP</th>
            <th style="width: 27%;">TÊN SẢN PHẨM</th>
            <th style="width: 15%;">LOẠI SP</th>
            <th style="width: 12%;">THƯƠNG HIỆU</th>
            <th style="width: 9%;">SL TỒN</th>
            <th style="width: 12%;">ĐƠN GIÁ (VND)</th>
            <th style="width: 14%;">GIÁ TRỊ TỒN (VND)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $index => $p)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center"><b>{{ $p->SP_MA }}</b></td>
                <td class="text-left">{{ $p->SP_TEN }}</td>
                <td class="text-left">{{ $p->LSP_TEN ?? '-' }}</td>
                <td class="text-left">{{ $p->NSX_TEN ?? '-' }}</td>
                <td class="text-right">{{ number_format($p->SP_SOLUONGTON ?? 0) }}</td>
                <td class="text-right">{{ number_format($p->DON_GIA ?? 0, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($p->GIA_TRI_TON ?? 0, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">Không có sản phẩm tồn kho phù hợp.</td>
            </tr>
        @endforelse
    </tbody>
    @if(count($products) > 0)
        <tfoot>
            <tr>
                <td colspan="5" class="text-right">TỔNG CỘNG ({{ number_format($totalSkus) }} SẢN PHẨM)</td>
                <td class="text-right">{{ number_format($totalStockQty) }}</td>
                <td class="text-right">-</td>
                <td class="text-right">{{ number_format($totalStockValue, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    @endif
</table>

<div class="note-text">
- Ghi chú: Số lượng tồn lấy từ cột SP_SOLUONGTON của bảng SANPHAM; đơn giá tham chiếu mức giá mới nhất trong bảng GIASANPHAM. Đơn vị tiền tệ: Việt Nam Đồng (VND).
</div>

<table class="sign-table">
    <tr>
        <td>
            <div class="sign-role">Người lập báo cáo</div>
            <div class="sign-hint">(Ký và ghi rõ họ tên)</div>
            <div class="sign-space"></div>
        </td>
        <td>
            <div class="sign-role">Thủ kho / Quản lý kho</div>
            <div class="sign-hint">(Ký và ghi rõ họ tên)</div>
            <div class="sign-space"></div>
        </td>
    </tr>
</table>

</body>
</html>