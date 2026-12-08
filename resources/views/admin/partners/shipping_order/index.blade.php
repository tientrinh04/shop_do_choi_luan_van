@extends('admin.layout')

@section('title', 'Quản lý đơn vận chuyển')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Danh sách đơn vận chuyển</h2>
</div>

{{-- THÔNG BÁO --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- SEARCH + ADD --}}
<form method="GET"
      action="{{ route('admin.shipping_order.index') }}"
      class="mb-3 d-flex align-items-center gap-2">

    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Nhập mã, tên hoặc địa chỉ đơn vị..."
           class="form-control"
           style="max-width:300px;">

    <button type="submit" class="btn btn-success">
        Tìm kiếm
    </button>

    @if(request('search'))
        <a href="{{ route('admin.shipping_order.index') }}" class="btn btn-outline-secondary">
            Xóa lọc
        </a>
    @endif

    <a href="{{ route('admin.shipping_order.create') }}"
       class="btn btn-primary ms-auto">
        + Thêm đơn vận chuyển
    </a>
</form>

<table class="table table-bordered table-hover">

    <thead class="table-secondary text-center">
        <tr>
            <th>Mã ĐVC</th>
            <th>Tên đơn</th>
            <th>Địa chỉ</th>
            <th>SĐT</th>
            <th>Thời gian bắt đầu</th>
            <th>Hoàn thành</th>
            <th>Nhà vận chuyển</th>
            <th width="180">Hành động</th>
        </tr>
    </thead>

    <tbody>

    @forelse($donvanchuyen as $dvc)
        @php
            $shipperName = $dvc->nhaVanChuyen->NVC_TEN
                ?? ($shippers->firstWhere('NVC_MA', $dvc->NVC_MA)->NVC_TEN ?? null);
        @endphp

        <tr class="align-middle text-center">

            <td>{{ $dvc->DVC_MA }}</td>

            <td class="text-start">{{ $dvc->DVC_TEN }}</td>

            <td class="text-start">{{ $dvc->DVC_DIACHI ?: '—' }}</td>

            <td>{{ $dvc->DVC_SDT ?: '—' }}</td>

            <td>
                {{ $dvc->DVC_TGBD ? \Carbon\Carbon::parse($dvc->DVC_TGBD)->format('d/m/Y') : '—' }}
            </td>

            <td>
                {{ $dvc->DVC_TGHOANTHANH ? \Carbon\Carbon::parse($dvc->DVC_TGHOANTHANH)->format('d/m/Y') : '—' }}
            </td>

            <td class="text-start">
                @if($shipperName)
                    <strong>{{ $shipperName }}</strong>
                    <div class="text-muted small">{{ $dvc->NVC_MA }}</div>
                @else
                    {{ $dvc->NVC_MA }}
                @endif
            </td>

            <td class="text-center">

                <a href="{{ route('admin.shipping_order.edit', $dvc->DVC_MA) }}"
                   class="btn btn-sm btn-warning">
                    Sửa
                </a>

                <form action="{{ route('admin.shipping_order.destroy', $dvc->DVC_MA) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Bạn có chắc muốn xóa đơn vị vận chuyển {{ $dvc->DVC_TEN }}?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-sm btn-danger">
                        Xóa
                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="8" class="text-center py-4">
                Không có đơn vận chuyển nào
            </td>
        </tr>

    @endforelse

    </tbody>
</table>

{{-- BACK BUTTON --}}
<div class="mt-3">
    <a href="{{ route('admin.partners.index') }}"
       class="btn btn-secondary">
        Quay lại đối tác
    </a>
</div>

@endsection