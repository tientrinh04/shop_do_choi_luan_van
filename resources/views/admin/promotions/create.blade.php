@extends('admin.layout')

@section('title', 'Tạo Khuyến mãi mới')

@section('content')
<h2 class="text-center"><i class="bi bi-gift"></i> Tạo Khuyến mãi mới</h2>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">
            <div class="card p-4">
                {{-- Thông báo lỗi --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.promotions.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="KM_MA" class="form-label">Mã Khuyến mãi</label>
                        <input type="text" name="KM_MA" id="KM_MA" class="form-control" value="{{ $nextKM }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="KM_TEN" class="form-label">Tên Khuyến mãi</label>
                        <input type="text" name="KM_TEN" id="KM_TEN" class="form-control" value="{{ old('KM_TEN') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="KM_TGBD" class="form-label">Ngày bắt đầu</label>
                        <input type="date" name="KM_TGBD" id="KM_TGBD" class="form-control" value="{{ old('KM_TGBD') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="KM_TGKT" class="form-label">Ngày kết thúc</label>
                        <input type="date" name="KM_TGKT" id="KM_TGKT" class="form-control" value="{{ old('KM_TGKT') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="KM_TILEGIAM" class="form-label">Tỉ lệ giảm (%)</label>
                        <input type="number" name="KM_TILEGIAM" id="KM_TILEGIAM" class="form-control" value="{{ old('KM_TILEGIAM') }}" step="0.01" min="0" max="100" required>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-success">Lưu Khuyến mãi</button>
                        <a href="{{ route('admin.promotions.index') }}" class="btn btn-secondary">Hủy thao tác</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
