{{-- resources/views/admin/staffs/index.blade.php --}}
@extends('admin.layout')
@section('title', 'Quản lý nhân viên')

@section('content')
<h2>Danh sách nhân viên</h2>

{{-- Form tìm kiếm --}}
<form method="GET" action="{{ route('admin.staffs.index') }}" class="mb-3 d-flex align-items-center">
    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nhập tên hoặc mã nhân viên..." class="form-control" style="max-width: 300px;">
    <button type="submit" class="btn btn-success ms-2">Tìm kiếm</button>
    <a href="{{ route('admin.staffs.create') }}" class="btn btn-primary ms-auto">+ Thêm nhân viên</a>
</form>

<table class="table table-bordered text-center align-middle">
    <thead class="table-secondary align-middle">
        <tr>
            <th>Avatar</th>
            <th>Mã NV</th>
            <th>Tên NV</th>
            <th>SĐT</th>
            <th>Ngày sinh</th>
            <th>Địa chỉ</th>
            <th>Email</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($nhanviens as $nv)
        <tr>
            <td>
                @if($nv->NV_AVATAR)
                    <img src="{{ asset($nv->NV_AVATAR) }}" alt="Avatar" class="img-thumbnail" style="width:50px; height:50px; object-fit:cover;">
                @else
                    <img src="{{ asset('images/default-avatar.png') }}" alt="Avatar" class="img-thumbnail" style="width:50px; height:50px; object-fit:cover;">
                @endif
            </td>
            <td>{{ $nv->NV_MA }}</td>
            <td>{{ $nv->NV_TEN }}</td>
            <td>{{ $nv->NV_SDT }}</td>
            <td>{{ $nv->NV_NGAYSINH ? \Carbon\Carbon::parse($nv->NV_NGAYSINH)->format('d/m/Y') : '' }}</td>
            <td>{{ $nv->NV_DIACHI }}</td>
            <td>{{ $nv->NV_EMAIL }}</td>
            <td>
                <div class="d-flex justify-content-center gap-1">
                    <a href="{{ route('admin.staffs.show', $nv->NV_MA) }}" class="btn btn-sm btn-info">Xem</a>
                    <a href="{{ route('admin.staffs.edit', $nv->NV_MA) }}" class="btn btn-sm btn-primary">Sửa</a>
                    <form action="{{ route('admin.staffs.destroy', $nv->NV_MA) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa nhân viên này?');" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{-- Phân trang --}}
<div class="d-flex justify-content-center">
    {{ $nhanviens->links() }}
</div>

@endsection
