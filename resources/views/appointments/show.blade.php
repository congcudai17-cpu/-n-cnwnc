@extends('layouts.app')

@section('title', 'Chi tiết lịch khám')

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
    $doctor = $appointment->doctor;
    $record = $appointment->medicalRecord;
@endphp

<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <div>
                <div class="fw-semibold">
                    {{ $appointment->appointment_date->format('d/m/Y') }}
                    – {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                </div>
                <div class="small text-muted">
                    Bệnh nhân: {{ $appointment->patient_name }}<br>
                    SĐT: {{ $appointment->patient_phone }}<br>
                    Email: {{ $appointment->patient_email ?? 'Không có' }}
                </div>
            </div>
            <div class="text-end">
                <span class="badge bg-{{ $statusColor }} mb-2">
                    {{ $statusText }}
                </span>
                <div class="small text-muted">
                    Mã lịch: #{{ $appointment->id }}
                </div>
            </div>
        </div>

        <hr>

        <h5>Bác sĩ phụ trách</h5>
        @if($doctor)
            <p class="mb-1 fw-semibold">
                {{ $doctor->name }}
            </p>
            <p class="small mb-1">
                {{ $doctor->position }}
                @if(optional($doctor->department)->name)
                    – {{ $doctor->department->name }}
                @endif
            </p>
            <p class="small text-muted mb-2">
                {{ $doctor->clinic_name }}
            </p>
        @else
            <p class="text-muted">Thông tin bác sĩ không khả dụng.</p>
        @endif

        <hr>

        <h5>Ghi chú khi đặt lịch</h5>
        <p>{{ $appointment->note ?: 'Không có ghi chú.' }}</p>

        @if($record)
            <hr>
            <h5>Kết quả khám</h5>
            <p class="mb-1"><strong>Chẩn đoán:</strong> {{ $record->diagnosis ?: 'Chưa cập nhật' }}</p>
            <p class="mb-1"><strong>Ghi chú bác sĩ:</strong> {{ $record->notes ?: 'Chưa cập nhật' }}</p>
            <p class="mb-1"><strong>Đơn thuốc:</strong> {{ $record->prescription ?: 'Chưa cập nhật' }}</p>

            @if($record->follow_up_date)
                <p class="mb-1">
                    <strong>Ngày tái khám:</strong>
                    {{ $record->follow_up_date->format('d/m/Y') }}
                </p>
            @endif

            @if($record->attachment)
                <p class="mb-1">
                    <strong>Kết quả xét nghiệm / file đính kèm:</strong>
                    <a href="{{ asset('storage/'.$record->attachment) }}" target="_blank">
                        Tải xuống / xem file
                    </a>
                </p>
            @endif

            <a href="{{ route('appointments.record', $appointment->id) }}"
               class="btn btn-primary mt-2">
                Xem hồ sơ khám chi tiết
            </a>
        @else
            <div class="alert alert-info mt-3">
                Hồ sơ khám cho lịch này chưa được cập nhật.
            </div>
        @endif

        <a href="{{ route('appointments.my') }}" class="btn btn-outline-secondary mt-3">
            ← Quay lại danh sách lịch khám
        </a>
    </div>
</div>
@endsection
