@extends('admin.layout')

@section('title', 'trang thêm Nhà sản xuất')

@section('content')

<h2 class="text-center mb-4">
    <i class="bi bi-factory"></i> Thêm Nhà sản xuất mới
</h2>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">

            <div class="card p-4">

                <form action="{{ route('admin.producer.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Mã nhà sản xuất</label>
                        <input type="text"
                               name="NSX_MA"
                               class="form-control"
                               value="{{ $nextNSX }}"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tên nhà sản xuất</label>
                        <input type="text"
                               name="NSX_TEN"
                               class="form-control"
                               value="{{ old('NSX_TEN') }}"
                               required>
                    </div>

                    <div class="d-flex justify-content-between mt-4">

                        <button type="submit" class="btn btn-success">
                            Lưu nhà sản xuất
                        </button>

                        <a href="{{ route('admin.producer.index') }}"
                           class="btn btn-secondary">
                            Hủy thao tác
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

@endsection