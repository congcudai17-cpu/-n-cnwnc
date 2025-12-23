@extends('layouts.app')

@section('title', 'Tư vấn trực tuyến')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-body">

                @guest
                    <h4 class="mb-2">Bạn cần đăng nhập để gửi câu hỏi tư vấn</h4>
                    <p class="text-muted">
                        Đăng nhập để lưu lịch sử câu hỏi, nhận phản hồi từ đội ngũ bác sĩ &amp; điều dưỡng.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('login') }}" class="btn btn-primary">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary">Đăng ký</a>
                    </div>
                @endguest

                @auth
                    <h4 class="mb-3">Gửi câu hỏi mới</h4>
                    <form class="mb-4">
                        <div class="mb-2">
                            <label class="form-label small">Tiêu đề</label>
                            <input type="text" class="form-control" placeholder="Ví dụ: Đau ngực khi chạy bộ">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Nội dung câu hỏi</label>
                            <textarea class="form-control" rows="4"
                                      placeholder="Mô tả triệu chứng, thời gian, tiền sử bệnh..."></textarea>
                        </div>
                        <button type="button" class="btn btn-success">
                            Gửi câu hỏi (demo)
                        </button>
                        <span class="small text-muted ms-2">* Chức năng demo, chưa gửi thật.</span>
                    </form>

                    <h5 class="mb-2">Lịch sử tư vấn của bạn</h5>
                    @foreach($conversations as $c)
                        <div class="border rounded-3 p-2 mb-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $c['subject'] }}</strong><br>
                                    <span class="small text-muted">{{ $c['time'] }}</span>
                                </div>
                                <span class="badge bg-success-subtle text-success border border-success small">
                                    {{ $c['status'] }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                @endauth

            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="mb-2">Lưu ý khi hỏi bác sĩ</h6>
                <ul class="small text-muted mb-0">
                    <li>Mô tả rõ triệu chứng, thời gian xuất hiện.</li>
                    <li>Không thay thế chẩn đoán trực tiếp tại bệnh viện.</li>
                    <li>Trong trường hợp khẩn cấp, hãy gọi 115 hoặc đến cơ sở gần nhất.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
