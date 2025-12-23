@extends('layouts.app')

@section('title', 'Đặt lịch khám')

@section('content')
<h3 class="mb-3">Đặt lịch khám</h3>

{{-- Hiển thị lỗi validate --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-body">
        <form method="post" action="{{ route('appointments.store') }}">
          @csrf

          {{-- BÁC SĨ --}}
          <div class="mb-3">
            <label class="form-label">Chọn bác sĩ</label>
            <select name="doctor_id" class="form-select" required>
              <option value="">-- Chọn bác sĩ --</option>
              @foreach($doctors as $d)
                <option value="{{ $d->id }}"
                  @if( (old('doctor_id') == $d->id) || (isset($doctor) && $doctor->id == $d->id) ) selected @endif>
                  {{ $d->name }} @if($d->department) ({{ $d->department->name }}) @endif
                </option>
              @endforeach
            </select>
          </div>

          {{-- THÔNG TIN BỆNH NHÂN --}}
          <div class="mb-3">
            <label class="form-label">Họ và tên bệnh nhân</label>
            <input type="text"
                   name="patient_name"
                   class="form-control"
                   value="{{ old('patient_name') }}"
                   required>
          </div>

          <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text"
                   name="patient_phone"
                   class="form-control"
                   value="{{ old('patient_phone') }}"
                   required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email (nếu có)</label>
            <input type="email"
                   name="patient_email"
                   class="form-control"
                   value="{{ old('patient_email') }}">
          </div>

          {{-- NGÀY & GIỜ KHÁM --}}
          <div class="row mb-3">
            <div class="col-md-6">
              <label class="form-label">Ngày khám</label>
              <input type="date"
                     name="appointment_date"
                     class="form-control"
                     value="{{ old('appointment_date', request('date', now()->toDateString())) }}"
                     required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Giờ khám</label>

              @php
                  $slots = $availableSlots ?? [];
              @endphp

              @if(!empty($slots))
                  {{-- Nếu đã tính được slot 12 phút từ controller --}}
                  <select name="appointment_time" class="form-select" required>
                      <option value="">-- Chọn ca khám (12 phút) --</option>
                      @foreach($slots as $slot)
                          <option value="{{ $slot }}"
                            {{ old('appointment_time') == $slot ? 'selected' : '' }}>
                              {{ $slot }}
                          </option>
                      @endforeach
                  </select>
                  <div class="form-text">
                      Mỗi ca kéo dài 12 phút, tối đa 5 bệnh nhân/giờ.  
                      Danh sách trên là các ca còn trống trong ngày này.
                  </div>
              @else
                  {{-- Trường hợp chưa chọn bác sĩ / không có slot: cho nhập tay như cũ --}}
                  <input type="time"
                         name="appointment_time"
                         class="form-control"
                         value="{{ old('appointment_time') }}"
                         required>
                  <div class="form-text">
                      Hãy chọn giờ khám. Khi chọn bác sĩ từ trang danh sách, hệ thống sẽ gợi ý các ca 12 phút tự động.
                  </div>
              @endif
            </div>
          </div>

          {{-- GHI CHÚ --}}
          <div class="mb-3">
            <label class="form-label">Ghi chú</label>
            <textarea name="note" class="form-control" rows="3">{{ old('note') }}</textarea>
          </div>

          <button class="btn btn-success w-100">Xác nhận đặt lịch</button>
        </form>
      </div>
    </div>
  </div>

  {{-- CỘT HƯỚNG DẪN + SLOT TRỐNG --}}
  <div class="col-md-5">
    <div class="card shadow-sm mb-3">
      <div class="card-body">
        <h5>Hướng dẫn</h5>
        <ul class="small mb-0">
          <li>Chọn bác sĩ / chuyên khoa phù hợp trước khi đặt lịch.</li>
          <li>Mỗi ca khám kéo dài khoảng <strong>12 phút</strong>, mỗi giờ tối đa <strong>5 bệnh nhân</strong>.</li>
          <li>Nhập chính xác số điện thoại để phòng khám liên hệ xác nhận.</li>
          <li>Bạn sẽ nhận cuộc gọi / tin nhắn xác nhận lịch khám trước khi đến.</li>
        </ul>
      </div>
    </div>

      @if(!empty($availableSlots ?? []) && isset($doctor))
      <div class="card shadow-sm">
        <div class="card-body">
          <h6 class="mb-2">
            Các ca khám còn trống hôm nay<br>
            <small class="text-muted">
              Bác sĩ: {{ $doctor->name }}
            </small>
          </h6>
          <div class="d-flex flex-wrap gap-2">
            @foreach($availableSlots as $slot)
              <span class="badge bg-light text-dark border">{{ $slot }}</span>
            @endforeach
          </div>
        </div>
      </div>
      @endif
  </div>
</div>
@endsection
