@extends('admin.layout')

@section('title', 'Chỉnh sửa Khuyến mãi')

@section('content')
<div class="container">
    <h2 class="text-center"><i class="bi bi-tag"></i> Chỉnh sửa Khuyến mãi</h2>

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

                <form action="{{ route('admin.promotions.update', $promotion->KM_MA) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="KM_MA" class="form-label">Mã Khuyến mãi</label>
                        <input type="text" class="form-control" id="KM_MA" name="KM_MA" value="{{ $promotion->KM_MA }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="KM_TEN" class="form-label">Tên Khuyến mãi</label>
                        <input type="text" class="form-control" id="KM_TEN" name="KM_TEN" value="{{ old('KM_TEN', $promotion->KM_TEN) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="KM_TGBD" class="form-label">Ngày bắt đầu</label>
                        <input type="date" class="form-control" id="KM_TGBD" name="KM_TGBD" value="{{ old('KM_TGBD', $promotion->KM_TGBD) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="KM_TGKT" class="form-label">Ngày kết thúc</label>
                        <input type="date" class="form-control" id="KM_TGKT" name="KM_TGKT" value="{{ old('KM_TGKT', $promotion->KM_TGKT) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="KM_TILEGIAM" class="form-label">Tỉ lệ giảm (%)</label>
                        <input type="number" class="form-control" id="KM_TILEGIAM" name="KM_TILEGIAM" value="{{ old('KM_TILEGIAM', $promotion->KM_TILEGIAM) }}" step="0.01" min="0" max="100" required>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-success">Cập nhật Khuyến mãi</button>
                        <a href="{{ route('admin.promotions.index') }}" class="btn btn-secondary">Hủy thao tác</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
