@extends('layouts.app')

@section('title', 'Chi tiết lịch khám (Admin)')

@section('content')
<h3 class="mb-3">Chi tiết lịch khám</h3>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@php
    $statusMap = [
        'pending'   => ['Chờ xác nhận', 'secondary'],
        'confirmed' => ['Đã xác nhận', 'primary'],
        'completed' => ['Đã khám', 'success'],
        'cancelled' => ['Đã hủy', 'danger'],
    ];
    [$statusText, $statusColor] = $statusMap[$appointment->status] ?? ['Không rõ', 'secondary'];
    $record = $appointment->medicalRecord;
@endphp

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <div>
                <p class="mb-1">
                    <strong>Ngày giờ:</strong>
                    {{ $appointment->appointment_date->format('d/m/Y') }}
                    – {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                </p>
                <p class="mb-1"><strong>Bệnh nhân:</strong> {{ $appointment->patient_name }}</p>
                <p class="mb-1"><strong>SĐT:</strong> {{ $appointment->patient_phone }}</p>
                <p class="mb-1"><strong>Email:</strong> {{ $appointment->patient_email ?? 'Không có' }}</p>
            </div>
            <div class="text-end">
                <span class="badge bg-{{ $statusColor }} mb-2">{{ $statusText }}</span>
                <p class="small mb-0">Mã lịch: #{{ $appointment->id }}</p>
            </div>
        </div>

        <hr>

        <h5 class="mb-2">Bác sĩ phụ trách</h5>
        <p class="mb-1">
            {{ optional($appointment->doctor)->name ?? 'N/A' }}
        </p>
        <p class="small mb-1">
            {{ optional($appointment->doctor)->position }}
            @if(optional(optional($appointment->doctor)->department)->name)
                – {{ optional(optional($appointment->doctor)->department)->name }}
            @endif
        </p>
        <p class="small text-muted mb-0">
            {{ optional($appointment->doctor)->clinic_name }}
        </p>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h5>Ghi chú khi đặt lịch</h5>
        <p>{{ $appointment->note ?: 'Không có ghi chú.' }}</p>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-1">Hồ sơ khám</h5>
            @if($record)
                <div class="small text-muted">
                    Đã cập nhật lần cuối: {{ $record->updated_at->format('d/m/Y H:i') }}
                </div>
            @else
                <div class="text-muted small">Chưa có hồ sơ khám.</div>
            @endif
        </div>
        <a href="{{ route('admin.appointments.record.edit', $appointment->id) }}"
           class="btn btn-primary">
            Nhập / sửa hồ sơ khám
        </a>
    </div>
</div>

<a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">
    ← Quay lại danh sách lịch khám
</a>
@endsection
