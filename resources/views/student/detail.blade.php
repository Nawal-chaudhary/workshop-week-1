
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="w-full max-w-2xl mx-auto">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
            <a href="{{ route('students.index') }}"
               class="inline-flex items-center justify-center bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium px-4 py-2 rounded-md transition">
                Back to Students
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">ID</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Phone</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->phone }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Address</p>
                    <p class="text-base text-gray-900 mt-0.5">{{ $student->address }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Date of Birth</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Age</p>
                    <p class="text-base font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</p>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200 flex flex-wrap gap-3">
                <a href="{{ route('students.edit', $student) }}"
                   class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md transition">
                    Edit Student
                </a>
                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center justify-center bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium px-4 py-2 rounded-md transition">
                    Back to Students
                </a>
            </div>
        </div>
    </div>
@endsection
