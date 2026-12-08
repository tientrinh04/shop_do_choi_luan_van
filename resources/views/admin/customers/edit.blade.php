{{-- resources/views/admin/customers/edit.blade.php --}}
@extends('admin.layout')

@section('title', 'Sửa khách hàng')

@section('content')
<h2><i class="bi bi-pencil-square"></i> Sửa khách hàng</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.customers.update', $customer->KH_MA) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
        <!-- Mã khách hàng -->
        <div class="col-md-6 mb-3">
            <label for="KH_MA" class="form-label">Mã khách hàng</label>
            <input type="text" class="form-control" id="KH_MA" name="KH_MA" value="{{ old('KH_MA', $customer->KH_MA) }}" readonly>
        </div>

        <!-- Tên khách hàng -->
        <div class="col-md-6 mb-3">
            <label for="KH_TEN" class="form-label">Tên khách hàng</label>
            <input type="text" class="form-control" id="KH_TEN" name="KH_TEN" value="{{ old('KH_TEN', $customer->KH_TEN) }}" required>
        </div>

        <!-- Email -->
        <div class="col-md-6 mb-3">
            <label for="KH_EMAIL" class="form-label">Email</label>
            <input type="email" class="form-control" id="KH_EMAIL" name="KH_EMAIL" value="{{ old('KH_EMAIL', $customer->KH_EMAIL) }}" required>
        </div>

        <!-- SĐT -->
        <div class="col-md-6 mb-3">
            <label for="KH_SDT" class="form-label">Số điện thoại</label>
            <input type="text" class="form-control" id="KH_SDT" name="KH_SDT" value="{{ old('KH_SDT', $customer->KH_SDT) }}">
        </div>

        <!-- Địa chỉ -->
        <div class="col-md-6 mb-3">
            <label for="KH_DIACHI" class="form-label">Địa chỉ</label>
            <input type="text" class="form-control" id="KH_DIACHI" name="KH_DIACHI" value="{{ old('KH_DIACHI', $customer->KH_DIACHI) }}">
        </div>

        <!-- Ngày đăng ký -->
        <div class="col-md-6 mb-3">
            <label for="KH_NGAYDK" class="form-label">Ngày đăng ký</label>
            <input type="date" class="form-control" id="KH_NGAYDK" name="KH_NGAYDK" value="{{ old('KH_NGAYDK', $customer->KH_NGAYDK) }}" required>
        </div>

        <!-- Mật khẩu -->
        <div class="col-md-6 mb-4">
            <label for="KH_MATKHAU" class="form-label">Mật khẩu</label>
            <input type="password" class="form-control" id="KH_MATKHAU" name="KH_MATKHAU" placeholder="Để trống nếu không đổi">
        </div>

        <!-- Ảnh đại diện -->
        <div class="col-md-4 mb-3">
            <label class="form-label">Hình ảnh mới</label>
            <input type="file" name="KH_AVATAR" class="form-control" accept="image/*" onchange="previewImage(event)">
            <img id="avatarPreview" src="#" alt="Preview Avatar" class="mt-2" style="max-width: 100px; display: none;">
        </div>

        <div class="col-md-2 mb-3">
            <label class="form-label">Hình hiện tại</label><br>
            @if($customer->KH_AVATAR && file_exists(public_path($customer->KH_AVATAR)))
                <img src="{{ asset($customer->KH_AVATAR) }}" width="120" style="object-fit: contain;">
            @else
                Không có
            @endif
        </div>
    </div>

    <button type="submit" class="btn btn-success">Cập nhật</button>
    <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Quay lại</a>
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
