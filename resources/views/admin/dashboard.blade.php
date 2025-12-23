@extends('layouts.app')

@section('title', 'Quản trị - Dashboard')

@section('content')
<h3 class="mb-3">Dashboard quản trị</h3>
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card shadow-sm">
      <div class="card-body text-center">
        <div class="text-muted">Tổng lịch hẹn</div>
        <div class="fs-4 fw-bold">{{ $appointmentsCount }}</div>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm">
      <div class="card-body text-center">
        <div class="text-muted">Tổng bác sĩ</div>
        <div class="fs-4 fw-bold">{{ $doctorsCount }}</div>
      </div>
    </div>
  </div>
</div>

<h5>Lịch hẹn mới nhất</h5>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead><tr><th>ID</th><th>Bệnh nhân</th><th>Bác sĩ</th><th>Ngày</th><th>Giờ</th><th>Trạng thái</th></tr></thead>
      <tbody>
        @foreach($latestAppointments as $apt)
          <tr>
            <td>{{ $apt->id }}</td>
            <td>{{ $apt->patient_name }}</td>
            <td>{{ optional($apt->doctor)->name }}</td>
            <td>{{ $apt->appointment_date }}</td>
            <td>{{ $apt->appointment_time }}</td>
            <td>{{ $apt->status }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
