@extends('layouts.app')

@section('title', 'Lịch khám của tôi')

@section('content')
<h3 class="mb-3">Lịch khám của tôi</h3>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($appointments->isEmpty())
    <div class="alert alert-info">
        Bạn chưa có lịch khám nào.
    </div>
@else
    @php
        $statusMap = [
            'pending'   => ['Chờ xác nhận', 'secondary'],
            'confirmed' => ['Đã xác nhận', 'primary'],
            'completed' => ['Đã khám', 'success'],
            'cancelled' => ['Đã hủy', 'danger'],
        ];
    @endphp

    <div class="list-group">
        @foreach($appointments as $a)
            @php
                [$statusText, $statusColor] = $statusMap[$a->status] ?? ['Không rõ', 'secondary'];
                $record = $a->medicalRecord;
            @endphp

            <div class="list-group-item list-group-item-action mb-2 shadow-sm">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-semibold">
                            {{ $a->appointment_date->format('d/m/Y') }}
                            lúc {{ \Carbon\Carbon::parse($a->appointment_time)->format('H:i') }}
                        </div>
                        <div class="small text-muted">
                            Bệnh nhân: {{ $a->patient_name }} –
                            Bác sĩ: {{ $a->doctor->name ?? 'N/A' }}
                            @if(optional($a->doctor->department)->name)
                                ({{ $a->doctor->department->name }})
                            @endif
                        </div>
                        @if($record)
                            <div class="small mt-1">
                                <span class="badge bg-success-subtle text-success border border-success">
                                    Đã có hồ sơ khám
                                </span>
                                @if($record->follow_up_date)
                                    <span class="badge bg-info-subtle text-info border border-info ms-1">
                                        Tái khám: {{ $record->follow_up_date->format('d/m/Y') }}
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="text-end">
                        <span class="badge bg-{{ $statusColor }} mb-2">
                            {{ $statusText }}
                        </span>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('appointments.show', $a->id) }}"
                               class="btn btn-sm btn-outline-secondary">
                                Chi tiết
                            </a>

                            @if($record)
                                <a href="{{ route('appointments.record', $a->id) }}"
                                   class="btn btn-sm btn-primary">
                                    Xem hồ sơ khám
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
