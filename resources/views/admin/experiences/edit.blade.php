@extends('layouts.app')
@section('content')
<div class="container"><h4>Edit Experience - {{ $employee->name }}</h4>
<form method="POST" action="{{ route('admin.employees.experiences.update', [$employee, $experience]) }}">@csrf @method('PUT')
<div class="mb-3"><label>Company</label><input name="company" value="{{ old('company', $experience->company) }}" class="form-control" required></div>
<div class="mb-3"><label>Position</label><input name="position" value="{{ old('position', $experience->position) }}" class="form-control" required></div>
<div class="mb-3"><label>Start Date</label><input name="start_date" type="date" value="{{ old('start_date', $experience->start_date->format('Y-m-d')) }}" class="form-control" required></div>
<div class="mb-3"><label>End Date</label><input name="end_date" type="date" value="{{ old('end_date', optional($experience->end_date)?->format('Y-m-d')) }}" class="form-control"></div>
<button class="btn btn-primary">Update</button>
</form></div>
@endsection
