@extends('layouts.app')

@section('title', 'Liên hệ - Công Nguyễn')

@section('content')
<div class="container">
    <div class="row g-4">
        <div class="col-md-6">
            <h2 class="section-title fs-4 mb-2">Liên hệ với Công Nguyễn</h2>
            <p class="text-muted small mb-3">
                Nếu bạn có góp ý, câu hỏi hoặc cần hỗ trợ, hãy để lại thông tin bên dưới.
                Chúng tôi sẽ phản hồi trong thời gian sớm nhất.
            </p>
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body">
                    <h6 class="fw-semibold mb-2"><i class="bi bi-geo-alt text-primary me-1"></i> Địa chỉ</h6>
                    <p class="small mb-1">123 Nguyễn Trãi, Thanh Xuân, Hà Nội</p>
                    <h6 class="fw-semibold mt-3 mb-2"><i class="bi bi-telephone text-primary me-1"></i> Hotline</h6>
                    <p class="small mb-1">0901 234 567</p>
                    <h6 class="fw-semibold mt-3 mb-2"><i class="bi bi-envelope text-primary me-1"></i> Email</h6>
                    <p class="small mb-0">contact@công nguyễn.vn</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Gửi góp ý / câu hỏi</h6>
                    <form>
                        <div class="mb-2">
                            <label class="form-label small">Họ và tên</label>
                            <input type="text" class="form-control" placeholder="Nguyễn Văn A">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Email</label>
                            <input type="email" class="form-control" placeholder="email@domain.com">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Chủ đề</label>
                            <input type="text" class="form-control" placeholder="VD: Góp ý dịch vụ, hỏi về lịch khám...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Nội dung</label>
                            <textarea class="form-control" rows="4"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">
                            <i class="bi bi-send me-1"></i> Gửi thông tin
                        </button>
                        <div class="small text-muted mt-2">
                            <i class="bi bi-shield-check me-1"></i> Thông tin của bạn được bảo mật theo quy định.
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
