import InputError from '@/components/input-error';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/react';
import { type FormEvent } from 'react';

interface Instructor {
    id: number;
    instructor_name: string;
}

interface Course {
    id: number;
    instructor_id: number;
    course_name: string;
    training_hours: number;
    passing_grade: string;
}

export default function EditTradeCourse({ course, instructors }: { course: Course; instructors: Instructor[] }) {
    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Trade Courses', href: '/trade-courses' },
        { title: 'Edit course', href: `/trade-courses/${course.id}/edit` },
    ];
    const form = useForm({
        instructor_id: String(course.instructor_id),
        course_name: course.course_name,
        training_hours: String(course.training_hours),
        passing_grade: String(course.passing_grade),
    });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.put(`/trade-courses/${course.id}`);
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Edit Trade Course" />
            <main className="max-w-2xl space-y-6 p-4">
                <h1 className="text-2xl font-semibold">Edit Trade Course</h1>
                <form onSubmit={submit} className="space-y-5 rounded-xl border bg-card p-6">
                    <label className="block space-y-2 text-sm font-medium">
                        Instructor
                        <select className="w-full rounded-md border bg-background px-3 py-2" value={form.data.instructor_id} onChange={(e) => form.setData('instructor_id', e.target.value)} required>
                            {instructors.map((instructor) => <option key={instructor.id} value={instructor.id}>{instructor.instructor_name}</option>)}
                        </select>
                        <InputError message={form.errors.instructor_id} />
                    </label>
                    <label className="block space-y-2 text-sm font-medium">
                        Course name
                        <input className="w-full rounded-md border bg-background px-3 py-2" value={form.data.course_name} onChange={(e) => form.setData('course_name', e.target.value)} required />
                        <InputError message={form.errors.course_name} />
                    </label>
                    <label className="block space-y-2 text-sm font-medium">
                        Training hours
                        <input type="number" min="1" max="1000" className="w-full rounded-md border bg-background px-3 py-2" value={form.data.training_hours} onChange={(e) => form.setData('training_hours', e.target.value)} required />
                        <InputError message={form.errors.training_hours} />
                    </label>
                    <label className="block space-y-2 text-sm font-medium">
                        Passing grade (%)
                        <input type="number" min="0" max="100" step="0.01" className="w-full rounded-md border bg-background px-3 py-2" value={form.data.passing_grade} onChange={(e) => form.setData('passing_grade', e.target.value)} required />
                        <InputError message={form.errors.passing_grade} />
                    </label>
                    <div className="flex gap-3">
                        <button disabled={form.processing} className="rounded-md bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50">Save changes</button>
                        <Link href="/trade-courses" className="rounded-md border px-4 py-2">Cancel</Link>
                    </div>
                </form>
            </main>
        </AppLayout>
    );
}
