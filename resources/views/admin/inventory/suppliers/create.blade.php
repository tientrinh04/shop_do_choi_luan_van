@extends('admin.layout')

@section('title', 'Tạo nhà phân phối')

@section('content')
<h2 class="text-center mb-4"><i class="bi bi-truck"></i> Thêm nhà phân phối mới</h2>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">
            <div class="card p-4">

                <form action="{{ route('admin.inventory.suppliers.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="NPP_MASO" class="form-label">Mã nhà phân phối</label>
                        <input type="text" name="NPP_MASO" id="NPP_MASO" class="form-control" value="{{ $nextNPP }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="NPP_TEN" class="form-label">Tên nhà phân phối</label>
                        <input type="text" name="NPP_TEN" id="NPP_TEN" class="form-control" value="{{ old('NPP_TEN') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="NPP_MOTA" class="form-label">Mô tả</label>
                        <textarea name="NPP_MOTA" id="NPP_MOTA" class="form-control">{{ old('NPP_MOTA') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-success">Lưu nhà phân phối</button>
                        <a href="{{ route('admin.inventory.suppliers.index') }}" class="btn btn-secondary">Hủy thao tác</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
