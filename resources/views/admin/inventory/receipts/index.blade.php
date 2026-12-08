@extends('admin.layout')

@section('title', 'Trang quản lý phiếu nhập')
@section('content')
<div class="container">
    <h2 class="mb-4">Danh sách phiếu nhập</h2>

    {{-- Form tìm kiếm --}}
    <form method="GET" action="{{ route('admin.inventory.receipts.index') }}" class="mb-3 d-flex align-items-center">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nhập mã phiếu nhập..." class="form-control" style="max-width: 300px;">
        <button type="submit" class="btn btn-success ms-2">Tìm kiếm</button>
        <a href="{{ route('admin.inventory.receipts.create') }}" class="btn btn-primary ms-auto">+ Tạo phiếu nhập mới</a>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead class="table-secondary">
                <tr>
                    <th style="width: 20%;">Mã PN</th>
                    <th style="width: 25%;">Ngày nhập</th>
                    <th style="width: 20%;">Số chi tiết</th>
                    <th style="width: 35%;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($receipts as $r)
                <tr>
                    <td>{{ $r->PN_STT }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->PN_NGAYNHAP)->format('d/m/Y') }}</td>
                    <td>{{ $r->chiTiet->count() }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            {{-- Nút xem chi tiết --}}
                            <a href="{{ route('admin.inventory.receipts.show', $r->PN_STT) }}" class="btn btn-info btn-sm">Xem chi tiết</a>
                            
                            {{-- Nút sửa phiếu nhập --}}
                            <a href="{{ route('admin.inventory.receipts.edit', $r->PN_STT) }}" class="btn btn-warning btn-sm">Sửa</a>

                            {{-- Nút xuất phiếu nhập PDF --}}
                            <a href="{{ route('admin.inventory.receipts.exportPdf', $r->PN_STT) }}" class="btn btn-danger btn-sm">Xuất PDF</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Chưa có phiếu nhập nào</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mb-3 d-flex justify-content-start">
        <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary">Quay lại quản lý kho</a>
    </div>
</div>
@endsection