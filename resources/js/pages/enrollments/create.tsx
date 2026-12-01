import InputError from '@/components/input-error';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/react';
import { type FormEvent } from 'react';

interface Trainee {
    id: number;
    trainee_name: string;
    trainee_email: string;
}

interface Course {
    id: number;
    course_name: string;
    passing_grade: string;
}

interface Props {
    trainees: Trainee[];
    courses: Course[];
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Enrollments', href: '/enrollments' },
    { title: 'Add enrollment', href: '/enrollments/create' },
];

export default function CreateEnrollment({ trainees, courses }: Props) {
    const form = useForm({
        trainee_id: '',
        trade_course_id: '',
        assessment_score: '',
    });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.post('/enrollments');
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Add Enrollment" />
            <main className="max-w-2xl space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Add Enrollment</h1>
                    <p className="text-muted-foreground mt-1">
                        Enroll a trainee in a trade course and record their assessment score.
                    </p>
                </div>

                <form onSubmit={submit} className="space-y-5 rounded-xl border bg-card p-6">
                    <label className="block space-y-2 text-sm font-medium">
                        Trainee
                        <select
                            className="w-full rounded-md border bg-background px-3 py-2"
                            value={form.data.trainee_id}
                            onChange={(event) => form.setData('trainee_id', event.target.value)}
                            required
                        >
                            <option value="">Select a trainee</option>
                            {trainees.map((trainee) => (
                                <option key={trainee.id} value={trainee.id}>
                                    {trainee.trainee_name} ({trainee.trainee_email})
                                </option>
                            ))}
                        </select>
                        <InputError message={form.errors.trainee_id} />
                    </label>

                    <label className="block space-y-2 text-sm font-medium">
                        Trade course
                        <select
                            className="w-full rounded-md border bg-background px-3 py-2"
                            value={form.data.trade_course_id}
                            onChange={(event) => form.setData('trade_course_id', event.target.value)}
                            required
                        >
                            <option value="">Select a trade course</option>
                            {courses.map((course) => (
                                <option key={course.id} value={course.id}>
                                    {course.course_name} (passing grade: {course.passing_grade}%)
                                </option>
                            ))}
                        </select>
                        <InputError message={form.errors.trade_course_id} />
                    </label>

                    <label className="block space-y-2 text-sm font-medium">
                        Assessment score
                        <input
                            type="number"
                            min="0"
                            max="100"
                            step="0.01"
                            className="w-full rounded-md border bg-background px-3 py-2"
                            value={form.data.assessment_score}
                            onChange={(event) => form.setData('assessment_score', event.target.value)}
                            required
                        />
                        <InputError message={form.errors.assessment_score} />
                    </label>

                    {(trainees.length === 0 || courses.length === 0) && (
                        <p className="text-muted-foreground text-sm">
                            Add at least one trainee and one trade course before creating an enrollment.
                        </p>
                    )}

                    <div className="flex gap-3">
                        <button
                            disabled={form.processing || trainees.length === 0 || courses.length === 0}
                            className="rounded-md bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50"
                        >
                            Save enrollment
                        </button>
                        <Link href="/enrollments" className="rounded-md border px-4 py-2">
                            Cancel
                        </Link>
                    </div>
                </form>
            </main>
        </AppLayout>
    );
}
