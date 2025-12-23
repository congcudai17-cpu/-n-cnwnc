@extends('layouts.app')

@section('title', 'Cập nhật hồ sơ khám')

@section('content')
<h3 class="mb-3">Cập nhật hồ sơ khám</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="mb-2">Thông tin lịch khám</h5>
                <p class="mb-1"><strong>Mã lịch:</strong> #{{ $appointment->id }}</p>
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
                <p class="mb-1 fw-semibold">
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
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="mb-3">Nhập thông tin hồ sơ khám</h5>

                <form method="POST"
                      action="{{ route('admin.appointments.record.update', $appointment->id) }}"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Chẩn đoán</label>
                        <textarea name="diagnosis" rows="3" class="form-control">{{ old('diagnosis', optional($record)->diagnosis) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ghi chú bác sĩ</label>
                        <textarea name="notes" rows="3" class="form-control">{{ old('notes', optional($record)->notes) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Đơn thuốc</label>
                        <textarea name="prescription" rows="3" class="form-control">{{ old('prescription', optional($record)->prescription) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ngày tái khám</label>
                        <input type="date"
                               name="follow_up_date"
                               class="form-control"
                               value="{{ old('follow_up_date', optional($record->follow_up_date ?? null)->format('Y-m-d')) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trạng thái lịch khám</label>
                        @php
                            $status = old('status', $appointment->status);
                        @endphp
                        <select name="status" class="form-select">
                            <option value="pending"   {{ $status == 'pending' ? 'selected' : '' }}>Chờ xác nhận</option>
                            <option value="confirmed" {{ $status == 'confirmed' ? 'selected' : '' }}>Đã xác nhận</option>
                            <option value="completed" {{ $status == 'completed' ? 'selected' : '' }}>Đã khám</option>
                            <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">File kết quả xét nghiệm / hồ sơ thêm (PDF, ảnh, ...)</label>
                        <input type="file" name="attachment" class="form-control">

                        @if(optional($record)->attachment)
                            <div class="form-text mt-1">
                                File hiện tại:
                                <a href="{{ asset('storage/'.$record->attachment) }}" target="_blank">
                                    Xem / tải xuống
                                </a>
                            </div>
                        @endif
                    </div>

                    <button class="btn btn-primary">Lưu hồ sơ khám</button>
                    <a href="{{ route('admin.appointments.show', $appointment->id) }}"
                       class="btn btn-outline-secondary ms-2">
                        Hủy
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
