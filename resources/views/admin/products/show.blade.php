@extends('admin.layout')

@section('title', 'Chi tiết sản phẩm')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-12 col-xxl-11">
            <h2 class="mb-4">Chi tiết sản phẩm: {{ $product->SP_TEN }}</h2>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <tr>
                        <th style="width: 1%; white-space: nowrap;">Mã SP</th>
                        <td>{{ $product->SP_MA }}</td>
                    </tr>
                    <tr>
                        <th style="white-space: nowrap;">Tên sản phẩm</th>
                        <td>{{ $product->SP_TEN }}</td>
                    </tr>
                    <tr>
                        <th style="white-space: nowrap;">Loại sản phẩm</th>
                        <td>{{ $product->loaiSanPham->LSP_TEN ?? 'Chưa xác định' }}</td>
                    </tr>
                    <tr>
                        <th style="white-space: nowrap;">Nhà sản xuất</th>
                        <td>{{ $product->nhaSanXuat->NSX_TEN ?? $product->NSX_MA }}</td>
                    </tr>
                    <tr>
                        <th style="white-space: nowrap;">Giá</th>
                        <td>
                            @php
                                $latestPrice = $product->giaSanPham()->orderBy('TD_NGAY', 'desc')->first();
                            @endphp

                            @if($latestPrice)
                                {{ number_format($latestPrice->GSP_DG ?? 0) }} ₫
                            @else
                                <span class="text-danger">Chưa có giá</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th style="white-space: nowrap;">Số lượng tồn</th>
                        <td>{{ $product->SP_SOLUONGTON }}</td>
                    </tr>
                    <tr>
                        <th style="white-space: nowrap;">Độ tuổi</th>
                        <td>{{ $product->giaiDoanPhatTrien->GDPT_TEN ?? 'Không xác định' }}</td>
                    </tr>
                    <tr>
                        <th style="white-space: nowrap;">Giới tính</th>
                        <td>{{ $product->SP_GIOITINH }}</td>
                    </tr>
                    <tr>
                        <th style="white-space: nowrap;">Mô tả</th>
                        <td>{{ $product->SP_MOTA }}</td>
                    </tr>
                    <tr>
                        <th style="white-space: nowrap;">Hình ảnh sản phẩm</th>
                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                @if(isset($product->hinhAnh) && $product->hinhAnh->count() > 0)
                                    @foreach($product->hinhAnh as $img)
                                        <div class="border p-2 rounded bg-light text-center">
                                            <img src="{{ asset($img->HA_DUONGDAN) }}" width="125" height="125" class="rounded d-block mb-1" style="object-fit: cover;" alt="Ảnh {{ $img->HA_GOCCHUP ?? 'SP' }}">
                                            @if(!empty($img->HA_GOCCHUP))
                                                <small class="text-muted fw-semibold">{{ $img->HA_GOCCHUP }}</small>
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    <span class="text-muted">Không có hình ảnh nào</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Quay lại</a>
            </div>
        </div>
    </div>
</div>
@endsection