<x-layouts.app title="Create Student">

    <div class="page-header">
        <h1>Create Student</h1>
    </div>

    <div class="table-card">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <button type="submit" class="add-button">
                Create Student
            </button>

            <a href="{{ route('students.index') }}">Cancel</a>
        </form>
    </div>

</x-layouts.app>