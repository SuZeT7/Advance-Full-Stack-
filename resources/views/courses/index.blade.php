<x-layouts.app title="Courses">
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-500">Browse, search and manage the courses offered by the institute.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto">Create Course</a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 p-4">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..."
                   class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 sm:max-w-sm">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Duration (weeks)</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Fee</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Difficulty</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Active</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Owner</th>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->user?->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:underline">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-600 hover:underline">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const csrfToken = '{{ csrf_token() }}';
        let searchTimeout;
        let courseController = null;

        const TD = 'whitespace-nowrap px-4 py-3';
        const LINK = 'font-medium text-blue-600 hover:underline';
        const DELETE_BTN = 'cursor-pointer rounded-md border border-red-200 bg-white px-3 py-1 text-sm font-medium text-red-600 hover:bg-red-50';
        const MESSAGE_ROW = (text, color) =>
            `<tr><td colspan="8" class="px-4 py-6 text-center ${color}">${text}</td></tr>`;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        async function searchCourses(search) {
            // Cancel the previous request, then start a new one
            if (courseController) courseController.abort();
            courseController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                    signal: courseController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Server error (${response.status})`);
                }

                const courses = await response.json();

                courseResults.innerHTML = courses.length === 0
                    ? MESSAGE_ROW('No courses found.', 'text-gray-500')
                    : courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') return;
                courseResults.innerHTML =
                    MESSAGE_ROW('Something went wrong. Please try again.', 'text-red-600');
            }
        }

        // Debounce: wait until the user stops typing
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 400);
        });

        function buildTableRow(course) {
            return `
            <tr class="hover:bg-gray-50">
                <td class="${TD}">${course.id}</td>
                <td class="${TD} font-medium text-gray-900">${escapeHtml(course.name)}</td>
                <td class="${TD}">${escapeHtml(course.duration)}</td>
                <td class="${TD}">${Number(course.fee).toFixed(2)}</td>
                <td class="${TD}">${escapeHtml(course.difficulty)}</td>
                <td class="${TD}">${course.is_active ? 'Yes' : 'No'}</td>
                <td class="${TD}">${escapeHtml(course.user?.name)}</td>
                <td class="${TD}">
                    <div class="flex items-center gap-3">
                        <a href="/courses/${course.id}" class="${LINK}">View</a>
                        <a href="/courses/${course.id}/edit" class="${LINK}">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="${DELETE_BTN}">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>`;
        }
    </script>
</x-layouts.app>
