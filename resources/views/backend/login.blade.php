@extends('layouts.app')

@section('title', 'Đăng Nhập')

@section('content')

<style>
    body{
        background:#f8f9fa;
    }

    .login-container{
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .login-card{
        width:100%;
        max-width:460px;
        background:#fff;
        border-radius:18px;
        padding:30px;
        box-shadow:0 8px 25px rgba(0,0,0,.12);
        border:1px solid #e9ecef;
    }

    .login-title{
        text-align:center;
        font-size:30px;
        font-weight:700;
        color:#1d3557;
        margin-bottom:30px;
    }

    .form-label{
        font-weight:600;
        color:#333;
    }

    .form-control{
        height:45px;
        border-radius:10px;
        border:1px solid #ced4da;
        font-size:15px;
    }

    .form-control:focus{
        border-color:#ff80ab;
        box-shadow:0 0 0 .2rem rgba(255,128,171,.2);
    }

    .btn-login{
        height:46px;
        border-radius:10px;
        font-size:17px;
        font-weight:600;
    }

    .register-link{
        text-align:center;
        margin-top:18px;
        font-size:15px;
    }

    .register-link a{
        text-decoration:none;
        font-weight:600;
    }
</style>


<div class="container login-container">

    <div class="login-card">

        <h3 class="login-title">
            Đăng Nhập
        </h3>


        {{-- Thông báo --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif


        {{-- Lỗi validate --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('auth.login.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">
                    Địa chỉ Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Nhập email"
                    required>
            </div>


            <div class="mb-3">
                <label class="form-label">
                    Mật khẩu
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Nhập mật khẩu"
                    required>
            </div>


            <button type="submit" class="btn btn-primary btn-login w-100">
                Đăng Nhập
            </button>


            <div class="register-link">
                Chưa có tài khoản?
                <a href="{{ route('register') }}">
                    Đăng ký ngay
                </a>
            </div>

        </form>

    </div>

</div>

@endsection