@extends('admin.layout')
@section('title', 'Quản lý sản phẩm')

@section('content')
<h2>Danh sách sản phẩm</h2>


@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Form tìm kiếm --}}
<form method="GET" action="{{ route('admin.products.index') }}" class="mb-3 d-flex align-items-center">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nhập tên hoặc mã sản phẩm..." class="form-control" style="max-width: 300px;">
    <button type="submit" class="btn btn-success ms-2">Tìm kiếm</button>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary ms-auto">+ Thêm sản phẩm</a>
</form>

<table class="table table-bordered text-center align-middle">
    <thead class="table-secondary align-middle">
        <tr>
            <th>Mã SP</th>
            <th>Tên sản phẩm</th>
            <th>Loại</th>
            <th>NSX</th>
            <th>Ngày nhập</th>
            <th>Giá</th>
            <th>Số lượng tồn</th>
            <th>Hình ảnh</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @forelse($product as $item)
        <tr>
            <td>{{ $item->SP_MA }}</td>
            <td class="text-start">{{ $item->SP_TEN }}</td>
            <td>{{ $item->loaiSanPham->LSP_TEN ?? 'Không có' }}</td>
            <td>{{ $item->nhaSanXuat->NSX_TEN ?? $item->NSX_MA }}</td>
            
            {{-- Ngày nhập: Lấy an toàn từ chi tiết phiếu nhập --}}
            <td>
                @php
                    $ngayNhap = null;
                    if ($item->chiTietPN && $item->chiTietPN->count() > 0) {
                        foreach ($item->chiTietPN as $ct) {
                            if ($ct->phieuNhap && !empty($ct->phieuNhap->PN_NGAYNHAP)) {
                                $ngayNhap = $ct->phieuNhap->PN_NGAYNHAP;
                                break;
                            }
                        }
                    }
                @endphp
                {{ $ngayNhap ? date('d/m/Y', strtotime($ngayNhap)) : 'Chưa có' }}
            </td>

            {{-- Giá sản phẩm: Lấy giá mới nhất, nếu không có hiển thị 0 --}}
            <td>
                @php
                    $giaMoiNhat = $item->giaSanPham ? $item->giaSanPham->sortByDesc('TD_NGAY')->first() : null;
                    $gia = $giaMoiNhat ? $giaMoiNhat->GSP_DG : 0;
                @endphp
                {{ number_format($gia, 0, ',', '.') }} đ
            </td>

            <td>{{ $item->SP_SOLUONGTON }}</td>

            {{-- Hình ảnh: Lấy ảnh bất kỳ nếu có --}}
            <td>
                @php
                    $anh = $item->hinhAnh ? $item->hinhAnh->first() : null;
                @endphp

                @if($anh && !empty($anh->HA_DUONGDAN))
                    <img src="{{ asset($anh->HA_DUONGDAN) }}" alt="Hình sản phẩm" width="50" height="50" style="object-fit: cover; border-radius: 4px;">
                @else
                    <span class="text-muted">Không có</span>
                @php
                    // Debug kiểm tra trực tiếp nếu cần thiết
                @endphp
                @endif
            </td>

            <td>
                <div class="d-flex justify-content-center gap-1">
                    <a href="{{ route('admin.products.show', $item->SP_MA) }}" class="btn btn-sm btn-info">Xem</a>
                    <a href="{{ route('admin.products.edit', $item->SP_MA) }}" class="btn btn-sm btn-primary">Sửa</a>
                    <form action="{{ route('admin.products.destroy', $item->SP_MA) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9" class="text-muted py-4">Không tìm thấy sản phẩm nào phù hợp.</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection