@extends('admin.layout')
@section('title', 'Danh sách hóa đơn')

@section('content')
<h3>Danh sách hóa đơn</h3>

{{-- Form tìm kiếm & nút thống kê nằm ngang trên đầu --}}
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('admin.invoices.index') }}" class="d-flex align-items-center mb-0">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nhập tên hoặc mã hóa đơn..." class="form-control" style="max-width: 300px;">
        <button type="submit" class="btn btn-success ms-2 text-nowrap">Tìm kiếm</button>
    </form>

    <a href="{{ route('admin.invoices.revenue') }}" class="btn btn-success text-nowrap">
        📊 Xem thống kê doanh thu theo phương thức thanh toán
    </a>
</div>

<table class="table table-bordered text-center align-middle">
    <thead class="table-secondary">
        <tr>
            <th>Mã HD</th>
            <th>Khách hàng</th>
            <th>Ngày lập</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @forelse($invoices as $inv)
        <tr>
            <td>{{ $inv->HD_MA }}</td>
            <td>{{ $inv->KH_TEN }}</td>
            <td>{{ \Carbon\Carbon::parse($inv->HD_NGAYLAP)->format('d/m/Y') }}</td>
            <td>{{ number_format($inv->HD_TONGTIEN) }} đ</td>
            <td>{{ $inv->HD_TRANGTHAI }}</td>
            <td>
                <a href="{{ route('admin.invoices.show', $inv->HD_MA) }}"
                   class="btn btn-sm btn-primary">
                    Chi tiết
                </a>

                <a href="{{ route('admin.invoices.process', $inv->HD_MA) }}"
                   class="btn btn-sm btn-warning">
                    Xử lý
                </a>

                <a href="{{ route('admin.invoices.print', $inv->HD_MA) }}"
                   target="_blank"
                   class="btn btn-sm btn-info text-dark">
                    Xuất phiếu giao hàng
                </a>

                <form action="{{ route('admin.invoices.destroy', $inv->HD_MA) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Bạn có chắc muốn xóa không?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">
                        Xóa
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Không có hóa đơn nào</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection