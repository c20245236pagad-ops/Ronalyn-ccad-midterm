import InputError from '@/components/input-error';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/react';
import { type FormEvent } from 'react';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Courses', href: '/trade-courses' },
    { title: 'Add Course', href: '/trade-courses/create' },
];

export default function CreateTradeCourse() {
    const form = useForm({ instructor_name: '', course_name: '', training_hours: '', passing_grade: '' });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.post('/trade-courses');
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Add Course" />
            <main className="max-w-2xl space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Add Course</h1>
                    <p className="text-muted-foreground mt-1">Enter the instructor name and course requirements.</p>
                </div>
                <form onSubmit={submit} className="space-y-5 rounded-xl border bg-card p-6">
                    <label className="block space-y-2 text-sm font-medium">
                        Instructor name
                        <input
                            className="w-full rounded-md border bg-background px-3 py-2"
                            value={form.data.instructor_name}
                            onChange={(e) => form.setData('instructor_name', e.target.value)}
                            maxLength={150}
                            placeholder="Enter instructor name"
                            required
                        />
                        <InputError message={form.errors.instructor_name} />
                    </label>
                    <label className="block space-y-2 text-sm font-medium">
                        Course Name
                        <input className="w-full rounded-md border bg-background px-3 py-2" value={form.data.course_name} onChange={(e) => form.setData('course_name', e.target.value)} required maxLength={150} />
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
                        <button disabled={form.processing} className="rounded-md bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50">Save course</button>
                        <Link href="/trade-courses" className="rounded-md border px-4 py-2">Cancel</Link>
                    </div>
                </form>
            </main>
        </AppLayout>
    );
}
