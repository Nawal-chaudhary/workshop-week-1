@extends('layouts.app')

@section('title', 'Register')

@section('content')
<h1>Create an Account</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li style="color: red;">{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('register') }}" method="POST">
    @csrf
    <div>
        <label>Name:</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
    </div>
    <br>
    <div>
        <label>Email:</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required>
    </div>
    <br>
    <div>
        <label>Password:</label><br>
        <input type="password" name="password" required>
    </div>
    <br>
    <div>
        <label>Confirm Password:</label><br>
        <input type="password" name="password_confirmation" required>
    </div>
    <br>
    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="{{ route('login') }}">Log in</a></p>
@endsection