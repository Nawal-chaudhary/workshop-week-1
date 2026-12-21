@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="w-full max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 mt-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6 text-center">Log In</h1>

    @include('partials.errors')

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" id="password" name="password" required
                   class="w-full bg-white border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
        </div>

        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-md text-sm transition cursor-pointer">
            Log in
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-gray-600">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-700 font-medium hover:underline">Register</a>
    </p>
</div>
@endsection
