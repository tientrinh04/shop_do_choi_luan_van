@extends('layouts.app')

@section('title', 'Đăng Ký Tài Khoản')

@section('content')

<style>
    body{
        background:#f8f9fa;
    }

    .register-container{
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .register-card{
        width:100%;
        max-width:380px; /* nhỏ hơn từ 460px xuống 380px */
        background:#fff;
        border-radius:15px;
        padding:22px;
        box-shadow:0 6px 20px rgba(0,0,0,.12);
        border:1px solid #e9ecef;
    }

    .register-title{
        text-align:center;
        font-size:25px;
        font-weight:700;
        color:#1d3557;
        margin-bottom:20px;
    }

    .form-label{
        font-weight:600;
        color:#333;
        font-size:14px;
    }

    .form-control{
        height:40px;
        border-radius:8px;
        border:1px solid #ced4da;
        font-size:14px;
    }

    .form-control:focus{
        border-color:#ff80ab;
        box-shadow:0 0 0 .15rem rgba(255,128,171,.2);
    }

    .btn-register{
        height:42px;
        border-radius:8px;
        font-size:15px;
        font-weight:600;
    }

    .login-link{
        text-align:center;
        margin-top:12px;
        font-size:14px;
    }

    .login-link a{
        text-decoration:none;
        font-weight:600;
    }
    .alert{
        padding:8px 12px;
        border-radius:8px;
        font-size:14px;
        margin-bottom:15px;
    }

    .alert ul{
        padding-left:18px;
        margin-bottom:0;
    }
</style>

<div class="container register-container">

    <div class="register-card">

        <h3 class="register-title">
            Đăng Ký Tài Khoản
        </h3>

        {{-- Hiển thị lỗi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="mb-2">
                <label class="form-label">Họ và tên</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Nhập họ và tên"
                    required>
            </div>

            <div class="mb-2">
                <label class="form-label">Địa chỉ Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Nhập email"
                    required>
            </div>

            <div class="mb-2">
                <label class="form-label">Mật khẩu</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Nhập mật khẩu"
                    required>
            </div>

            <div class="mb-2">
                <label class="form-label">Xác nhận mật khẩu</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Nhập lại mật khẩu"
                    required>
            </div>

            <button type="submit" class="btn btn-primary btn-register w-100">
                Đăng Ký
            </button>

            <div class="login-link">
                Đã có tài khoản?
                <a href="{{ route('login') }}">
                    Đăng nhập
                </a>
            </div>

        </form>

    </div>

</div>

@endsection