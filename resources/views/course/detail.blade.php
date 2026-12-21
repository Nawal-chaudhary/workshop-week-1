
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="w-full max-w-2xl mx-auto">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
            <a href="{{ route('courses.index') }}"
               class="inline-flex items-center justify-center bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium px-4 py-2 rounded-md transition">
                Back to Courses
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">ID</p>
                    <p class="text-base font-medium text-gray-900">{{ $course->id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="text-base font-medium text-gray-900">{{ $course->name }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="text-base text-gray-900 mt-0.5">{{ $course->description }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Duration</p>
                    <p class="text-base font-medium text-gray-900">{{ $course->duration }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Fee</p>
                    <p class="text-base font-medium text-gray-900">{{ number_format($course->fee, 2) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Difficulty</p>
                    <p class="text-base font-medium text-gray-900">{{ $course->difficulty }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Active</p>
                    <p class="mt-0.5">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                            {{ $course->is_active ? 'Yes' : 'No' }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200 flex flex-wrap gap-3">
                <a href="{{ route('courses.edit', $course) }}"
                   class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md transition">
                    Edit Course
                </a>
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium px-4 py-2 rounded-md transition">
                    Back to Courses
                </a>
            </div>
        </div>
    </div>
@endsection
