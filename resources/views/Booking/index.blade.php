@extends('layouts.app')

@section('title', 'Đặt lịch khám – Công Nguyễn')

@section('content')
<div class="container">

    {{-- HEADER PAGE --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="bc-section-title mb-0">
            <i class="bi bi-calendar-check me-2 text-primary"></i>
            Đặt lịch khám
        </h2>
        <span class="small text-muted">
            Chọn bác sĩ hoặc lọc theo chuyên khoa bên trái
        </span>
    </div>

    <div class="row g-4">

        {{-- LEFT SIDEBAR: FILTER BY DEPARTMENT --}}
        <div class="col-lg-3">
            <div class="bc-card-soft p-3">
                <h6 class="fw-semibold mb-2">Lọc theo chuyên khoa</h6>

                <ul class="list-group list-group-flush">
                    @forelse($departments as $department)
                        <a href="{{ route('booking.byDepartment', $department->id) }}"
                           class="list-group-item list-group-item-action">
                            <i class="bi bi-hospital me-2 text-primary"></i>
                            {{ $department->name }}
                        </a>
                    @empty
                        <li class="list-group-item text-muted small">
                            Chưa có chuyên khoa nào.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- RIGHT CONTENT: DOCTOR LIST --}}
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-semibold mb-0">
                    <i class="bi bi-people-fill text-primary me-2"></i>
                    Danh sách bác sĩ
                </h5>
            </div>

            <div class="row g-3">

                @forelse($doctors as $doctor)
                    <div class="col-md-4 col-sm-6">
                        <div class="bc-card-soft p-2 h-100">
                            <div class="ratio ratio-1x1 mb-2">
                                <img src="{{ $doctor->avatar ?? 'https://dummyimage.com/400x400/e5f0ff/1d4ed8&text=Doctor' }}"
                                     alt="{{ $doctor->name }}"
                                     class="w-100 h-100 object-fit-cover rounded-4">
                            </div>

                            <div class="px-1 pb-2">
                                <div class="fw-semibold text-truncate" title="{{ $doctor->name }}">
                                    {{ $doctor->name }}
                                </div>
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-award me-1"></i>
                                    {{ $doctor->speciality ?? 'Bác sĩ chuyên khoa' }}
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="small text-secondary">
                                        <i class="bi bi-geo-alt me-1"></i>
                                        {{ $doctor->clinic_name ?? 'Phòng khám đa khoa' }}
                                    </span>

                                    <a href="{{ route('doctors.show', $doctor->id) }}"
                                       class="btn btn-sm btn-primary rounded-pill px-3">
                                        Đặt lịch
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                @empty
                    <div class="text-muted">
                        Không tìm thấy bác sĩ phù hợp.
                    </div>
                @endforelse

            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $doctors->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
