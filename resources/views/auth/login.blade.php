@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-4">

    {{-- THÔNG BÁO THÀNH CÔNG --}}
    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    {{-- HIỂN THỊ LỖI --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="card shadow-sm">
      <div class="card-body">

        <h4 class="mb-3">Đăng nhập</h4>

        <form method="post" action="{{ route('login') }}">
          @csrf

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
          </div>

          <button class="btn btn-primary w-100">Đăng nhập</button>
        </form>

        <div class="mt-3 text-center">
          Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký</a>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
