@extends('layouts.app')
@section('content')
<div class="container"><h4>Leave Detail</h4>
<p>Status: <strong>{{ ucfirst($leaveRequest->status) }}</strong></p>
<p>Reason: {{ $leaveRequest->reason }}</p>
@if($leaveRequest->status === 'pending')
<form method="POST" action="{{ route('employee.leave-requests.destroy', $leaveRequest) }}">@csrf @method('DELETE')<button class="btn btn-danger">Delete Request</button></form>
@endif
</div>
@endsection
