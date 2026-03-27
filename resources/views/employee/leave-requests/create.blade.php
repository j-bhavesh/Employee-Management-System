@extends('layouts.app')
@section('content')
<div class="container"><h4>Apply Leave</h4>
<form method="POST" action="{{ route('employee.leave-requests.store') }}" id="leave-form">@csrf
<div class="mb-3"><label>From Date</label><input name="from_date" type="date" class="form-control" required></div>
<div class="mb-3"><label>To Date</label><input name="to_date" type="date" class="form-control" required></div>
<div class="mb-3"><label>Reason</label><textarea name="reason" class="form-control" required minlength="5"></textarea></div>
<button class="btn btn-primary">Submit</button>
</form>
</div>
@endsection
