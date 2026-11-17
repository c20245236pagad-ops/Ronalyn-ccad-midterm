<!DOCTYPE html>
<html>
<head>
    <title>Certifications</title>
</head>
<body>
    <h1>Certifications</h1>

    <a href="{{ route('certifications.create') }}">Create Certification</a>

    @if($certifications->isEmpty())
        <p>No certifications found.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Certificate</th>
                    <th>Trainee</th>
                    <th>Course</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($certifications as $certification)
                    <tr>
                        <td>{{ $certification->cert_number ?? 'N/A' }}</td>
                        <td>{{ $certification->enrollment?->trainee?->trainee_name ?? 'N/A' }}</td>
                        <td>{{ $certification->enrollment?->tradeCourse?->course_name ?? 'N/A' }}</td>
                        <td>{{ $certification->cert_status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $certifications->links() }}
    @endif
</body>
</html>
