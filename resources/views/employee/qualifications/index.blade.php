@extends('layouts.app')
@section('content')
<div class="container">
    <h4>My Qualifications</h4>
    <a href="{{ route('employee.qualifications.create') }}" class="btn btn-primary mb-3">Add Qualification</a>
    @if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
    <table class="table table-bordered">
        <thead><tr><th>Title</th><th>Institute</th><th>Year</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($qualifications as $qualification)
        <tr>
            <td>{{ $qualification->title }}</td><td>{{ $qualification->institute }}</td><td>{{ $qualification->passing_year }}</td>
            <td class="d-flex gap-2">
                <a href="{{ route('employee.qualifications.edit', $qualification) }}" class="btn btn-sm btn-warning">Edit</a>
                <form method="POST" action="{{ route('employee.qualifications.destroy', $qualification) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    {{ $qualifications->links() }}
</div>
@endsection
