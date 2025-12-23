@extends('layouts.app')

@section('title', 'Nhắc lịch & quản lý hồ sơ')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-body">

                @guest
                    <h4 class="mb-2">Quản lý lịch khám &amp; hồ sơ cần tài khoản</h4>
                    <p class="text-muted">
                        Đăng nhập để xem lịch khám sắp tới, lịch sử khám và nhận nhắc lịch tự động.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('login') }}" class="btn btn-primary">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary">Đăng ký</a>
                    </div>
                @endguest

                @auth
                    <h4 class="mb-3">Lịch khám sắp tới của bạn</h4>

                    @foreach($reminders as $r)
                        <div class="border rounded-3 p-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $r['title'] }}</strong><br>
                                    <span class="small text-muted">{{ $r['datetime'] }}</span><br>
                                    <span class="small text-muted">
                                        Bác sĩ: {{ $r['doctor'] }}
                                    </span>
                                </div>
                                <button class="btn btn-outline-secondary btn-sm">
                                    Xem chi tiết
                                </button>
                            </div>
                        </div>
                    @endforeach

                    <hr>

                    <h5 class="mb-2">Cài đặt nhắc lịch</h5>
                    <form class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label small">Nhắc trước</label>
                            <select class="form-select form-select-sm">
                                <option>30 phút</option>
                                <option>1 giờ</option>
                                <option>3 giờ</option>
                                <option>1 ngày</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="button" class="btn btn-success btn-sm w-100">
                                Lưu thiết lập (demo)
                            </button>
                        </div>
                    </form>
                @endauth

            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="mb-2">Vì sao nên lưu hồ sơ khám?</h6>
                <ul class="small text-muted mb-0">
                    <li>Dễ dàng xem lại kết quả các lần khám trước.</li>
                    <li>Bác sĩ nắm rõ lịch sử bệnh, điều chỉnh phác đồ tốt hơn.</li>
                    <li>Không quên lịch tái khám quan trọng.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
