@extends('layouts.app')

@section('title', 'Quản lý lịch khám')

@section('content')
<h3 class="mb-3">Quản lý lịch khám</h3>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@php
    $statusMap = [
        'pending'   => ['Chờ xác nhận', 'secondary'],
        'confirmed' => ['Đã xác nhận', 'primary'],
        'completed' => ['Đã khám', 'success'],
        'cancelled' => ['Đã hủy', 'danger'],
    ];
@endphp

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-sm align-middle">
            <thead>
            <tr>
                <th>#</th>
                <th>Ngày giờ</th>
                <th>Bệnh nhân</th>
                <th>Bác sĩ</th>
                <th>Trạng thái</th>
                <th>Hồ sơ khám</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($appointments as $a)
                @php
                    [$statusText, $statusColor] = $statusMap[$a->status] ?? ['Không rõ', 'secondary'];
                @endphp
                <tr>
                    <td>{{ $a->id }}</td>
                    <td>
                        {{ $a->appointment_date->format('d/m/Y') }}<br>
                        <span class="text-muted small">
                            {{ \Carbon\Carbon::parse($a->appointment_time)->format('H:i') }}
                        </span>
                    </td>
                    <td>
                        {{ $a->patient_name }}<br>
                        <span class="small text-muted">{{ $a->patient_phone }}</span>
                    </td>
                    <td>
                        {{ optional($a->doctor)->name ?? 'N/A' }}<br>
                        <span class="small text-muted">
                            {{ optional(optional($a->doctor)->department)->name }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $statusColor }}">{{ $statusText }}</span>
                    </td>
                    <td>
                        @if($a->medicalRecord)
                            <span class="badge bg-success-subtle text-success border border-success">
                                Đã có
                            </span>
                        @else
                            <span class="badge bg-light text-muted border">Chưa có</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.appointments.show', $a->id) }}"
                           class="btn btn-sm btn-outline-secondary">
                            Xem
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        Chưa có lịch khám nào.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="mt-2">
            {{ $appointments->links() }}
        </div>
    </div>
</div>
@endsection
