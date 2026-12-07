@extends('layouts.app')

@section('title', 'Login')

@section('content')
<h1>Log In</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li style="color: red;">{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('login') }}" method="POST">
    @csrf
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
    <button type="submit">Log in</button>
</form>

<p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
@endsection