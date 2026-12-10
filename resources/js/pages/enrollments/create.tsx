import InputError from '@/components/input-error';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/react';
import { type FormEvent } from 'react';

interface Course {
    id: number;
    course_name: string;
    passing_grade: string;
}

interface Props {
    courses: Course[];
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Enrollments', href: '/enrollments' },
    { title: 'Add enrollment', href: '/enrollments/create' },
];

export default function CreateEnrollment({ courses }: Props) {
    const form = useForm({
        trainee_name: '',
        trainee_email: '',
        trade_course_id: '',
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
                        Enroll a trainee in a trade course. Record the assessment score after training is complete.
                    </p>
                </div>

                <form onSubmit={submit} className="space-y-5 rounded-xl border bg-card p-6">
                    <label className="block space-y-2 text-sm font-medium">
                        Trainee name
                        <input
                            className="w-full rounded-md border bg-background px-3 py-2"
                            value={form.data.trainee_name}
                            onChange={(event) => form.setData('trainee_name', event.target.value)}
                            maxLength={150}
                            placeholder="Enter trainee name"
                            required
                        />
                        <InputError message={form.errors.trainee_name} />
                    </label>

                    <label className="block space-y-2 text-sm font-medium">
                        Trainee email
                        <input
                            type="email"
                            className="w-full rounded-md border bg-background px-3 py-2"
                            value={form.data.trainee_email}
                            onChange={(event) => form.setData('trainee_email', event.target.value)}
                            maxLength={150}
                            placeholder="Enter trainee email"
                            required
                        />
                        <InputError message={form.errors.trainee_email} />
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
                            {courses.length === 0 && <option value="" disabled>No trade courses available</option>}
                            {courses.map((course) => (
                                <option key={course.id} value={course.id}>
                                    {course.course_name} (passing grade: {course.passing_grade}%)
                                </option>
                            ))}
                        </select>
                        <InputError message={form.errors.trade_course_id} />
                        {courses.length === 0 && (
                            <p className="text-muted-foreground text-sm">
                                No trade courses yet. <Link href="/trade-courses/create" className="text-primary underline-offset-4 hover:underline">Add a trade course</Link> to enable this list.
                            </p>
                        )}
                    </label>

                    <div className="flex gap-3">
                        <button
                            disabled={form.processing || courses.length === 0}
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
