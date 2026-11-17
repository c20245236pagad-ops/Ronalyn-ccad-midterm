<!DOCTYPE html>
<html>
<head>
    <title>Create Certification</title>
</head>
<body>
    <h1>Process Trainee Certification</h1>

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('certifications.store') }}" method="POST">
        @csrf

        <label>Trade Course</label><br>
        <select name="enrollment_id" required>
            <option value="">Select Course</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}" {{ old('enrollment_id') == $course->id ? 'selected' : '' }}>
                    {{ $course->course_name }} - Passing Grade: {{ $course->passing_grade }}
                </option>
            @endforeach
        </select>
        <br><br>

        <button type="submit">Process Certification</button>
        <a href="{{ route('certifications.index') }}">Cancel</a>
    </form>
</body>
</html>
