@extends('admin.layout')

@section('title', 'Trang chỉnh sửa Đơn vận chuyển')

@section('content')
<h2 class="text-center mb-4"><i class="bi bi-truck"></i> Chỉnh sửa Đơn vận chuyển</h2>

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

                <form action="{{ route('admin.shipping_order.update', $dvc->DVC_MA) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label for="DVC_MA" class="form-label">Mã DVC</label>
                            <input type="text" id="DVC_MA" class="form-control" value="{{ $dvc->DVC_MA }}" readonly>
                        </div>

                        <div class="col-md-4">
                            <label for="DVC_TEN" class="form-label">Tên DVC</label>
                            <input type="text" name="DVC_TEN" id="DVC_TEN" class="form-control" value="{{ old('DVC_TEN', $dvc->DVC_TEN) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="DVC_DIACHI" class="form-label">Địa chỉ</label>
                            <input type="text" name="DVC_DIACHI" id="DVC_DIACHI" class="form-control" value="{{ old('DVC_DIACHI', $dvc->DVC_DIACHI) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="DVC_SDT" class="form-label">Số điện thoại</label>
                            <input type="text" name="DVC_SDT" id="DVC_SDT" class="form-control" value="{{ old('DVC_SDT', $dvc->DVC_SDT) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="DVC_TGBD" class="form-label">Thời gian bắt đầu</label>
                            <input type="date" name="DVC_TGBD" id="DVC_TGBD" class="form-control"
                                value="{{ old('DVC_TGBD', \Carbon\Carbon::parse($dvc->DVC_TGBD)->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="DVC_TGHOANTHANH" class="form-label">Thời gian hoàn thành</label>
                            <input type="date" name="DVC_TGHOANTHANH" id="DVC_TGHOANTHANH" class="form-control"
                                value="{{ old('DVC_TGHOANTHANH', \Carbon\Carbon::parse($dvc->DVC_TGHOANTHANH)->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label for="NVC_MA" class="form-label">Nhà vận chuyển</label>
                            <select name="NVC_MA" id="NVC_MA" class="form-select" required>
                                <option value="">-- Chọn nhà vận chuyển --</option>
                                @foreach($shippers as $shipper)
                                    <option value="{{ $shipper->NVC_MA }}" 
                                        {{ old('NVC_MA', $dvc->NVC_MA) == $shipper->NVC_MA ? 'selected' : '' }}>
                                        {{ $shipper->NVC_TEN }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.shipping_order.index') }}" class="btn btn-secondary">Hủy thao tác</a>
                        <button type="submit" class="btn btn-success">Cập nhật đơn vị vận chuyển</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>
@endsection
