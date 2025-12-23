@extends('layouts.app')
@section('content')
<div class='p-4 p-md-5 bg-white rounded-3 shadow-sm mb-4'>
  <h1 class='display-6'>Ð?t l?ch khám tr?c tuy?n</h1>
  <p class='lead text-muted'>Ch?n chuyên khoa, xem l?ch tr?ng và d?t l?ch trong vài giây.</p>
  <a class='btn btn-primary' href='/doctors'>Xem bác si</a>
</div>
<h5 class='mb-2'>Chuyên khoa</h5>
<div class='row g-3 mb-4'>
@foreach( as )
  <div class='col-6 col-md-3'>
    <a class='text-decoration-none' href='/doctors?specialty_id={{->id}}'>
      <div class='card h-100 shadow-sm'><div class='card-body'><div class='fw-semibold'>{{->name}}</div></div></div>
    </a>
  </div>
@endforeach
</div>
<h5 class='mb-2'>Bác si n?i b?t</h5>
<div class='row g-3'>
@foreach( as )
  <div class='col-md-4'><div class='card shadow-sm h-100'><div class='card-body'>
    <div class='fw-semibold'>{{->user->name}}</div><div class='text-muted small'>{{->specialty->name}}</div>
    <a class='btn btn-sm btn-primary mt-3' href='/doctors/{{->id}}'>Ð?t l?ch</a>
  </div></div></div>
@endforeach
</div>
@endsection
