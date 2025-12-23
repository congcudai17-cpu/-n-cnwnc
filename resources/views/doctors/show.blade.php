@extends('layouts.app')

@section('title', $doctor->name)

@section('content')

@php
    // Ảnh mặc định – bác sĩ thật, áo blouse chuyên nghiệp
    $defaultAvatar = 'https://images.pexels.com/photos/8460095/pexels-photo-8460095.jpeg?auto=compress&cs=tinysrgb&w=400';

    // Dùng avatar trong DB, nếu trống → dùng ảnh bác sĩ thật
    $avatar = $doctor->avatar ?: $defaultAvatar;
@endphp

<div class="row g-4">

    {{-- CỘT ẢNH --}}
    <div class="col-md-4">
        <div class="card shadow-sm p-2">
            <div class="ratio ratio-1x1 rounded-4 overflow-hidden">
                <img src="{{ $avatar }}"
                     class="w-100 h-100 object-fit-cover"
                     alt="{{ $doctor->name }}">
            </div>
        </div>
    </div>

    {{-- CỘT THÔNG TIN --}}
    <div class="col-md-8">

        <h2 class="fw-bold">{{ $doctor->name }}</h2>

        {{-- Chức vụ + chuyên khoa --}}
        <p class="text-muted small mb-2">
            <i class="bi bi-person-badge me-1"></i> {{ $doctor->position ?? 'Bác sĩ chuyên khoa' }}
            <br>
            <i class="bi bi-hospital me-1"></i> {{ $doctor->department->name ?? 'Phòng khám đa khoa' }}
        </p>

        {{-- Rating + Kinh nghiệm --}}
        <div class="d-flex align-items-center gap-3 mb-3">
            <span class="badge bg-warning text-dark px-3 py-2">
                ⭐ {{ $doctor->rating ?? '4.8' }}/5
            </span>

            <span class="badge bg-primary px-3 py-2">
                <i class="bi bi-clock-history"></i>
                {{ $doctor->experience_years ?? '3+' }} năm kinh nghiệm
            </span>
        </div>

        {{-- MÔ TẢ --}}
        <h5 class="fw-semibold mt-3">Giới thiệu bác sĩ</h5>
        <p class="text-secondary" style="line-height: 1.6;">
            {{ $doctor->description }}
        </p>

        {{-- LỊCH LÀM VIỆC --}}
        @if(!empty($doctor->work_days) || !empty($doctor->work_time))
            <h5 class="fw-semibold mt-3">Lịch làm việc</h5>
            <p class="mb-1">
                <i class="bi bi-calendar-week text-primary"></i>
                {{ $doctor->work_days ?? 'Thứ 2 – Thứ 6' }}
            </p>
            <p>
                <i class="bi bi-clock text-primary"></i>
                {{ $doctor->work_time ?? '08:00 – 17:00' }}
            </p>
        @endif

        {{-- NÚT ĐẶT LỊCH --}}
        <a href="{{ route('appointments.create', $doctor->id) }}"
           class="btn btn-success btn-lg mt-3 px-4">
            <i class="bi bi-calendar-check me-1"></i>
            Đặt lịch khám với bác sĩ
        </a>
    </div>
</div>

@endsection
