@extends('layouts.app')

@section('title', 'Tìm kiếm bác sĩ')

@section('content')
    <h3 class="mb-3">Kết quả tìm kiếm bác sĩ</h3>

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
            <p class="text-muted">Không tìm thấy bác sĩ phù hợp.</p>
        @endforelse
    </div>
@endsection
