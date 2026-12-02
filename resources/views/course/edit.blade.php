<x-layouts.app title="Edit Course">

    <div class="page-header">
        <h1>Edit Course</h1>
    </div>

    <div class="table-card">
        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            @include('course._form')

            <button type="submit" class="add-button">
                Update Course
            </button>

            <a href="{{ route('courses.show', $course) }}">Cancel</a>
        </form>
    </div>

</x-layouts.app>