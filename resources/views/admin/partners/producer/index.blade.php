@extends('admin.layout')

@section('title', 'Quản lý nhà sản xuất')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2 class="mb-0">Danh sách nhà sản xuất</h2>
</div>

<form method="GET"
      action="{{ route('admin.producer.index') }}"
      class="mb-3 d-flex">

    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Nhập mã hoặc tên nhà sản xuất..."
           class="form-control"
           style="max-width:300px;">

    <button type="submit" class="btn btn-success ms-2">
        Tìm kiếm
    </button>

    <a href="{{ route('admin.producer.create') }}"
       class="btn btn-primary ms-auto">
        + Thêm nhà sản xuất
    </a>

</form>

<table class="table table-bordered">

    <thead class="table-secondary text-center">
        <tr>
            <th>Mã NSX</th>
            <th>Tên nhà sản xuất</th>
            <th width="180">Hành động</th> {{-- fix width --}}
        </tr>
    </thead>

    <tbody>

    @forelse($producers as $producer)

        <tr class="align-middle text-center">

            <td>{{ $producer->NSX_MA }}</td>
            <td class="text-start">{{ $producer->NSX_TEN }}</td>

            {{-- ✅ CĂN GIỮA --}}
            <td class="text-center">

                <a href="{{ route('admin.producer.edit', $producer->NSX_MA) }}"
                   class="btn btn-sm btn-warning">
                    Sửa
                </a>

                <form action="{{ route('admin.producer.destroy', $producer->NSX_MA) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Bạn có chắc muốn xóa?')">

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
            <td colspan="3" class="text-center">
                Không có nhà sản xuất nào
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

{{-- NÚT QUAY LẠI --}}
<div class="d-flex justify-content-start mt-3">

    <a href="{{ route('admin.partners.index') }}"
       class="btn btn-secondary">
        Quay lại đối tác
    </a>

</div>
@endsection