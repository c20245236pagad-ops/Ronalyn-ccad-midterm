import InputError from '@/components/input-error';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/react';
import { type FormEvent } from 'react';

interface Enrollment {
    id: number;
    assessment_score: string | null;
    trainee?: { trainee_name: string; trainee_email: string } | null;
    trade_course?: { course_name: string; passing_grade: string } | null;
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Certifications', href: '/certifications' },
    { title: 'Process enrollment', href: '/certifications/create' },
];

export default function CreateCertification({ enrollments }: { enrollments: Enrollment[] }) {
    const form = useForm({ enrollment_id: '' });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.post('/certifications');
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Process Certification" />
            <main className="max-w-2xl space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Process Certification Outcome</h1>
                    <p className="text-muted-foreground mt-1">The assessment score is compared with the course passing grade. Passing enrollments receive a generated certificate number.</p>
                </div>
                <form onSubmit={submit} className="space-y-5 rounded-xl border bg-card p-6">
                    <label className="block space-y-2 text-sm font-medium">
                        Enrollment
                        <select className="w-full rounded-md border bg-background px-3 py-2" value={form.data.enrollment_id} onChange={(e) => form.setData('enrollment_id', e.target.value)} required>
                            <option value="">Select a trainee enrollment</option>
                            {enrollments.map((enrollment) => (
                                <option key={enrollment.id} value={enrollment.id}>
                                    {enrollment.trainee?.trainee_name ?? 'Trainee'} — {enrollment.trade_course?.course_name ?? 'Course'} (score {enrollment.assessment_score ?? 'N/A'} / passing {enrollment.trade_course?.passing_grade ?? 'N/A'})
                                </option>
                            ))}
                        </select>
                        <InputError message={form.errors.enrollment_id} />
                    </label>
                    {enrollments.length === 0 && (
                        <p className="text-muted-foreground text-sm">There are no unprocessed enrollments. Add an enrollment and assessment score before processing a certification.</p>
                    )}
                    <div className="flex gap-3">
                        <button disabled={form.processing || enrollments.length === 0} className="rounded-md bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50">Determine outcome</button>
                        <Link href="/certifications" className="rounded-md border px-4 py-2">Cancel</Link>
                    </div>
                </form>
            </main>
        </AppLayout>
    );
}
