<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students...">
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn">Next</button>
    </div>

    <script>
        const csrfToken = '{{ csrf_token() }}';

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentTimeout;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5">No students found.</td></tr>';
            }

            return data.students.map(student => `
                <tr>
                    <td>${student.id}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>
                        <form action="/students/${student.id}" method="POST" style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>`).join('');
        }

        function updateStudentPagination(current, last) {
            document.querySelector('#student-previous').disabled = current === 1;
            document.querySelector('#student-next').disabled = current === last;
            document.querySelector('#student-page').textContent = `Page ${current}`;
        }

        async function loadStudents(page = 1) {
            // Abort the previous request, then create a new controller
            if (studentController) studentController.abort();
            studentController = new AbortController();

            const search = document.querySelector('#student-search').value;
            const params = new URLSearchParams({ search, page });

            try {
                const response = await fetch(`{{ route('students.data') }}?${params}`, {
                    signal: studentController.signal,
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error(`Server error (${response.status})`);
                }

                const data = await response.json();

                document.querySelector('#student-table-body').innerHTML = renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') return;
                document.querySelector('#student-table-body').innerHTML =
                    '<tr><td colspan="5">Something went wrong. Please try again.</td></tr>';
            }
        }

        // Initial page load
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next button
        document.querySelector('#student-next').addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Previous button
        document.querySelector('#student-previous').addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced search, always starting from page 1
        document.querySelector('#student-search').addEventListener('input', function () {
            clearTimeout(studentTimeout);
            studentTimeout = setTimeout(() => loadStudents(1), 400);
        });
    </script>
</x-layouts.app>
