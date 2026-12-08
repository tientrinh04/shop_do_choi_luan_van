@extends('admin.layout')

@section('title', 'Thông tin nhân viên')

@section('content')
<h2 class="text-center mb-4"><i class="bi bi-person-badge-fill"></i> Thông tin nhân viên</h2>

<div class="d-flex justify-content-center">
    <div class="card" style="width: 600px;">
        <div class="card-header text-center">
            {{ $staff->NV_TEN }} ({{ $staff->NV_MA }})
        </div>
        <div class="card-body">
            <p><strong>Mã nhân viên:</strong> {{ $staff->NV_MA }}</p>
            <p><strong>Tên nhân viên:</strong> {{ $staff->NV_TEN }}</p>
            <p><strong>Chức vụ:</strong> {{ $staff->chucvu->CV_TEN ?? '' }}</p>
            <p><strong>Ngày sinh:</strong> {{ $staff->NV_NGAYSINH ? \Carbon\Carbon::parse($staff->NV_NGAYSINH)->format('d/m/Y') : '' }}</p>
            <p><strong>Địa chỉ:</strong> {{ $staff->NV_DIACHI }}</p>
            <p><strong>Số điện thoại:</strong> {{ $staff->NV_SDT }}</p>
            <p><strong>Email:</strong> {{ $staff->NV_EMAIL }}</p>
            <p><strong>Tên đăng nhập:</strong> {{ $staff->NV_TENDANGNHAP }}</p>
            @if($staff->NV_AVATAR)
               <img src="{{ asset($staff->NV_AVATAR) }}" alt="Avatar" class="img-thumbnail d-block mx-auto" style="max-width: 150px;">
            @endif
        </div>
        <div class="card-footer text-center">
            <a href="{{ route('admin.staffs.index') }}" class="btn btn-secondary">Quay lại</a>
        </div>
    </div>
</div>
@endsection
