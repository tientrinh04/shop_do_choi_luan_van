@extends('admin.layout')

@section('title', 'Quản lý nhà vận chuyển')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Danh sách nhà vận chuyển</h2>
</div>

{{-- SEARCH + ADD --}}
<form method="GET"
      action="{{ route('admin.shipping.index') }}"
      class="mb-3 d-flex align-items-center">

    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Nhập mã hoặc tên nhà vận chuyển..."
           class="form-control"
           style="max-width:300px;">

    <button type="submit" class="btn btn-success ms-2">
        Tìm kiếm
    </button>

    <a href="{{ route('admin.shipping.create') }}"
       class="btn btn-primary ms-auto">
        + Thêm nhà vận chuyển
    </a>
</form>

<table class="table table-bordered">

    <thead class="table-secondary text-center">
        <tr>
            <th>Mã NVC</th>
            <th>Tên nhà vận chuyển</th>
            <th>Chi phí</th>
            <th>Mô tả</th>
            <th width="180">Hành động</th>
        </tr>
    </thead>

    <tbody>

    @forelse($shippers as $shipper)

        <tr class="align-middle text-center">

            <td>{{ $shipper->NVC_MA }}</td>

            <td class="text-start">{{ $shipper->NVC_TEN }}</td>

            <td>{{ number_format($shipper->NVC_CHIPHI) }} đ</td>

            <td class="text-start">
                {{ $shipper->NVC_MOTA }}
            </td>

            <td class="text-center">

                <a href="{{ route('admin.shipping.edit', $shipper->NVC_MA) }}"
                   class="btn btn-sm btn-warning">
                    Sửa
                </a>

                <form action="{{ route('admin.shipping.destroy', $shipper->NVC_MA) }}"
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
            <td colspan="5" class="text-center">
                Không có nhà vận chuyển nào
            </td>
        </tr>

    @endforelse

    </tbody>
</table>

{{-- BACK BUTTON (góc trái dưới bảng) --}}
<div class="mt-3">
    <a href="{{ route('admin.partners.index') }}"
       class="btn btn-secondary">
        Quay lại đối tác
    </a>
</div>

@endsection