@extends('layouts.app')
@section('content')
<div class="container"><h4>Create Employee</h4>
<form method="POST" action="{{ route('admin.employees.store') }}">@csrf
<div class="mb-3"><label>Name</label><input name="name" class="form-control" required></div>
<div class="mb-3"><label>Email</label><input name="email" type="email" class="form-control" required></div>
<div class="mb-3"><label>Password</label><input name="password" type="password" class="form-control" required></div>
<div class="mb-3"><label>Confirm Password</label><input name="password_confirmation" type="password" class="form-control" required></div>
<div class="mb-3"><label>Designation</label><input name="designation" class="form-control"></div>
<div class="mb-3"><label>Joining Date</label><input name="joining_date" type="date" class="form-control"></div>
<button class="btn btn-primary">Save</button>
</form></div>
@endsection
