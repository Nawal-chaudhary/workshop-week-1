@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="text-sm text-gray-600 mt-1">Manage available training courses, fees, and difficulty levels.</p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md transition">
            + Create Course
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-200">
            <label for="course-search" class="block text-sm font-medium text-gray-700 mb-1">Search Courses</label>
            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full md:max-w-sm bg-white border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Active</th>
                        <th class="px-4 py-3 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-gray-500">{{ $course->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $course->duration }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $course->is_active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap space-x-2">
                                <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:text-blue-800 font-medium">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                                <form
                                    action="{{ route('courses.destroy', $course) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Are you sure you want to delete this record?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout = null;
        let courseAbortController = null;

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const badgeClass = course.is_active
                ? 'bg-green-100 text-green-800'
                : 'bg-gray-100 text-gray-600';

            return `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-500">${course.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${course.name}</td>
                    <td class="px-4 py-3 text-gray-700">${course.duration}</td>
                    <td class="px-4 py-3 text-gray-700">${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-gray-700">${course.difficulty}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium ${badgeClass}">
                            ${course.is_active ? 'Yes' : 'No'}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap space-x-2">
                        <a href="/courses/${course.id}" class="text-blue-600 hover:text-blue-800 font-medium">View</a>
                        <a href="/courses/${course.id}/edit" class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                        <form
                            action="/courses/${course.id}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseAbortController) {
                courseAbortController.abort();
            }
            courseAbortController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    signal: courseAbortController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error('Course search failed:', error);
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-red-600">Failed to load courses. Please try again.</td>
                    </tr>
                `;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const query = this.value;
            searchTimeout = setTimeout(() => {
                searchCourses(query);
            }, 300);
        });
    </script>
@endsection
