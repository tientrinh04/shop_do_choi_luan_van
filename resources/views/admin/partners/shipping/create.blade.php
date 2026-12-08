@extends('admin.layout')

@section('title', 'Trang thêm Nhà vận chuyển')

@section('content')
<h2 class="text-center mb-4"><i class="bi bi-truck"></i> Thêm Nhà vận chuyển mới</h2>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">
            <div class="card p-4">
                <form action="{{ route('admin.shipping.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="NVC_MA" class="form-label">Mã nhà vận chuyển</label>
                        <input type="text" name="NVC_MA" id="NVC_MA" class="form-control" value="{{ $nextNVC }}">
                    </div>

                    <div class="mb-3">
                        <label for="NVC_TEN" class="form-label">Tên nhà vận chuyển</label>
                        <input type="text" name="NVC_TEN" id="NVC_TEN" class="form-control" value="{{ old('NVC_TEN') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="NVC_CHIPHI" class="form-label">Chi phí</label>
                        <input type="number" name="NVC_CHIPHI" id="NVC_CHIPHI" class="form-control" value="{{ old('NVC_CHIPHI') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="NVC_MOTA" class="form-label">Mô tả</label>
                        <textarea name="NVC_MOTA" id="NVC_MOTA" class="form-control" rows="3">{{ old('NVC_MOTA') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-success">Lưu nhà vận chuyển</button>
                        <a href="{{ route('admin.shipping.index') }}" class="btn btn-secondary">Hủy thao tác</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
