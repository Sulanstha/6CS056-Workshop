<x-layouts.app title="Create Course">

    <div class="page-header">
        <h1>Create Course</h1>
    </div>

    <div class="table-card">
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            @include('course._form')

            <button type="submit" class="add-button">
                Create Course
            </button>

            <a href="{{ route('courses.index') }}">Cancel</a>
        </form>
    </div>

</x-layouts.app>