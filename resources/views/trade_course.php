<!DOCTYPE html>
<html>
<head>
    <title>Edit Trade Course</title>
</head>
<body>

    <h1>Update Trade Course</h1>

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('trade-courses.update', $course->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <label>Course Name:</label><br>
        <input type="text"
               name="course_name"
               value="{{ old('course_name', $course->course_name) }}"
               required>

        <br><br>

        <label>Instructor:</label><br>

        <select name="instructor_id" required>

            @foreach($instructors as $instructor)

                <option value="{{ $instructor->id }}"
                    {{ old('instructor_id', $course->instructor_id) == $instructor->id ? 'selected' : '' }}>

                    {{ $instructor->instructor_name }}

                </option>

            @endforeach

        </select>

        <br><br>

        <label>Training Hours:</label><br>
        <input type="number"
               name="training_hours"
               value="{{ old('training_hours', $course->training_hours) }}"
               min="1"
               required>

        <br><br>

        <label>Passing Grade:</label><br>
        <input type="number"
               name="passing_grade"
               value="{{ old('passing_grade', $course->passing_grade) }}"
               min="0"
               max="100"
               step="0.01"
               required>

        <br><br>

        <button type="submit">Update Course</button>

        <a href="{{ route('trade-courses.index') }}">
            Cancel
        </a>

    </form>

</body>
</html>
