@extends('admin.layout')

@section('title', 'Quản lý khách hàng')

@section('content')
<h3>Danh sách khách hàng</h3>

{{-- Form tìm kiếm --}}
<form method="GET" action="{{ route('admin.customers.index') }}" class="mb-3 d-flex align-items-center">
    <input type="text"
           name="search"
           value="{{ request('search') ?? '' }}"
           placeholder="Nhập tên hoặc mã khách hàng..."
           class="form-control"
           style="max-width:300px;">

    <button type="submit" class="btn btn-success ms-2">
        Tìm kiếm
    </button>
</form>

<table class="table table-bordered text-center align-middle">
    <thead class="table-secondary align-middle">
        <tr>
            <th>Mã KH</th>
            <th>Tên</th>
            <th>Email</th>
            <th>Điện thoại</th>
            <th>Địa chỉ</th>
            <th>Ngày đăng ký</th>
            <th style="width: 200px;">Hành động</th>
        </tr>
    </thead>

    <tbody>
    @forelse($customers as $customer)
        <tr>
            <td>{{ $customer->KH_MA }}</td>
            <td>{{ $customer->KH_TEN }}</td>
            <td>{{ $customer->KH_EMAIL }}</td>
            <td>{{ $customer->KH_SDT }}</td>
            <td>{{ $customer->KH_DIACHI }}</td>
            <td>{{ \Carbon\Carbon::parse($customer->KH_NGAYDK)->format('d/m/Y') }}</td>
            <td>
                <div class="d-flex justify-content-center align-items-center gap-1">
                    {{-- Sửa --}}
                    <a href="{{ route('admin.customers.edit', $customer->KH_MA) }}"
                       class="btn btn-sm btn-warning px-2">
                        Sửa
                    </a>

                    {{-- Lịch sử mua hàng --}}
                    <a href="{{ route('admin.customers.history', $customer->KH_MA) }}"
                       class="btn btn-sm btn-info text-white px-2">
                        Lịch sử
                    </a>

                    {{-- Xóa --}}
                    <form action="{{ route('admin.customers.destroy', $customer->KH_MA) }}"
                          method="POST"
                          class="m-0"
                          onsubmit="return confirm('Bạn có chắc muốn xóa khách hàng này không?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger px-2">
                            Xóa
                        </button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center py-4">
                Không có khách hàng nào
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

{{-- Phân trang --}}
<div class="d-flex justify-content-center mt-3">
    {{ $customers->links() }}
</div>

@endsection