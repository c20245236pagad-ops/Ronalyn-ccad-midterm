<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Instructor</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-background font-sans text-foreground">
    <main class="mx-auto max-w-2xl space-y-6 p-4">
        <div>
            <h1 class="text-2xl font-semibold">Add Instructor</h1>
            <p class="mt-1 text-muted-foreground">Enter the instructor's name.</p>
        </div>

        @if (session('success'))
            <p class="rounded-md border border-green-600 px-4 py-3">{{ session('success') }}</p>
        @endif

        <form action="{{ route('instructors.store') }}" method="POST" class="rounded-xl border p-6">
            @csrf

            <div class="mb-4">
                <label for="instructor_name" class="mb-2 block text-sm font-medium">
                    Instructor Name
                </label>

                <input
                    type="text"
                    name="instructor_name"
                    id="instructor_name"
                    placeholder="Enter instructor name..."
                    value="{{ old('instructor_name') }}"
                    class="w-full rounded-lg border border-gray-700 bg-transparent px-4 py-2"
                    required
                >

                @error('instructor_name')
                    <p class="mt-1 text-sm text-destructive">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit" class="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                    Save instructor
                </button>
                <a href="{{ route('trade-courses.create') }}" class="rounded-md border px-4 py-2">
                    Cancel
                </a>
            </div>
        </form>
    </main>
</body>
</html>
