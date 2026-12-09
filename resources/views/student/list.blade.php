<x-layouts.app title="Students">

    <div class="page-header">

        <div>
            <h1>Students</h1>

            <div class="course-actions">
                <a href="{{ route('students.create') }}" class="btn">
                    Create Student
                </a>
            </div>

            <div class="form-group student-search">
                <label for="student-search">Search Students</label>

                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students...">
            </div>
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

                <tbody id="student-table-body">
                    {{-- Students will be loaded using Fetch API --}}
                </tbody>
            </table>

        </div>

        <div id="student-pagination">
            <button type="button" id="student-previous" disabled>
                Previous
            </button>

            <span id="student-page">Page 1</span>

            <button type="button" id="student-next">
                Next
            </button>
        </div>

    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        async function loadStudents(page = 1) {
            try {
                const search = document.querySelector('#student-search').value;

                const params = new URLSearchParams({
                    search: search,
                    page: page
                });

                if (studentController) {
                    studentController.abort();
                }

                studentController = new AbortController();

                const response = await fetch(`/students/data?${params}`, {
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error('Unable to load students.');
                }

                const data = await response.json();

                document.querySelector('#student-table-body').innerHTML =
                    renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                document.querySelector('#student-table-body').innerHTML = `
                    <tr>
                        <td colspan="5">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        function renderStudents(data) {
            let studentTableRows = '';

            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            data.students.forEach(student => {
                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>${student.phone ?? ''}</td>
                        <td>
                            <a href="/students/${student.id}">View</a>
                            <a href="/students/${student.id}/edit">Edit</a>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        function updateStudentPagination(currentStudentPage, lastStudentPage) {
            const previousButton =
                document.querySelector('#student-previous');

            const nextButton =
                document.querySelector('#student-next');

            const pageLabel =
                document.querySelector('#student-page');

            previousButton.disabled = currentStudentPage === 1;

            nextButton.disabled = currentStudentPage === lastStudentPage;

            pageLabel.textContent = `Page ${currentStudentPage}`;
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadStudents(1);
        });

        document.querySelector('#student-next').addEventListener('click', function() {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', function() {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        document.querySelector('#student-search').addEventListener('input', function() {
            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);
        });
    </script>

</x-layouts.app>