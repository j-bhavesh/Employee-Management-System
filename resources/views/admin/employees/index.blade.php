@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h4>Employees</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.employees.csv') }}" class="btn btn-outline-success">Export CSV</a>
            <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">Add Employee</a>
        </div>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card"><div class="card-body"><small class="text-muted">Total Employees</small><h5 class="mb-0">{{ $stats['total'] }}</h5></div></div>
        </div>
        <div class="col-md-6">
            <div class="card"><div class="card-body"><small class="text-muted">New This Month</small><h5 class="mb-0">{{ $stats['new_this_month'] }}</h5></div></div>
        </div>
    </div>
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name or email">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-primary">Search</button>
            <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
    <table class="table table-bordered">
        <thead><tr><th>Name</th><th>Email</th><th>Action</th></tr></thead>
        <tbody>
            @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->name }}</td><td>{{ $employee->email }}</td>
                <td class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-sm btn-warning">Edit</a>
                    <a href="{{ route('admin.employees.qualifications.index', $employee) }}" class="btn btn-sm btn-info text-white">Qualifications</a>
                    <a href="{{ route('admin.employees.experiences.index', $employee) }}" class="btn btn-sm btn-secondary">Experience</a>
                    <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $employees->links() }}
</div>
@endsection
