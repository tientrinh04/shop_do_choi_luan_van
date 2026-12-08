@extends('admin.layout')

@section('title', 'Trang thêm Đơn vận chuyển')

@section('content')
<h2 class="text-center mb-4"><i class="bi bi-truck"></i> Thêm Đơn vận chuyển mới</h2>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12 col-sm-12">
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

                <form action="{{ route('admin.shipping_order.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="DVC_MA" class="form-label">Mã đơn vận chuyển</label>
                            <input type="text" name="DVC_MA" id="DVC_MA" class="form-control" value="{{ $nextDVC }}">
                        </div>

                        <div class="col-md-4">
                            <label for="DVC_TEN" class="form-label">Tên đơn</label>
                            <input type="text" name="DVC_TEN" id="DVC_TEN" class="form-control" value="{{ old('DVC_TEN') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="DVC_DIACHI" class="form-label">Địa chỉ</label>
                            <input type="text" name="DVC_DIACHI" id="DVC_DIACHI" class="form-control" value="{{ old('DVC_DIACHI') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="DVC_SDT" class="form-label">Số điện thoại</label>
                            <input type="text" name="DVC_SDT" id="DVC_SDT" class="form-control" value="{{ old('DVC_SDT') }}" required>
                        </div>

                       <div class="col-md-4">
                            <label for="DVC_TGBD" class="form-label">Ngày bắt đầu</label>
                            <input type="date" name="DVC_TGBD" id="DVC_TGBD" class="form-control" value="{{ old('DVC_TGBD') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="DVC_TGHOANTHANH" class="form-label">Ngày hoàn thành</label>
                            <input type="date" name="DVC_TGHOANTHANH" id="DVC_TGHOANTHANH" class="form-control" value="{{ old('DVC_TGHOANTHANH') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="NVC_MA" class="form-label">Nhà vận chuyển</label>
                            <select name="NVC_MA" id="NVC_MA" class="form-select" required>
                                <option value="">-- Chọn nhà vận chuyển --</option>
                                @foreach($shippers as $shipper)
                                    <option value="{{ $shipper->NVC_MA }}" {{ old('NVC_MA') == $shipper->NVC_MA ? 'selected' : '' }}>
                                        {{ $shipper->NVC_TEN }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-success">Lưu đơn vi vận chuyển</button>
                        <a href="{{ route('admin.shipping_order.index') }}" class="btn btn-secondary">Hủy thao tác</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
