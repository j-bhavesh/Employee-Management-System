@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h4>Dashboard</h4>
    </div>
    @role('admin')
        <div class="row g-3">
            <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Employees</small><h5 class="mb-0">{{ $stats['employees'] }}</h5></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Pending Leaves</small><h5 class="mb-0">{{ $stats['pending_leaves'] }}</h5></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Approved Leaves</small><h5 class="mb-0">{{ $stats['approved_leaves'] }}</h5></div></div></div>
        </div>
        <div class="mt-3">
            <a href="{{ route('admin.employees.index') }}" class="btn btn-primary">Manage Employees</a>
            <a href="{{ route('admin.leave-requests.index') }}" class="btn btn-outline-primary">Review Leaves</a>
        </div>
    @else
        <div class="row g-3">
            <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">My Pending Leaves</small><h5 class="mb-0">{{ $stats['my_pending'] }}</h5></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">My Approved Leaves</small><h5 class="mb-0">{{ $stats['my_approved'] }}</h5></div></div></div>
            <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">My Rejected Leaves</small><h5 class="mb-0">{{ $stats['my_rejected'] }}</h5></div></div></div>
        </div>
        <div class="mt-3">
            <a href="{{ route('employee.leave-requests.index') }}" class="btn btn-primary">My Leaves</a>
            <a href="{{ route('employee.profile.edit') }}" class="btn btn-outline-primary">My Profile</a>
            <a href="{{ route('employee.qualifications.index') }}" class="btn btn-outline-secondary">My Qualifications</a>
            <a href="{{ route('employee.experiences.index') }}" class="btn btn-outline-secondary">My Experience</a>
        </div>
    @endrole
</div>
@endsection
