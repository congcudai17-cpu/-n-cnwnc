@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-4">

    {{-- THÔNG BÁO THÀNH CÔNG --}}
    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    {{-- HIỂN THỊ LỖI VALIDATE --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="card shadow-sm mt-3">
      <div class="card-body">

        <h4 class="mb-3">Đăng ký tài khoản</h4>

        <form method="POST" action="{{ route('register') }}">
          @csrf

          {{-- NAME --}}
          <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input
              type="text"
              name="name"
              class="form-control @error('name') is-invalid @enderror"
              value="{{ old('name') }}"
              required
            >
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- EMAIL --}}
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input
              type="email"
              name="email"
              class="form-control @error('email') is-invalid @enderror"
              value="{{ old('email') }}"
              required
            >
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- PASSWORD --}}
          <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input
              type="password"
              name="password"
              class="form-control @error('password') is-invalid @enderror"
              required
            >
            @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          {{-- CONFIRM PASSWORD --}}
          <div class="mb-3">
            <label class="form-label">Nhập lại mật khẩu</label>
            <input
              type="password"
              name="password_confirmation"
              class="form-control"
              required
            >
          </div>

          <button class="btn btn-primary w-100">Đăng ký</button>
        </form>

        <div class="mt-3 text-center">
          Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
