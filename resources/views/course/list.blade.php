<x-layouts.app title="Courses">

    <div class="page-header">
        <div>
            <h1>Courses</h1>
            <p>Manage all available training courses.</p>
        </div>

        <a href="{{ route('courses.create') }}" class="add-button">
            + Create Course
        </a>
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

            <tbody>
                @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>

                    <td>
                        @if ($course->is_active)
                        <span class="status-active">Active</span>
                        @else
                        <span class="status-inactive">Inactive</span>
                        @endif
                    </td>

                    <td>
                        <div class="action-buttons">

                            <a href="{{ route('courses.show', $course) }}"
                                class="view-button">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                                class="edit-button">
                                Edit
                            </a>

                            <form method="POST"
                                action="{{ route('courses.destroy', $course) }}"
                                onsubmit="return confirm('Are you sure you want to delete this course?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-message">
                        No courses found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</x-layouts.app>