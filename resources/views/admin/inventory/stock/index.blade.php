@extends('admin.layout')

@section('title', 'Trang tồn kho')
@section('content')
@php
    $productList = collect($products ?? []);
    $maxQty = (int) request('max_qty', $threshold ?? 20);
    if ($maxQty < 0) {
        $maxQty = 20;
    }

    $totalSkus = $productList->count();
    $totalStockQty = (int) $productList->sum('SP_SOLUONGTON');
    $outOfStockCount = $productList->where('SP_SOLUONGTON', '<=', 0)->count();
    $lowStockCount = $productList->filter(
        fn($p) => (int) $p->SP_SOLUONGTON > 0 && (int) $p->SP_SOLUONGTON <= $maxQty
    )->count();
@endphp

<div class="container-fluid py-3 px-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
        <div>
            <h3 class="mb-0 fw-bold text-dark">Sản phẩm tồn kho</h3>
            <small class="text-muted">Danh sách và số lượng tồn kho hiện tại của các sản phẩm đồ chơi</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.inventory.stock.exportPdf', request()->query()) }}"
               class="btn btn-danger">
                Xuất báo cáo tồn kho (PDF)
            </a>
            <a href="{{ route('admin.inventory.index') }}" class="btn btn-secondary">
                Quay lại quản lý kho
            </a>
        </div>
    </div>

    {{-- Form chọn mốc báo cáo tồn kho --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-2 px-3">
            <form action="{{ route('admin.inventory.stock.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-auto">
                    <label for="max_qty" class="col-form-label fw-semibold text-secondary small">
                        Mốc báo cáo tồn kho:
                    </label>
                </div>
                <div class="col-sm-4 col-md-3">
                    <select name="max_qty" id="max_qty" class="form-select form-select-sm">
                        <option value="20" {{ request('max_qty', 20) == 20 ? 'selected' : '' }}>Mặc định (&le; 20)</option>
                        <option value="10" {{ request('max_qty') == '10' ? 'selected' : '' }}>Sắp hết (&le; 10)</option>
                        <option value="30" {{ request('max_qty') == '30' ? 'selected' : '' }}>Sắp hết (&le; 30)</option>
                        <option value="50" {{ request('max_qty') == '50' ? 'selected' : '' }}>Sắp hết (&le; 50)</option>
                        <option value="100" {{ request('max_qty') == '100' ? 'selected' : '' }}>Sắp hết (&le; 100)</option>
                    </select>
                </div>
                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3">Áp dụng mốc</button>
                    <a href="{{ route('admin.inventory.stock.index') }}" class="btn btn-outline-info btn-sm fw-semibold">Mặc định</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-2">
                    <div class="text-muted small">Tổng số mặt hàng</div>
                    <div class="fs-5 fw-bold text-dark">{{ number_format($totalSkus) }} SP</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-2">
                    <div class="text-muted small">Tổng số lượng tồn</div>
                    <div class="fs-5 fw-bold text-primary">{{ number_format($totalStockQty) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-2">
                    <div class="text-muted small">Sắp hết hàng (&le; {{ $maxQty }})</div>
                    <div class="fs-5 fw-bold text-warning text-dark">{{ number_format($lowStockCount) }} SP</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-2">
                    <div class="text-muted small">Hết hàng (= 0)</div>
                    <div class="fs-5 fw-bold text-danger">{{ number_format($outOfStockCount) }} SP</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th style="width: 60px;">STT</th>
                            <th style="width: 110px;">Mã SP</th>
                            <th class="text-start">Tên SP</th>
                            <th style="width: 140px;">Số lượng tồn</th>
                            <th style="width: 150px;">Tình trạng kho</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($productList as $index => $p)
                        @php
                            $qty = (int) ($p->SP_SOLUONGTON ?? 0);
                            if ($qty <= 0) {
                                $statusLabel = 'Hết hàng';
                                $statusClass = 'bg-danger';
                            } elseif ($qty <= $maxQty) {
                                $statusLabel = 'Sắp hết hàng';
                                $statusClass = 'bg-warning text-dark';
                            } else {
                                $statusLabel = 'Còn hàng';
                                $statusClass = 'bg-success';
                            }
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $p->SP_MA }}</td>
                            <td class="text-start fw-semibold">{{ $p->SP_TEN }}</td>
                            <td class="fw-bold">{{ number_format($qty) }}</td>
                            <td>
                                <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Chưa có sản phẩm nào</td>
                        </tr>
                        @endforelse
                    </tbody>
                    @if($productList->count() > 0)
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3" class="text-end">Tổng tồn kho:</th>
                            <th class="text-danger">{{ number_format($totalStockQty) }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection