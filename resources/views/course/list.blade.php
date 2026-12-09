<x-layouts.app title="Courses">

    <div class="page-header">
        <div>
            <h1>Courses</h1>

            <div class="course-actions">
                <a href="{{ route('courses.create') }}" class="btn">
                    Create Course
                </a>
            </div>

            <div class="form-group course-search">
                <label for="course-search">Search Courses</label>

                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name...">
            </div>
        </div>

        <div class="table-card">

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Duration</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results">
                    @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }}</td>
                        <td>Rs. {{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td>
                            <a href="{{ route('courses.show', $course->id) }}">View</a>
                            <a href="{{ route('courses.edit', $course->id) }}">Edit</a>

                            <form
                                action="{{ route('courses.destroy', $course->id) }}"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this record?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">No courses found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        async function searchCourses(search) {
            try {
                if (courseController) {
                    courseController.abort();
                }

                courseController = new AbortController();

                const params = new URLSearchParams({
                    search: search
                });

                const response = await fetch(`/courses/search?${params}`, {
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error('Unable to search courses.');
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        function buildTableRow(course) {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${course.name}</td>
                    <td>${course.duration}</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${course.difficulty}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>

                        <form
                            action="/courses/${course.id}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
                        >
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });
    </script>

</x-layouts.app>