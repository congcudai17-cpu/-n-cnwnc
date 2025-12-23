@extends('layouts.app')
@section('content')
<h4 class='mb-3'>L?ch c?a tôi</h4>
@if(session('ok'))<div class='alert alert-success'>{{session('ok')}}</div>@endif
<div class='card shadow-sm'><div class='table-responsive'>
<table class='table mb-0'>
<thead><tr><th>Bác si</th><th>Ngày</th><th>Gi?</th><th>Tr?ng thái</th></tr></thead>
<tbody>
@foreach( as )
<tr><td>{{->doctor->user->name}}</td><td>{{->date}}</td><td>{{substr(->start_time,0,5)}}</td><td><span class='badge text-bg-secondary'>{{->status}}</span></td></tr>
@endforeach
</tbody></table></div></div>
@endsection
