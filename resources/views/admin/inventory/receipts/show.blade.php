@extends('admin.layout')

@section('title', 'Chi tiết Phiếu nhập')
@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Chi tiết Phiếu nhập: <span class="text-primary">{{ $receipt->PN_STT }}</span></h2>
    
    {{-- Hiển thị thông tin chung của phiếu nhập ở phần đầu --}}
    <div class="row mb-4 p-3 bg-light rounded border">
        <div class="col-md-4">
            <p class="mb-1"><strong>Ngày nhập:</strong></p>
            <span class="text-primary fs-6">
                {{ \Carbon\Carbon::parse($receipt->PN_NGAYNHAP)->format('d/m/Y') }}
            </span>
        </div>
        <div class="col-md-4">
            <p class="mb-1"><strong>Nhân viên lập:</strong></p>
            <span class="text-dark fs-6">
                {{ $receipt->nhanVien->NV_TEN ?? 'Không xác định' }}
            </span>
        </div>
        <div class="col-md-4">
            <p class="mb-1"><strong>Nhà phân phối:</strong></p>
            <span class="text-dark fs-6">
                {{ $receipt->nhaPhanPhoi->NPP_TEN ?? 'Không xác định' }}
            </span>
        </div>
    </div>

    <div class="table-responsive mt-3">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>STT</th> 
                    <th>Sản phẩm</th>
                    <th class="text-end">Số lượng</th>
                    <th class="text-end">Giá nhập</th>
                    <th class="text-end">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($receipt->chiTiet as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td> 
                    <td>{{ $item->sanPham->SP_TEN ?? 'Sản phẩm không tồn tại' }}</td>
                    {{-- Đã sửa từ CTPN_SOLUONG thành CTPN_SL --}}
                    <td class="text-end">{{ $item->CTPN_SL }}</td>
                    {{-- Đã sửa từ CTPN_GIA thành CTPN_DG --}}
                    <td class="text-end">{{ number_format($item->CTPN_DG, 0, ',', '.') }} ₫</td>
                    <td class="text-end">{{ number_format($item->CTPN_SL * $item->CTPN_DG, 0, ',', '.') }} ₫</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-secondary text-end">
                    <th colspan="2" class="text-end">Tổng cộng:</th>
                    <th class="text-end">{{ $receipt->chiTiet->sum('CTPN_SL') }}</th>
                    <th></th>
                    <th class="text-end">{{ number_format($receipt->chiTiet->sum(function($i){ return $i->CTPN_SL * $i->CTPN_DG; }), 0, ',', '.') }} ₫</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <a href="{{ route('admin.inventory.receipts.index') }}" class="btn btn-secondary mt-3">Quay lại danh sách</a>
</div>
@endsection