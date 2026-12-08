@extends('admin.layout')

@section('title', 'Trang quản lý nhà phân phối')

@section('content')
<div class="container">
    <h2 class="mb-4">Danh sách nhà phân phối</h2>

    {{-- Form tìm kiếm và nút tạo mới --}}
    <form method="GET" action="{{ route('admin.inventory.suppliers.index') }}" class="mb-3 d-flex align-items-center">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nhập tên hoặc mã nhà phân phối..." class="form-control" style="max-width: 300px;">
        <button type="submit" class="btn btn-success ms-2">Tìm kiếm</button>
        <a href="{{ route('admin.inventory.suppliers.create') }}" class="btn btn-primary ms-auto">+ Thêm nhà phân phối</a>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-secondary align-middle ">
                <tr>
                    <th>Mã NPP</th>
                    <th>Tên</th>
                    <th>Mô tả</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $s)
                <tr>
                    <td>{{ $s->NPP_MASO }}</td>
                    <td>{{ $s->NPP_TEN }}</td>
                    <td>{{ $s->NPP_MOTA }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('admin.inventory.suppliers.edit', $s->NPP_MASO) }}" class="btn btn-warning btn-sm">Sửa</a>
                            <form action="{{ route('admin.inventory.suppliers.destroy', $s->NPP_MASO) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa nhà phân phối này?');" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Chưa có nhà phân phối nào</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Nút quay lại quản lý kho --}}
    <div class="mb-3 d-flex justify-content-start">
        <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary">Quay lại quản lý kho</a>
    </div>
</div>
@endsection
