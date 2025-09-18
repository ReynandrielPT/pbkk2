@extends('layouts.app')
@section('content')
<div class="text-center">
    <h1 class="display-5">Welcome to Simple Calculator</h1>
    <p class="lead">Login or register to start calculating.</p>
    <div class="d-flex justify-content-center gap-2">
        @guest
        <a class="btn btn-primary" href="{{ route('login.show') }}">Login</a>
        <a class="btn btn-outline-primary" href="{{ route('register.show') }}">Register</a>
        @else
        <a class="btn btn-primary" href="{{ route('calculator') }}">Go to Calculator</a>
        @endguest
    </div>
</div>
@endsection
