@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Employee Management System</div>
                <div class="card-body">
                    <p class="mb-3">Welcome. This project now runs without Vite.</p>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
                        @endif
                    @else
                        <a href="{{ route('home') }}" class="btn btn-primary">Go to Dashboard</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
