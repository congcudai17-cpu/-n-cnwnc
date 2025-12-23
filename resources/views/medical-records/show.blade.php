@extends('layouts.app')

@section('title', 'Hồ sơ khám bệnh')

@section('content')
<h3 class="mb-3">Hồ sơ khám bệnh</h3>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@php
    $appointment = $appointment; // từ controller
    $record      = $record;
    $doctor      = $appointment->doctor;
@endphp

<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="mb-2">Thông tin lịch khám</h5>
                <p class="mb-1">
                    <strong>Ngày giờ:</strong>
                    {{ $appointment->appointment_date->format('d/m/Y') }}
                    – {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}
                </p>
                <p class="mb-1"><strong>Bệnh nhân:</strong> {{ $appointment->patient_name }}</p>
                <p class="mb-1"><strong>SĐT:</strong> {{ $appointment->patient_phone }}</p>
                <p class="mb-1"><strong>Email:</strong> {{ $appointment->patient_email ?? 'Không có' }}</p>

                <hr>

                <h6>Bác sĩ phụ trách</h6>
                @if($doctor)
                    <p class="mb-1 fw-semibold">{{ $doctor->name }}</p>
                    <p class="small mb-1">
                        {{ $doctor->position }}
                        @if(optional($doctor->department)->name)
                            – {{ $doctor->department->name }}
                        @endif
                    </p>
                    <p class="small text-muted mb-0">
                        {{ $doctor->clinic_name }}
                    </p>
                @else
                    <p class="text-muted">Thông tin bác sĩ không khả dụng.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="mb-3">Chi tiết hồ sơ khám</h5>

                <p><strong>Chẩn đoán:</strong><br>
                    {{ $record->diagnosis ?: 'Chưa cập nhật' }}
                </p>

                <p><strong>Ghi chú bác sĩ:</strong><br>
                    {{ $record->notes ?: 'Chưa cập nhật' }}
                </p>

                <p><strong>Đơn thuốc:</strong><br>
                    {{ $record->prescription ?: 'Chưa cập nhật' }}
                </p>

                <p>
                    <strong>Ngày tái khám:</strong><br>
                    {{ $record->follow_up_date ? $record->follow_up_date->format('d/m/Y') : 'Chưa hẹn tái khám' }}
                </p>

                <p>
                    <strong>Kết quả xét nghiệm / File đính kèm:</strong><br>
                    @if($record->attachment)
                        <a href="{{ asset('storage/'.$record->attachment) }}" target="_blank">
                            Tải xuống / xem file
                        </a>
                    @else
                        Chưa có file đính kèm.
                    @endif
                </p>

                <a href="{{ route('appointments.show', $appointment->id) }}"
                   class="btn btn-outline-secondary">
                    ← Quay lại chi tiết lịch khám
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
