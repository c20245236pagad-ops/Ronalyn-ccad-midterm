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

    <form action="{{ route('certifications.store') }}"
          method="POST">

        @csrf

        <label>Trainee Name:</label><br>

        <input type="text"
               name="trainee_name"
               value="{{ old('trainee_name') }}"
               required>

        <br><br>

        <label>Trainee Email:</label><br>

        <input type="email"
               name="trainee_email"
               value="{{ old('trainee_email') }}"
               required>

        <br><br>

        <label>Trade Course:</label><br>

        <select name="trade_course_id" required>

            <option value="">Select Course</option>

            @foreach($courses as $course)

                <option value="{{ $course->id }}"
                    {{ old('trade_course_id') == $course->id ? 'selected' : '' }}>

                    {{ $course->course_name }}
                    - Passing Grade: {{ $course->passing_grade }}

                </option>

            @endforeach

        </select>

        <br><br>

        <label>Assessment Score:</label><br>

        <input type="number"
               name="assessment_score"
               value="{{ old('assessment_score') }}"
               min="0"
               max="100"
               step="0.01"
               required>

        <br><br>

        <button type="submit">
            Process Certification
        </button>

        <a href="{{ route('certifications.index') }}">
            Cancel
        </a>

    </form>

</body>
</html>
