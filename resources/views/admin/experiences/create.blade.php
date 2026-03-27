@extends('layouts.app')
@section('content')
<div class="container"><h4>Add Experience - {{ $employee->name }}</h4>
<form method="POST" action="{{ route('admin.employees.experiences.store', $employee) }}">@csrf
<div class="mb-3"><label>Company</label><input name="company" class="form-control" required></div>
<div class="mb-3"><label>Position</label><input name="position" class="form-control" required></div>
<div class="mb-3"><label>Start Date</label><input name="start_date" type="date" class="form-control" required></div>
<div class="mb-3"><label>End Date</label><input name="end_date" type="date" class="form-control"></div>
<button class="btn btn-primary">Save</button>
</form></div>
@endsection
