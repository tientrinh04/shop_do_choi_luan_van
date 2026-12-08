@extends('layouts.app')

@section('title', 'Khuyến mãi | Shop Đồ Chơi')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-center">🎁 Chương trình khuyến mãi</h1>

    <div class="row g-4">
        @forelse($khuyenMais as $km)
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex flex-column text-center">
                    <h5 class="card-title fw-bold text-danger">{{ $km->KM_TEN }}</h5>
                    <p class="card-text text-muted mb-3">
                        Thời gian: Từ <strong>{{ \Carbon\Carbon::parse($km->KM_TGBD)->format('d/m/Y') }}</strong> 
                        đến <strong>{{ \Carbon\Carbon::parse($km->KM_TGKT)->format('d/m/Y') }}</strong>
                    </p>

                    <div class="mb-3 text-start border-top pt-2">
                        <small class="fw-bold">Sản phẩm áp dụng:</small>
                        <ul class="list-unstyled mt-1" style="max-height: 120px; overflow-y: auto;">
                            @foreach($km->chiTietKMs as $ct)
                                <li>
                                    - {{ $ct->sanPham->SP_TEN ?? 'Sản phẩm' }} 
                                    <span class="badge bg-danger">Giảm {{ $ct->CTKM_TLGIAM }}%</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-auto">
                        {{-- Truyền mã khuyến mãi vào route sản phẩm --}}
                        <a href="{{ route('product', ['km' => $km->KM_MA]) }}" class="btn btn-warning w-100">Xem sản phẩm</a>
                    </div>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Hiện không có chương trình khuyến mãi nào đang diễn ra.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection