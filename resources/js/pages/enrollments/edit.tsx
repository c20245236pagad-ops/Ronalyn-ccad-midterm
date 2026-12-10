import InputError from '@/components/input-error';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, useForm } from '@inertiajs/react';
import { type FormEvent } from 'react';

interface Enrollment {
    id: number;
    assessment_score: string | null;
    trainee?: { trainee_name: string } | null;
    trade_course?: { course_name: string; passing_grade: string } | null;
}

export default function EditEnrollment({ enrollment }: { enrollment: Enrollment }) {
    const form = useForm({
        assessment_score: enrollment.assessment_score ?? '',
    });
    const score = Number(form.data.assessment_score);
    const hasScore = form.data.assessment_score !== '' && Number.isFinite(score) && score >= 0 && score <= 100;
    const passingGrade = Number(enrollment.trade_course?.passing_grade);
    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Enrollments', href: '/enrollments' },
        { title: 'Record score', href: `/enrollments/${enrollment.id}/edit` },
    ];

    function submit(event: FormEvent) {
        event.preventDefault();
        form.put(`/enrollments/${enrollment.id}`);
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Record Assessment Score" />
            <main className="max-w-2xl space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Record Assessment Score</h1>
                    <p className="text-muted-foreground mt-1">
                        Enter the score after the trainee completes {enrollment.trade_course?.course_name ?? 'the course'}.
                    </p>
                </div>
                <form onSubmit={submit} className="space-y-5 rounded-xl border bg-card p-6">
                    <div className="space-y-2 text-sm">
                        <p className="font-medium">Trainee</p>
                        <p className="text-muted-foreground">{enrollment.trainee?.trainee_name ?? 'N/A'}</p>
                    </div>
                    <div className="space-y-2 text-sm">
                        <p className="font-medium">Trade course</p>
                        <p className="text-muted-foreground">{enrollment.trade_course?.course_name ?? 'N/A'}</p>
                        <p className="text-muted-foreground text-xs">Passing grade: {passingGrade}%</p>
                    </div>
                    <label className="block space-y-2 text-sm font-medium">
                        Assessment score (%)
                        <input
                            type="number"
                            min="0"
                            max="100"
                            step="0.01"
                            className="w-full rounded-md border bg-background px-3 py-2"
                            value={form.data.assessment_score}
                            onChange={(event) => form.setData('assessment_score', event.target.value)}
                            placeholder="Enter score from 0 to 100"
                            required
                        />
                        <InputError message={form.errors.assessment_score} />
                        {hasScore && (
                            <p
                                aria-live="polite"
                                className={`text-sm font-medium ${score >= passingGrade ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-amber-400'}`}
                            >
                                Result: {score >= passingGrade ? 'Pass' : 'Needs retake'}
                            </p>
                        )}
                    </label>
                    <div className="flex gap-3">
                        <button disabled={form.processing} className="rounded-md bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50">
                            Save score
                        </button>
                        <Link href="/enrollments" className="rounded-md border px-4 py-2">Cancel</Link>
                    </div>
                </form>
            </main>
        </AppLayout>
    );
}
