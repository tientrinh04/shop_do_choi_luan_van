@extends('admin.layout')

@section('title', 'Tài khoản cá nhân')

@section('content')
<div class="container">

    <h2 class="mb-3">Quản lý tài khoản cá nhân</h2>

    <form action="{{ route('admin.staffs.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row mb-3">
            <div class="col-md-4 text-center">
                <img src="{{ asset($user->NV_AVATAR ?? 'default.png') }}"
                     class="rounded-circle mb-2"
                     style="width:120px; height:120px; object-fit:cover;">
                
                <input type="file" name="NV_AVATAR" class="form-control mt-2">
            </div>

            <div class="col-md-8 bg-light p-4 rounded border border-2 shadow-sm">
                <div class="mb-4">
                    <label class="form-label fw-bold">Tên nhân viên</label>
                    <input type="text" name="NV_TEN" class="form-control" value="{{ $user->NV_TEN }}">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="NV_EMAIL" class="form-control" value="{{ $user->NV_EMAIL }}">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Số điện thoại</label>
                    <input type="text" name="NV_SDT" class="form-control" value="{{ $user->NV_SDT }}">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Mật khẩu mới</label>
                    <input type="password" name="NV_MATKHAU" class="form-control" placeholder="Nhập mật khẩu mới (nếu muốn đổi)">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Cập nhật</button>
    </form>
</div>
@endsection
