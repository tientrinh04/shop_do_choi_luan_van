@extends('admin.layout')

@section('title', 'Trang Khuyến mãi')

@section('content')
<h2>Danh sách Khuyến mãi</h2>

{{-- Form tìm kiếm --}}
<form method="GET" action="{{ route('admin.promotions.index') }}" class="mb-3 d-flex align-items-center">
    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nhập tên hoặc mã khuyến mãi..." class="form-control" style="max-width: 300px;">
    <button type="submit" class="btn btn-success ms-2">Tìm kiếm</button>
    <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary ms-auto">+ Tạo khuyến mãi</a>
</form>

<table class="table table-bordered text-center align-middle">
    <thead class="table-secondary">
        <tr>
            <th>Mã KM</th>
            <th>Tên KM</th>
            <th>Ngày bắt đầu</th>
            <th>Ngày kết thúc</th>
            <th>Tiền giảm (%)</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @forelse($promotions as $promotion)
        <tr>
            <td>{{ $promotion->KM_MA }}</td>
            <td>{{ $promotion->KM_TEN }}</td>
            <td>{{ $promotion->KM_TGBD ? \Carbon\Carbon::parse($promotion->KM_TGBD)->format('d/m/Y') : '' }}</td>
            <td>{{ $promotion->KM_TGKT ? \Carbon\Carbon::parse($promotion->KM_TGKT)->format('d/m/Y') : '' }}</td>
            <td>
                {{-- Lấy tỉ lệ giảm từ bảng chi tiết thông qua quan hệ chiTietKMs --}}
                @if($promotion->chiTietKMs && $promotion->chiTietKMs->isNotEmpty())
                    {{ $promotion->chiTietKMs->pluck('CTKM_TLGIAM')->unique()->implode(', ') }}%
                @else
                    <span class="text-muted">0%</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.promotions.edit', $promotion->KM_MA) }}" class="btn btn-sm btn-warning">Sửa</a>
                <form action="{{ route('admin.promotions.destroy', $promotion->KM_MA) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn chắc chắn muốn xóa khuyến mãi này?')">Xóa</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center text-muted">Không có dữ liệu khuyến mãi nào.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection