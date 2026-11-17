<!DOCTYPE html>
<html>
<head>
    <title>Create Trade Course</title>
</head>
<body>
    <h1>Create Trade Course</h1>

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('trade-courses.store') }}" method="POST">
        @csrf

        <label>Instructor</label><br>
        <select name="instructor_id" required>
            <option value="">Select Instructor</option>
            @foreach($instructors as $instructor)
                <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>
                    {{ $instructor->instructor_name }}
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Course Name</label><br>
        <input type="text" name="course_name" value="{{ old('course_name') }}" required>
        <br><br>

        <label>Training Hours</label><br>
        <input type="number" name="training_hours" min="1" value="{{ old('training_hours') }}" required>
        <br><br>

        <label>Passing Grade</label><br>
        <input type="number" name="passing_grade" min="0" max="100" step="0.01" value="{{ old('passing_grade') }}" required>
        <br><br>

        <button type="submit">Save</button>
        <a href="{{ route('trade-courses.index') }}">Cancel</a>
    </form>
</body>
</html>
