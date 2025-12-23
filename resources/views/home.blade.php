@extends('layouts.app')

@section('title', 'Đặt lịch khám bệnh, chăm sóc sức khỏe chủ động')

@section('content')

{{-- HERO --}}
<section class="mb-4">
    <div class="bc-hero">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="bc-hero-badge mb-2">
                    <i class="bi bi-stars"></i>
                    <span>Trợ lý đặt lịch khám thông minh</span>
                </div>
                <h1 class="fw-bold mb-2">
                    Nền tảng đặt lịch khám, <br class="d-none d-md-block">
                    chăm sóc sức khỏe <span class="text-primary">toàn diện</span>
                </h1>
                <p class="text-muted mb-3">
                    Tìm bác sĩ theo chuyên khoa, đặt lịch khám nhanh chóng, theo dõi lịch sử khám
                    ngay trên một nền tảng duy nhất.
                </p>

                <form action="{{ route('booking.search') }}" method="get" class="mb-3">
                    <div class="bc-search-box d-flex align-items-center">
                        <i class="bi bi-search me-2 text-muted"></i>
                        <input type="text" class="form-control border-0"
                               name="q"
                               placeholder="Nhập tên bác sĩ, chuyên khoa, triệu chứng...">
                        <button class="btn btn-primary rounded-pill ms-2">
                            Tìm lịch khám
                        </button>
                    </div>
                </form>

                <div class="d-flex flex-wrap gap-3 small text-muted">
                    <div><i class="bi bi-check-circle-fill text-success me-1"></i>Đặt lịch trong 30 giây</div>
                    <div><i class="bi bi-check-circle-fill text-success me-1"></i>Hơn 100+ bác sĩ tham gia</div>
                    <div><i class="bi bi-check-circle-fill text-success me-1"></i>Nhắc lịch khám tự động</div>
                </div>
            </div>

            <div class="col-lg-5 text-center">
                <img src="{{ asset('images/banner-cn.png') }}"
                     alt="Công Nguyễn Banner"
                     style="width: 260px; height: auto; object-fit: contain;"
                     class="rounded-4">
            </div>
        </div>
    </div>
</section>

{{-- TRỢ LÝ AI / TÍNH NĂNG --}}
<section class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="bc-section-title mb-0">Sản phẩm hỗ trợ bởi AI</h2>
        <span class="small text-muted">Gợi ý bác sĩ, chuyên khoa, gói khám phù hợp</span>
    </div>

    <div class="row g-3">
        {{-- 1. Trợ lý AI đặt lịch --}}
        <div class="col-md-3 col-6">
            <a href="{{ route('ai.assistant.booking') }}" class="text-decoration-none text-reset">
                <div class="bc-card-soft h-100 p-3">
                    <div class="bc-feature-icon mb-2"><i class="bi bi-robot"></i></div>
                    <h6 class="mb-1">Trợ lý AI đặt lịch</h6>
                    <p class="small text-muted mb-0">
                        Gợi ý bác sĩ &amp; thời gian khám phù hợp chỉ với vài câu hỏi.
                    </p>
                </div>
            </a>
        </div>

        {{-- 2. Khám tổng quát thông minh --}}
        <div class="col-md-3 col-6">
            <a href="{{ route('ai.smart.checkup') }}" class="text-decoration-none text-reset">
                <div class="bc-card-soft h-100 p-3">
                    <div class="bc-feature-icon mb-2"><i class="bi bi-heart-pulse"></i></div>
                    <h6 class="mb-1">Khám tổng quát thông minh</h6>
                    <p class="small text-muted mb-0">
                        Đề xuất gói khám sức khỏe định kỳ theo độ tuổi &amp; giới tính.
                    </p>
                </div>
            </a>
        </div>

        {{-- 3. Tư vấn trực tuyến --}}
        <div class="col-md-3 col-6">
            <a href="{{ route('ai.consult') }}" class="text-decoration-none text-reset">
                <div class="bc-card-soft h-100 p-3">
                    <div class="bc-feature-icon mb-2"><i class="bi bi-chat-dots"></i></div>
                    <h6 class="mb-1">Tư vấn trực tuyến</h6>
                    <p class="small text-muted mb-0">
                        Gửi câu hỏi sức khỏe, nhận phản hồi từ đội ngũ chăm sóc.
                    </p>
                </div>
            </a>
        </div>

        {{-- 4. Nhắc lịch & quản lý hồ sơ --}}
        <div class="col-md-3 col-6">
            <a href="{{ route('ai.reminder') }}" class="text-decoration-none text-reset">
                <div class="bc-card-soft h-100 p-3">
                    <div class="bc-feature-icon mb-2"><i class="bi bi-calendar-week"></i></div>
                    <h6 class="mb-1">Nhắc lịch &amp; quản lý hồ sơ</h6>
                    <p class="small text-muted mb-0">
                        Lưu trữ lịch sử khám, nhắc tái khám tự động trên ứng dụng.
                    </p>
                </div>
            </a>
        </div>
    </div>
</section>

{{-- DỊCH VỤ TOÀN DIỆN (Từ bảng departments) --}}
<section class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="bc-section-title mb-0">Dịch vụ toàn diện</h2>
        <a href="{{ route('booking') }}" class="small text-primary text-decoration-none">
            Xem tất cả lịch khám <i class="bi bi-arrow-right-short"></i>
        </a>
    </div>

    <div class="row g-3">
        @forelse($departments as $department)
            <div class="col-md-4 col-sm-6">
                <a href="{{ route('booking.byDepartment', $department->id) }}"
                   class="text-decoration-none text-reset">
                    <div class="bc-service-card h-100">
                        <div class="bc-service-icon">
                            <i class="bi bi-hospital"></i>
                        </div>
                        <div>
                            <div class="fw-semibold">{{ $department->name }}</div>
                            <div class="small text-muted">
                                {{ $department->short_description ?? 'Khám & tư vấn chuyên sâu.' }}
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <p class="text-muted">Chưa có dữ liệu chuyên khoa. Bạn nhớ tạo bảng <strong>departments</strong> nhé.</p>
        @endforelse
    </div>
</section>

{{-- BÁC SĨ NỔI BẬT --}}
<section class="mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="bc-section-title mb-0">Bác sĩ nổi bật</h2>
        <a href="{{ route('doctors.index') }}" class="small text-primary text-decoration-none">
            Xem tất cả bác sĩ <i class="bi bi-arrow-right-short"></i>
        </a>
    </div>

    <div class="row g-3">
        @forelse($featuredDoctors as $doctor)
            <div class="col-6 col-md-3">
                <div class="bc-card-soft bc-doctor-card h-100 p-2">
                    <div class="ratio ratio-1x1 mb-2">
                        <img src="{{ $doctor->avatar ?? 'https://dummyimage.com/400x400/e5f0ff/1d4ed8&text=Doctor' }}"
                             alt="{{ $doctor->name }}"
                             class="w-100 h-100 object-fit-cover">
                    </div>
                    <div class="px-1 pb-2">
                        <div class="fw-semibold small mb-1 text-truncate" title="{{ $doctor->name }}">
                            {{ $doctor->name }}
                        </div>
                        <div class="small text-muted mb-1">
                            {{ $doctor->speciality ?? 'Bác sĩ chuyên khoa' }}
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small text-secondary">
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $doctor->clinic_name ?? 'Phòng khám đa khoa' }}
                            </span>
                            <a href="{{ route('doctors.show', $doctor->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                Đặt lịch
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Chưa có dữ liệu bác sĩ. Nhớ insert dữ liệu vào bảng <strong>doctors</strong> nhé.</p>
        @endforelse
    </div>
</section>

@endsection
