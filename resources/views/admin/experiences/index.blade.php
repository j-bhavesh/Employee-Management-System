@extends('layouts.app')
@section('content')
<div class="container">
    <h4>Experience - {{ $employee->name }}</h4>
    <a href="{{ route('admin.employees.experiences.create', $employee) }}" class="btn btn-primary mb-3">Add Experience</a>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <table class="table table-bordered">
        <thead><tr><th>Company</th><th>Position</th><th>Start</th><th>End</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($experiences as $experience)
        <tr>
            <td>{{ $experience->company }}</td><td>{{ $experience->position }}</td>
            <td>{{ $experience->start_date->format('Y-m-d') }}</td>
            <td>{{ optional($experience->end_date)?->format('Y-m-d') ?? '-' }}</td>
            <td class="d-flex gap-2">
                <a href="{{ route('admin.employees.experiences.edit', [$employee, $experience]) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('admin.employees.experiences.destroy', [$employee, $experience]) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    {{ $experiences->links() }}
</div>
@endsection
