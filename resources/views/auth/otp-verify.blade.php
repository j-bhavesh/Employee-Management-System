@extends('layouts.app')
@section('content')
<div class="container"><h4>Verify OTP</h4>
@if(session('status'))<div class="alert alert-info">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('password.otp.verify') }}">@csrf
<div class="mb-3"><label>Email</label><input type="email" name="email" value="{{ old('email', $email) }}" class="form-control" required></div>
<div class="mb-3"><label>OTP</label><input type="text" name="otp" class="form-control" minlength="6" maxlength="6" required></div>
<div class="mb-3"><label>New Password</label><input type="password" name="password" class="form-control" required></div>
<div class="mb-3"><label>Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
<button class="btn btn-primary">Reset Password</button></form></div>
@endsection
