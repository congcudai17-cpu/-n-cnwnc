@extends('layouts.app')

@section('title', 'Bác sĩ chuyên khoa ' . $department->name)

@section('content')
    <h3 class="mb-3">Bác sĩ chuyên khoa {{ $department->name }}</h3>

    <div class="row g-3">
        @forelse($doctors as $doctor)
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $doctor->name }}</h5>
                        <p class="card-text text-muted">{{ $doctor->specialty }}</p>
                        <a href="{{ route('appointments.create', $doctor->id) }}" class="btn btn-primary btn-sm">
                            Đặt lịch khám
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Chưa có bác sĩ nào cho chuyên khoa này.</p>
        @endforelse
    </div>
@endsection
