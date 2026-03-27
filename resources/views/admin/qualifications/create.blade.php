@extends('layouts.app')
@section('content')
<div class="container"><h4>Add Qualification - {{ $employee->name }}</h4>
<form method="POST" action="{{ route('admin.employees.qualifications.store', $employee) }}">@csrf
<div class="mb-3"><label>Title</label><input name="title" class="form-control" required></div>
<div class="mb-3"><label>Institute</label><input name="institute" class="form-control" required></div>
<div class="mb-3"><label>Passing Year</label><input name="passing_year" type="number" class="form-control" min="1950" max="{{ date('Y') }}" required></div>
<button class="btn btn-primary">Save</button>
</form></div>
@endsection
