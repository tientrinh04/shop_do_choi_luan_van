@extends('admin.layout')

@section('title', 'trang chỉnh sửa Nhà sản xuất')

@section('content')
<h2 class="text-center mb-4"><i class="bi bi-factory"></i> Chỉnh sửa Nhà sản xuất</h2>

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

                <form action="{{ route('admin.producer.update', $producer->NSX_MA) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="NSX_MA" class="form-label">Mã nhà sản xuất</label>
                        <input type="text" name="NSX_MA" id="NSX_MA" class="form-control" value="{{ $producer->NSX_MA }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="NSX_TEN" class="form-label">Tên nhà sản xuất</label>
                        <input type="text" name="NSX_TEN" id="NSX_TEN" class="form-control" value="{{ old('NSX_TEN', $producer->NSX_TEN) }}" required>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.producer.index') }}" class="btn btn-secondary">Hủy thao tác</a>
                        <button type="submit" class="btn btn-success">Cập nhật nhà sản xuất</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
