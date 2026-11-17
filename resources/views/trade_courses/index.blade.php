<!DOCTYPE html>
<html>
<head>
    <title>Trade Courses</title>
</head>
<body>
    <h1>Trade Courses</h1>

    <a href="{{ route('trade-courses.create') }}">Create Trade Course</a>

    @if($courses->isEmpty())
        <p>No trade courses found.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Instructor</th>
                    <th>Training Hours</th>
                    <th>Passing Grade</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($courses as $course)
                    <tr>
                        <td>{{ $course->course_name }}</td>
                        <td>{{ $course->instructor?->instructor_name ?? 'N/A' }}</td>
                        <td>{{ $course->training_hours }}</td>
                        <td>{{ $course->passing_grade }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $courses->links() }}
    @endif
</body>
</html>
