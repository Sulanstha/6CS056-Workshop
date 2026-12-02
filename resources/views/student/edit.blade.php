<x-layouts.app title="Edit Student">

    <div class="page-header">
        <h1>Edit Student</h1>
    </div>

    <div class="table-card">
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <x-students.form :student="$student" />

            <button type="submit" class="add-button">
                Update Student
            </button>

            <a href="{{ route('students.show', $student) }}">Cancel</a>
        </form>
    </div>

</x-layouts.app>