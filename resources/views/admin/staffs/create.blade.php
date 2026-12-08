@extends('admin.layout')
@section('title', 'Thêm nhân viên')

@section('content')
<h2><i class="bi bi-person-plus-fill"></i> Thêm nhân viên</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.staffs.store') }}" method="POST" enctype="multipart/form-data"> {{-- Thêm enctype --}}
    @csrf
    <div class="row">
        {{-- Mã nhân viên --}}
        <div class="col-md-6 mb-3">
            <label for="NV_MA" class="form-label">Mã nhân viên</label>
            <input type="text" class="form-control" id="NV_MA" name="NV_MA" value="{{ old('NV_MA') }}" required>
        </div>

        {{-- Tên nhân viên --}}
        <div class="col-md-6 mb-3">
            <label for="NV_TEN" class="form-label">Tên nhân viên</label>
            <input type="text" class="form-control" id="NV_TEN" name="NV_TEN" value="{{ old('NV_TEN') }}" required>
        </div>

        {{-- Chức vụ --}}
        <div class="col-md-6 mb-3">
            <label for="CV_MA" class="form-label">Chức vụ</label>
            <select class="form-select" id="CV_MA" name="CV_MA" required>
                <option value="CV000" {{ old('CV_MA') == 'CV000' ? 'selected' : '' }}>Quản trị hệ thống - Toàn quyền</option>
                <option value="CV001" {{ old('CV_MA') == 'CV001' ? 'selected' : '' }}>Quản lý - Ca sáng</option>
                <option value="CV002" {{ old('CV_MA') == 'CV002' ? 'selected' : '' }}>Nhân viên bán hàng - Ca chiều</option>
            </select>
        </div>

        {{-- Địa chỉ --}}
        <div class="col-md-6 mb-3">
            <label for="NV_DIACHI" class="form-label">Địa chỉ</label>
            <input type="text" class="form-control" id="NV_DIACHI" name="NV_DIACHI" value="{{ old('NV_DIACHI') }}">
        </div>

        {{-- SĐT --}}
        <div class="col-md-6 mb-3">
            <label for="NV_SDT" class="form-label">Số điện thoại</label>
            <input type="text" class="form-control" id="NV_SDT" name="NV_SDT" value="{{ old('NV_SDT') }}">
        </div>

        {{-- Email --}}
        <div class="col-md-6 mb-3">
            <label for="NV_EMAIL" class="form-label">Email</label>
            <input type="email" class="form-control" id="NV_EMAIL" name="NV_EMAIL" value="{{ old('NV_EMAIL') }}" required>
        </div>
        
        {{-- Ngày sinh --}}
        <div class="col-md-6 mb-3">
            <label for="NV_NGAYSINH" class="form-label">Ngày sinh</label>
            <input type="date" class="form-control" id="NV_NGAYSINH" name="NV_NGAYSINH" value="{{ old('NV_NGAYSINH') }}">
        </div>

        {{-- Tên đăng nhập --}}
        <div class="col-md-6 mb-3">
            <label for="NV_TENDANGNHAP" class="form-label">Tên đăng nhập</label>
            <input type="text" class="form-control" id="NV_TENDANGNHAP" name="NV_TENDANGNHAP" value="{{ old('NV_TENDANGNHAP') }}" required>
        </div>

        {{-- Mật khẩu --}}
        <div class="col-md-6 mb-3">
            <label for="NV_MATKHAU" class="form-label">Mật khẩu</label>
            <input type="text" class="form-control" id="NV_MATKHAU" name="NV_MATKHAU" value="{{ old('NV_MATKHAU') }}" required>
        </div>

        {{-- Avatar --}}
        <div class="col-md-6 mb-3">
            <label for="NV_AVATAR" class="form-label">Hình avatar</label>
            <input type="file" class="form-control" id="NV_AVATAR" name="NV_AVATAR" accept="image/*" onchange="previewAvatar(event)">
            <img id="avatarPreview" src="#" alt="Preview Avatar" class="mt-2" style="max-width: 150px; display: none;">
        </div>
    </div>

    <button type="submit" class="btn btn-success"> Thêm nhân viên </button>
    <a href="{{ route('admin.staffs.index') }}" class="btn btn-secondary"> Quay lại </a>
</form>

<script>
function previewAvatar(event) {
    const img = document.getElementById('avatarPreview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = "block";
}
</script>
@endsection
