{{-- resources/views/admin/staffs/edit.blade.php --}}
@extends('admin.layout')
@section('title', 'Sửa nhân viên')

@section('content')
<h2><i class="bi bi-pencil-square"></i> Sửa nhân viên</h2>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.staffs.update', $staff->NV_MA) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="NV_MA" class="form-label">Mã nhân viên</label>
            <input type="text" class="form-control" id="NV_MA" name="NV_MA" value="{{ old('NV_MA', $staff->NV_MA) }}" required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="NV_TEN" class="form-label">Tên nhân viên</label>
            <input type="text" class="form-control" id="NV_TEN" name="NV_TEN" value="{{ old('NV_TEN', $staff->NV_TEN) }}" required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="CV_MA" class="form-label">Chức vụ</label>
            <select class="form-select" id="CV_MA" name="CV_MA" required>
                <option value="CV000" {{ old('CV_MA', $staff->CV_MA) == 'CV000' ? 'selected' : '' }}>Quản trị hệ thống - Toàn quyền</option>
                <option value="CV001" {{ old('CV_MA', $staff->CV_MA) == 'CV001' ? 'selected' : '' }}>Quản lý - Ca sáng</option>
                <option value="CV002" {{ old('CV_MA', $staff->CV_MA) == 'CV002' ? 'selected' : '' }}>Nhân viên bán hàng - Ca chiều</option>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label for="NV_DIACHI" class="form-label">Địa chỉ</label>
            <input type="text" class="form-control" id="NV_DIACHI" name="NV_DIACHI" value="{{ old('NV_DIACHI', $staff->NV_DIACHI) }}">
        </div>

        <div class="col-md-6 mb-3">
            <label for="NV_SDT" class="form-label">Số điện thoại</label>
            <input type="text" class="form-control" id="NV_SDT" name="NV_SDT" value="{{ old('NV_SDT', $staff->NV_SDT) }}">
        </div>

        <div class="col-md-6 mb-3">
            <label for="NV_EMAIL" class="form-label">Email</label>
            <input type="email" class="form-control" id="NV_EMAIL" name="NV_EMAIL" value="{{ old('NV_EMAIL', $staff->NV_EMAIL) }}" required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="NV_NGAYSINH" class="form-label">Ngày sinh</label>
            <input type="date" class="form-control" id="NV_NGAYSINH" name="NV_NGAYSINH" value="{{ old('NV_NGAYSINH', $staff->NV_NGAYSINH?->format('Y-m-d')) }}">
        </div>

        <div class="col-md-6 mb-3">
            <label for="NV_TENDANGNHAP" class="form-label">Tên đăng nhập</label>
            <input type="text" class="form-control" id="NV_TENDANGNHAP" name="NV_TENDANGNHAP" value="{{ old('NV_TENDANGNHAP', $staff->NV_TENDANGNHAP) }}" required>
        </div>

        <div class="col-md-6 mb-4">
            <label for="NV_MATKHAU" class="form-label">Mật khẩu</label>
            <input type="text" class="form-control" id="NV_MATKHAU" name="NV_MATKHAU" value="{{ old('NV_MATKHAU', $staff->NV_MATKHAU) }}" required>
        </div>
            
        <div class="col-md-4">
            <label class="form-label">Hình ảnh mới</label>
            <input type="file" name="NV_AVATAR" class="form-control" accept="image/*" onchange="previewImage(event)">
            <img id="avatarPreview" src="#" alt="Preview Avatar" class="mt-2" style="max-width: 100px; display: none;">
        </div>

        <div class="col-md-2">
            <label class="form-label">Hình hiện tại</label><br>
            @if($staff->NV_AVATAR)
                <img src="{{ asset($staff->NV_AVATAR) }}" width="120" style="object-fit: contain;">
            @else
                Không có
            @endif
            <img id="preview" class="mt-2" src="#" alt="Preview hình mới" style="max-width: 150px; display: none; object-fit: contain;">
        </div>
    </div>
        <button type="submit" class="btn btn-success"> Cập nhật </button>
        <a href="{{ route('admin.staffs.index') }}" class="btn btn-secondary"> Quay lại </a>
</form>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('avatarPreview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = "block";
        };

        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
