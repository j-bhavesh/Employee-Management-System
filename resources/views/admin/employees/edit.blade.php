@extends('layouts.app')
@section('content')
<div class="container"><h4>Edit Employee</h4>
<form method="POST" action="{{ route('admin.employees.update', $employee) }}">@csrf @method('PUT')
<div class="mb-3"><label>Name</label><input name="name" value="{{ old('name', $employee->name) }}" class="form-control" required></div>
<div class="mb-3"><label>Email</label><input name="email" type="email" value="{{ old('email', $employee->email) }}" class="form-control" required></div>
<div class="mb-3"><label>Designation</label><input name="designation" value="{{ old('designation', optional($employee->profile)->designation) }}" class="form-control"></div>
<div class="mb-3"><label>Joining Date</label><input name="joining_date" type="date" value="{{ old('joining_date', optional($employee->profile)->joining_date?->format('Y-m-d')) }}" class="form-control"></div>
<button class="btn btn-primary">Update</button>
</form></div>
@endsection
