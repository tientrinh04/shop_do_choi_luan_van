@extends('admin.layout')

@section('title', 'Chỉnh sửa nhà phân phối')

@section('content')
<h2 class="text-center mb-4"><i class="bi bi-truck"></i> Chỉnh sửa nhà phân phối</h2>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">
            <div class="card p-4">

                {{-- Hiển thị lỗi --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.inventory.suppliers.update', $supplier->NPP_MASO) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="NPP_MASO" class="form-label">Mã nhà phân phối</label>
                        <input type="text" id="NPP_MASO" class="form-control" value="{{ $supplier->NPP_MASO }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="NPP_TEN" class="form-label">Tên nhà phân phối</label>
                        <input type="text" name="NPP_TEN" id="NPP_TEN" class="form-control" value="{{ old('NPP_TEN', $supplier->NPP_TEN) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="NPP_MOTA" class="form-label">Mô tả</label>
                        <textarea name="NPP_MOTA" id="NPP_MOTA" class="form-control" rows="3">{{ old('NPP_MOTA', $supplier->NPP_MOTA) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.inventory.suppliers.index') }}" class="btn btn-secondary">Hủy thao tác</a>
                        <button type="submit" class="btn btn-success">Cập nhật nhà phân phối</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
