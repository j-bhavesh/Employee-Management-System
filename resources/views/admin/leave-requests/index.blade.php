@extends('layouts.app')
@section('content')
<div class="container"><div class="d-flex justify-content-between mb-2"><h4>Leave Requests</h4><a href="{{ route('admin.reports.leaves.csv') }}" class="btn btn-outline-success">Export CSV</a></div>
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Pending</small><h5 class="mb-0">{{ $stats['pending'] }}</h5></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Approved</small><h5 class="mb-0">{{ $stats['approved'] }}</h5></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><small class="text-muted">Rejected</small><h5 class="mb-0">{{ $stats['rejected'] }}</h5></div></div></div>
</div>
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search employee name"></div>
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
        <a href="{{ route('admin.leave-requests.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>
<table class="table table-striped"><thead><tr><th>Employee</th><th>Range</th><th>Status</th><th>Action</th></tr></thead><tbody>
@foreach($leaves as $leave)
<tr><td>{{ $leave->user->name }}</td><td>{{ $leave->from_date->format('Y-m-d') }} to {{ $leave->to_date->format('Y-m-d') }}</td><td>{{ ucfirst($leave->status) }}</td><td>
@if($leave->status === 'pending')
<form method="POST" action="{{ route('admin.leave-requests.update', $leave) }}" class="d-flex gap-2">@csrf @method('PATCH')
<select name="status" class="form-select"><option value="approved">Approve</option><option value="rejected">Reject</option></select>
<button class="btn btn-sm btn-primary">Submit</button></form>
@endif
</td></tr>
@endforeach
</tbody></table>
{{ $leaves->links() }}
</div>
@endsection
