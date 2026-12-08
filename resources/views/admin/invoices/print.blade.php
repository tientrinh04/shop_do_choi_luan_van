
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phiếu giao hàng - {{ $invoice->HD_MA }}</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10px;
            line-height: 1.5;
            color: #1f2937;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .header {
            margin-bottom: 14px;
            border-bottom: 2px dashed #374151;
        }

        .header td {
            border: none;
            padding: 0 0 12px;
            vertical-align: top;
        }

        .company-name {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .company-sub {
            font-size: 9px;
            color: #64748b;
            margin-top: 3px;
        }

        .doc-title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .order-code {
            font-size: 14px;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .muted {
            color: #64748b;
            font-size: 9px;
        }

        .info-table {
            margin-bottom: 14px;
        }

        .info-table td {
            width: 50%;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            padding: 10px;
            vertical-align: top;
        }

        .info-table td:first-child {
            border-right: 5px solid white;
        }

        .info-label {
            font-weight: bold;
            font-size: 10px;
            color: #475569;
            text-transform: uppercase;
            margin-bottom: 7px;
        }

        .info-row {
            margin-bottom: 4px;
            word-wrap: break-word;
        }

        .cod-box {
            margin-bottom: 15px;
            border: 1.5px solid #1f2937;
            background: #f8fafc;
        }

        .cod-box td {
            padding: 10px;
            vertical-align: middle;
            border: none;
        }

        .cod-label {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .cod-amount {
            font-size: 17px;
            font-weight: bold;
            color: #111827;
            margin-top: 3px;
        }

        .section-heading {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .items-table {
            margin-bottom: 15px;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #64748b;
            padding: 7px 5px;
            vertical-align: middle;
        }

        .items-table thead th {
            background-color: #e6f0e6;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
        }

        .items-table tbody td {
            font-size: 9px;
        }

        .items-table tfoot th {
            background-color: #f8fafc;
            padding: 7px 5px;
            font-size: 9px;
        }

        .total-row th {
            background-color: #e6f0e6 !important;
            font-size: 10px !important;
        }

        .sign-table {
            margin-top: 25px;
        }

        .sign-table td {
            width: 33.33%;
            border: none;
            text-align: center;
            vertical-align: top;
        }

        .sign-role {
            font-weight: bold;
        }

        .sign-space {
            height: 55px;
        }

        .sign-line {
            border-top: 1px solid #64748b;
            padding-top: 5px;
        }

        tr {
            page-break-inside: avoid;
        }

        thead {
            display: table-header-group;
        }

        tfoot {
            display: table-row-group;
        }
    </style>
</head>

<body>

@php
    $tongTienSanPham = 0;

    foreach ($details as $item) {
        $tongTienSanPham +=
            (int) ($item->CTHD_SOLUONG ?? 0)
            * (float) ($item->CTHD_GIA ?? 0);
    }

    $tongTienHoaDon = (float) ($invoice->HD_TONGTIEN ?? 0);

    // Ưu tiên phí lưu trực tiếp trên hóa đơn,
    // nếu không có thì lấy chi phí nhà vận chuyển.
    $phiVanChuyen = (float) (
        $invoice->HD_PHIVANCHUYEN
        ?? $invoice->NVC_CHIPHI
        ?? 0
    );

    $daThanhToan =
        ($invoice->HD_TRANGTHAI_TT ?? '') === 'Đã thanh toán';

    $tienThuHo = $daThanhToan ? 0 : $tongTienHoaDon;
@endphp

{{-- PHẦN 1: THÔNG TIN CỬA HÀNG VÀ TIÊU ĐỀ --}}

<table class="header">
    <tr>
        <td width="62%">
            <div class="company-name">
                CỬA HÀNG ĐỒ CHƠI TRỰC TUYẾN TCT
            </div>

            <div class="company-sub">
                Địa chỉ: Đường 3/2, phường Xuân Khánh,
                quận Ninh Kiều, TP. Cần Thơ
            </div>

            <div class="company-sub">
                Phiếu giao hàng và đóng gói
            </div>
        </td>

        <td width="38%" class="text-right">
            <div class="doc-title">
                PHIẾU GIAO HÀNG
            </div>

            <div class="order-code">
                Mã đơn: {{ $invoice->HD_MA }}
            </div>

            <div class="muted">
                Ngày lập:
                {{ !empty($invoice->HD_NGAYLAP)
                    ? \Carbon\Carbon::parse($invoice->HD_NGAYLAP)->format('d/m/Y')
                    : now()->format('d/m/Y') }}
            </div>

            <div class="muted">
                Ngày xuất PDF: {{ now()->format('d/m/Y H:i') }}
            </div>
        </td>
    </tr>
</table>

{{-- PHẦN 2: NGƯỜI GỬI VÀ NGƯỜI NHẬN --}}

<table class="info-table">
    <tr>
        <td>
            <div class="info-label">
                BÊN GỬI - CỬA HÀNG
            </div>

            <div class="info-row bold">
                Cửa hàng đồ chơi trực tuyến TCT
            </div>

            <div class="info-row">
                Địa chỉ: Khu II, đường 3/2, TP. Cần Thơ
            </div>

            <div class="info-row">
                Trạng thái đơn:
                <strong>{{ $invoice->HD_TRANGTHAI }}</strong>
            </div>

            <div class="info-row">
                Phương thức thanh toán:
                {{ $invoice->PTTT_TEN ?? 'Không rõ' }}
            </div>
        </td>

        <td>
            <div class="info-label">
                BÊN NHẬN - KHÁCH HÀNG
            </div>

            <div class="info-row bold">
                {{ $invoice->KH_TEN ?? 'Không rõ' }}
            </div>

            <div class="info-row">
                Số điện thoại:
                {{ $invoice->KH_SDT ?? 'Không rõ' }}
            </div>

            <div class="info-row">
                Địa chỉ giao hàng:
                {{ $invoice->KH_DIACHI ?? 'Không rõ' }}
            </div>
        </td>
    </tr>
</table>

{{-- PHẦN 3: VẬN CHUYỂN VÀ THANH TOÁN --}}

<table class="cod-box">
    <tr>
        <td width="60%">
            <div class="bold">
                THÔNG TIN VẬN CHUYỂN
            </div>

            <div>
                Đơn vị vận chuyển:
                {{ $invoice->DVC_TEN ?? 'Không rõ' }}
            </div>

            <div>
                Nhà vận chuyển:
                {{ $invoice->NVC_TEN ?? 'Không rõ' }}
            </div>

            <div>
                Trạng thái thanh toán:
                <strong>
                    {{ $invoice->HD_TRANGTHAI_TT ?? 'Chưa thanh toán' }}
                </strong>
            </div>

            <div class="muted">
                {{ $daThanhToan
                    ? 'Đơn hàng đã thanh toán, không thu thêm tiền.'
                    : 'Vui lòng thu tiền khi giao hàng thành công.' }}
            </div>
        </td>

        <td width="40%" class="text-right">
            <div class="cod-label">
                TIỀN THU HỘ (COD)
            </div>

            <div class="cod-amount">
                {{ number_format($tienThuHo) }} đ
            </div>
        </td>
    </tr>
</table>

{{-- PHẦN 4: CHI TIẾT SẢN PHẨM --}}

<div class="section-heading">
    CHI TIẾT HÀNG HÓA ĐÓNG GÓI
</div>

<table class="items-table">
    <thead>
        <tr>
            <th width="7%">STT</th>
            <th width="35%">TÊN SẢN PHẨM</th>
            <th width="10%">SL</th>
            <th width="18%">ĐƠN GIÁ</th>
            <th width="20%">THÀNH TIỀN</th>
            <th width="10%">KIỂM</th>
        </tr>
    </thead>

    <tbody>
        @forelse($details as $index => $item)
            @php
                $sl = (int) ($item->CTHD_SOLUONG ?? 0);
                $dg = (float) ($item->CTHD_GIA ?? 0);
                $tt = $sl * $dg;
            @endphp

            <tr>
                <td class="text-center">
                    {{ $index + 1 }}
                </td>

                <td>
                    {{ $item->SP_TEN }}
                </td>

                <td class="text-center bold">
                    {{ $sl }}
                </td>

                <td class="text-right">
                    {{ number_format($dg) }} đ
                </td>

                <td class="text-right">
                    {{ number_format($tt) }} đ
                </td>

                <td class="text-center">
                    □
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">
                    Không có sản phẩm nào.
                </td>
            </tr>
        @endforelse
    </tbody>

    @if($details->count() > 0)
        <tfoot>
            <tr>
                <th colspan="4" class="text-right">
                    Tổng tiền sản phẩm:
                </th>

                <th class="text-right">
                    {{ number_format($tongTienSanPham) }} đ
                </th>

                <th></th>
            </tr>

            <tr>
                <th colspan="4" class="text-right">
                    Phí vận chuyển:
                </th>

                <th class="text-right">
                    {{ $phiVanChuyen > 0
                        ? number_format($phiVanChuyen) . ' đ'
                        : 'Miễn phí' }}
                </th>

                <th></th>
            </tr>

            <tr class="total-row">
                <th colspan="4" class="text-right">
                    TỔNG TIỀN HÓA ĐƠN:
                </th>

                <th class="text-right">
                    {{ number_format($tongTienHoaDon) }} đ
                </th>

                <th></th>
            </tr>
        </tfoot>
    @endif
</table>

{{-- PHẦN 5: XÁC NHẬN GIAO NHẬN --}}

<table class="sign-table">
    <tr>
        <td>
            <div class="sign-role">
                NGƯỜI SOẠN VÀ ĐÓNG GÓI
            </div>

            <div class="muted">
                (Ký và ghi rõ họ tên)
            </div>

            <div class="sign-space"></div>

            <div class="sign-line"></div>
        </td>

        <td>
            <div class="sign-role">
                NGƯỜI GIAO HÀNG
            </div>

            <div class="muted">
                (Ký và ghi rõ họ tên)
            </div>

            <div class="sign-space"></div>

            <div class="sign-line"></div>
        </td>

        <td>
            <div class="sign-role">
                NGƯỜI NHẬN HÀNG
            </div>

            <div class="muted">
                (Ký xác nhận đủ hàng)
            </div>

            <div class="sign-space"></div>

            <div class="sign-line"></div>
        </td>
    </tr>
</table>

</body>
</html>
