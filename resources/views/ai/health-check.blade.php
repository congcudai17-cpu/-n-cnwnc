@extends('layouts.app')

@section('title', 'Khám tổng quát thông minh')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-body">

                @guest
                    <h4 class="mb-2">Bạn cần đăng nhập để sử dụng tính năng này</h4>
                    <p class="text-muted">
                        Vui lòng đăng nhập / đăng ký tài khoản để lưu gói khám, lịch sử khám và nhắc lịch tự động.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('login') }}" class="btn btn-primary">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary">Đăng ký tài khoản</a>
                    </div>
                @endguest

                @auth
                    <h4 class="mb-2">Xin chào, {{ $user->name ?? 'bạn' }} 👋</h4>
                    <p class="text-muted">
                        Dưới đây là các gợi ý gói khám sức khỏe tổng quát dành cho bạn.
                    </p>

                    <form class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small mb-1">Độ tuổi</label>
                            <select class="form-select form-select-sm">
                                <option>18 - 30</option>
                                <option>31 - 40</option>
                                <option>41 - 50</option>
                                <option>51+</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small mb-1">Giới tính</label>
                            <select class="form-select form-select-sm">
                                <option>Nam</option>
                                <option>Nữ</option>
                                <option>Khác</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="button" class="btn btn-success w-100 btn-sm">
                                Gợi ý gói khám
                            </button>
                        </div>
                    </form>

                    <h6 class="mb-2">Gợi ý cho bạn</h6>
                    @foreach($packages as $pkg)
                        <div class="border rounded-3 p-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $pkg['name'] }}</strong><br>
                                    <span class="small text-muted">
                                        Trạng thái: {{ $pkg['status'] }}
                                    </span>
                                </div>
                                <div class="text-end">
                                    <button class="btn btn-outline-primary btn-sm">
                                        Xem chi tiết &amp; đặt lịch
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endauth

            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h6 class="mb-2">Lợi ích của khám tổng quát</h6>
                <ul class="small text-muted mb-0">
                    <li>Phát hiện sớm các bệnh lý tiềm ẩn.</li>
                    <li>Xây dựng lối sống và chế độ dinh dưỡng phù hợp.</li>
                    <li>Theo dõi sức khỏe định kỳ cho cả gia đình.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
