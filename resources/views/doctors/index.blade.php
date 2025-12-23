@extends('layouts.app')

@section('title', 'Danh sách bác sĩ – Công Nguyễn')

@section('content')
<div class="container">

    {{-- TIÊU ĐỀ + MÔ TẢ NGẮN --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="bc-section-title mb-1">Danh sách bác sĩ</h2>
            <p class="text-muted small mb-0">
                Chọn bác sĩ phù hợp theo chuyên khoa, kinh nghiệm và vị trí làm việc.
            </p>
        </div>
    </div>

    {{-- THANH TÌM KIẾM / LỌC --}}
    <form method="get" action="{{ route('doctors.index') }}" class="mb-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       class="form-control"
                       placeholder="Tìm theo tên bác sĩ…">
            </div>

            <div class="col-md-3">
                <select name="department_id" class="form-select">
                    <option value="">-- Tất cả chuyên khoa --</option>
                    @foreach($departments ?? [] as $department)
                        <option value="{{ $department->id }}"
                                {{ request('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="">Sắp xếp</option>
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Tên A → Z</option>
                    <option value="experience" {{ request('sort') == 'experience' ? 'selected' : '' }}>Kinh nghiệm cao</option>
                </select>
            </div>

            <div class="col-md-2 d-grid">
                <button class="btn btn-primary">Lọc</button>
            </div>
        </div>
    </form>

    {{-- DANH SÁCH BÁC SĨ --}}
    <div class="row g-3">
        @forelse($doctors as $doctor)
            <div class="col-md-4 col-sm-6">
                <div class="bc-card-soft bc-doctor-card h-100 p-3 d-flex flex-column">
                    {{-- ẢNH BÁC SĨ --}}
                    @php
                        // Luôn ưu tiên avatar trong DB, nếu trống thì dùng 1 ảnh bác sĩ thật mặc định
                        $avatar = $doctor->avatar ?: 'https://images.pexels.com/photos/3714743/pexels-photo-3714743.jpeg?auto=compress&cs=tinysrgb&w=400';
                    @endphp
                    <div class="ratio ratio-1x1 mb-2">
                        <img src="{{ $avatar }}"
                             alt="{{ $doctor->name }}"
                             class="w-100 h-100 object-fit-cover rounded-4">
                    </div>

                    {{-- THÔNG TIN CHÍNH --}}
                    <div class="flex-grow-1">
                        <div class="fw-semibold mb-1 text-truncate" title="{{ $doctor->name }}">
                            {{ $doctor->name }}
                        </div>

                        <div class="small text-muted mb-1">
                            <i class="bi bi-award me-1 text-primary"></i>
                            {{ $doctor->speciality ?? 'Bác sĩ chuyên khoa' }}
                        </div>

                        @if(!empty($doctor->department_name))
                            <div class="small text-muted mb-1">
                                <i class="bi bi-hospital me-1 text-primary"></i>
                                {{ $doctor->department_name }}
                            </div>
                        @endif

                        <div class="d-flex align-items-center gap-2 small mb-1">
                            <span class="badge bg-light text-secondary border">
                                <i class="bi bi-clock-history me-1"></i>
                                {{ $doctor->experience_years ??  '3+' }} năm kinh nghiệm
                            </span>
                            <span class="badge bg-light text-secondary border">
                                <i class="bi bi-star-fill text-warning me-1"></i>
                                {{ $doctor->rating ?? '4.8' }}/5
                            </span>
                        </div>

                        <div class="small text-secondary">
                            <i class="bi bi-geo-alt me-1"></i>
                            {{ $doctor->clinic_name ?? 'Phòng khám đa khoa' }}
                        </div>
                    </div>

                    {{-- HÀNH ĐỘNG --}}
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <a href="{{ route('doctors.show', $doctor->id) }}"
                           class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            Xem chi tiết
                        </a>
                        <a href="{{ route('appointments.create', ['doctor' => $doctor->id]) }}"
                           class="btn btn-sm btn-primary rounded-pill px-3">
                            Đặt lịch
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="bc-card-soft p-4 text-center text-muted">
                    <i class="bi bi-emoji-neutral mb-2" style="font-size: 32px;"></i>
                    <p class="mb-1">Hiện chưa có bác sĩ nào trong hệ thống.</p>
                    <p class="small mb-0">Bạn cần thêm dữ liệu vào bảng <strong>doctors</strong> trong database.</p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- PHÂN TRANG --}}
    @if(method_exists($doctors, 'links'))
        <div class="mt-3">
            {{ $doctors->links() }}
        </div>
    @endif

</div>
@endsection
