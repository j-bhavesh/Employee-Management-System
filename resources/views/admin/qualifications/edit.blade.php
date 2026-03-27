@extends('layouts.app')
@section('content')
<div class="container"><h4>Edit Qualification - {{ $employee->name }}</h4>
<form method="POST" action="{{ route('admin.employees.qualifications.update', [$employee, $qualification]) }}">@csrf @method('PUT')
<div class="mb-3"><label>Title</label><input name="title" value="{{ old('title', $qualification->title) }}" class="form-control" required></div>
<div class="mb-3"><label>Institute</label><input name="institute" value="{{ old('institute', $qualification->institute) }}" class="form-control" required></div>
<div class="mb-3"><label>Passing Year</label><input name="passing_year" type="number" value="{{ old('passing_year', $qualification->passing_year) }}" class="form-control" min="1950" max="{{ date('Y') }}" required></div>
<button class="btn btn-primary">Update</button>
</form></div>
@endsection
