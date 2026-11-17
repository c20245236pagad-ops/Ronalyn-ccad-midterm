import InputError from '@/components/input-error';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/react';
import { type FormEvent } from 'react';

interface Enrollment {
    id: number;
    assessment_score: string | null;
    trainee?: { trainee_name: string } | null;
    trade_course?: { course_name: string } | null;
}

interface Certification {
    id: number;
    enrollment_id: number;
    cert_number: string | null;
    issue_date: string | null;
    cert_status: string;
}

export default function EditCertification({ certification, enrollments }: { certification: Certification; enrollments: Enrollment[] }) {
    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Certifications', href: '/certifications' },
        { title: 'Edit outcome', href: `/certifications/${certification.id}/edit` },
    ];
    const form = useForm({ enrollment_id: String(certification.enrollment_id) });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.put(`/certifications/${certification.id}`);
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Edit Certification Outcome" />
            <main className="max-w-2xl space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Reprocess Certification Outcome</h1>
                    <p className="text-muted-foreground mt-1">Choose the enrollment to recalculate its outcome and certificate number.</p>
                </div>
                <form onSubmit={submit} className="space-y-5 rounded-xl border bg-card p-6">
                    <label className="block space-y-2 text-sm font-medium">
                        Enrollment
                        <select className="w-full rounded-md border bg-background px-3 py-2" value={form.data.enrollment_id} onChange={(e) => form.setData('enrollment_id', e.target.value)} required>
                            {enrollments.map((enrollment) => (
                                <option key={enrollment.id} value={enrollment.id}>
                                    {enrollment.trainee?.trainee_name ?? 'Trainee'} — {enrollment.trade_course?.course_name ?? 'Course'} (score {enrollment.assessment_score ?? 'N/A'})
                                </option>
                            ))}
                        </select>
                        <InputError message={form.errors.enrollment_id} />
                    </label>
                    <div className="flex gap-3">
                        <button disabled={form.processing} className="rounded-md bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50">Reprocess outcome</button>
                        <Link href="/certifications" className="rounded-md border px-4 py-2">Cancel</Link>
                    </div>
                </form>
            </main>
        </AppLayout>
    );
}
