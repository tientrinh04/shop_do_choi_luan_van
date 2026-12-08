@extends('admin.layout')

@section('title', 'Trang chỉnh sửa Nhà vận chuyển')

@section('content')
<h2 class="text-center mb-4"><i class="bi bi-truck"></i> Chỉnh sửa Nhà vận chuyển</h2>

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

                <form action="{{ route('admin.shipping.update', $shipper->NVC_MA) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="NVC_MA" class="form-label">Mã nhà vận chuyển</label>
                        <input type="text" name="NVC_MA" id="NVC_MA" class="form-control" value="{{ $shipper->NVC_MA }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="NVC_TEN" class="form-label">Tên nhà vận chuyển</label>
                        <input type="text" name="NVC_TEN" id="NVC_TEN" class="form-control" value="{{ old('NVC_TEN', $shipper->NVC_TEN) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="NVC_CHIPHI" class="form-label">Chi phí</label>
                        <input type="number" name="NVC_CHIPHI" id="NVC_CHIPHI" class="form-control" value="{{ old('NVC_CHIPHI', $shipper->NVC_CHIPHI) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="NVC_MOTA" class="form-label">Mô tả</label>
                        <textarea name="NVC_MOTA" id="NVC_MOTA" class="form-control" rows="3">{{ old('NVC_MOTA', $shipper->NVC_MOTA) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.shipping.index') }}" class="btn btn-secondary">Hủy thao tác</a>
                        <button type="submit" class="btn btn-success">Cập nhật nhà vận chuyển</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection
