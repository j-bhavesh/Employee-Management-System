@extends('layouts.app')
@section('content')
<div class="container"><h4>My Leave Requests</h4><a href="{{ route('employee.leave-requests.create') }}" class="btn btn-primary mb-3">Apply Leave</a>
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Pending</small><h5 class="mb-0">{{ $stats['pending'] }}</h5></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Approved</small><h5 class="mb-0">{{ $stats['approved'] }}</h5></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Rejected</small><h5 class="mb-0">{{ $stats['rejected'] }}</h5></div></div></div>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">All Status</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="approved" @selected(request('status') === 'approved')>Approved</option>
            <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-primary">Filter</button>
        <a href="{{ route('employee.leave-requests.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>
<table class="table"><thead><tr><th>From</th><th>To</th><th>Status</th><th>Action</th></tr></thead><tbody>
@foreach($leaves as $leave)
<tr><td>{{ $leave->from_date->format('Y-m-d') }}</td><td>{{ $leave->to_date->format('Y-m-d') }}</td><td>{{ ucfirst($leave->status) }}</td><td><a href="{{ route('employee.leave-requests.show', $leave) }}" class="btn btn-sm btn-secondary">View</a></td></tr>
@endforeach
</tbody></table>{{ $leaves->links() }}</div>
@endsection
