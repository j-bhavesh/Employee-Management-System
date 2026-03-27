@extends('layouts.app')
@section('content')
<div class="container"><h4>Reset Password via OTP</h4>
<form method="POST" action="{{ route('password.otp.send') }}">@csrf
<div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
<button class="btn btn-primary">Send OTP</button></form></div>
@endsection
