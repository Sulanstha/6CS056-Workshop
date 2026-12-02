<x-layouts.app title="Students">

    <div class="page-header">
        <div>
            <h1>Students</h1>
            <p>Manage all registered students.</p>
        </div>

        <a href="{{ route('students.create') }}" class="add-button">
            + Add Student
        </a>
    </div>

    <div class="table-card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('students.show', $student) }}"
                                class="view-button">View</a>

                            <a href="{{ route('students.edit', $student) }}"
                                class="edit-button">Edit</a>

                            <x-delete-form
                                :action="route('students.destroy', $student)" />
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">No students found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-layouts.app>