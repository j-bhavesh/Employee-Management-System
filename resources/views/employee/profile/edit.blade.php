@extends('layouts.app')
@section('content')
<div class="container"><h4>My Profile</h4>
@if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
<form method="POST" action="{{ route('employee.profile.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
<div class="mb-3"><label>Name</label><input name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
<div class="mb-3"><label>Phone</label><input name="phone" value="{{ old('phone', optional($user->profile)->phone) }}" class="form-control"></div>
<div class="mb-3"><label>Address</label><textarea name="address" class="form-control">{{ old('address', optional($user->profile)->address) }}</textarea></div>
<div class="mb-3"><label>Date of Birth</label><input name="date_of_birth" type="date" value="{{ old('date_of_birth', optional($user->profile)->date_of_birth?->format('Y-m-d')) }}" class="form-control"></div>
<div class="mb-3"><label>Profile Image</label><input name="profile_image" type="file" class="form-control" accept=".jpg,.jpeg,.png,.webp"></div>
<button class="btn btn-primary">Update</button>
</form></div>
@endsection
