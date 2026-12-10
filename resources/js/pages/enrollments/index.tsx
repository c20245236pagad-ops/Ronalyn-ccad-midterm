import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';

interface Enrollment {
    id: number;
    assessment_score: string | null;
    id: number;
    trainee?: { trainee_name: string } | null;
    trade_course?: { course_name: string; passing_grade: string } | null;
    certification?: { cert_status: string } | null;
}

interface Props {
    enrollments: {
        data: Enrollment[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Enrollments', href: '/enrollments' },
];

export default function EnrollmentsIndex({ enrollments }: Props) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Enrollments" />
            <main className="space-y-6 p-4">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 className="text-2xl font-semibold">Enrollments</h1>
                        <p className="text-muted-foreground mt-1">Manage trainees, courses, and assessment scores.</p>
                    </div>
                    <Link href="/enrollments/create" className="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                        Add enrollment
                    </Link>
                </div>

                <div className="overflow-x-auto rounded-xl border bg-card">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b text-muted-foreground">
                            <tr>
                                <th className="p-3">Trainee</th>
                                <th className="p-3">Trade course</th>
                                <th className="p-3">Assessment score</th>
                                <th className="p-3">Outcome</th>
                                <th className="p-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            {enrollments.data.length ? enrollments.data.map((enrollment) => (
                                <tr key={enrollment.id} className="border-b last:border-0">
                                    <td className="p-3">{enrollment.trainee?.trainee_name ?? 'N/A'}</td>
                                    <td className="p-3">{enrollment.trade_course?.course_name ?? 'N/A'}</td>
                                    <td className="p-3">
                                        {enrollment.assessment_score === null ? (
                                            <span className="text-muted-foreground">Pending assessment</span>
                                        ) : (
                                            <>
                                                <div>{enrollment.assessment_score}%</div>
                                                {enrollment.trade_course && (
                                                    <span className={`text-xs font-medium ${Number(enrollment.assessment_score) >= Number(enrollment.trade_course.passing_grade) ? 'text-green-600 dark:text-green-400' : 'text-amber-600 dark:text-amber-400'}`}>
                                                        {Number(enrollment.assessment_score) >= Number(enrollment.trade_course.passing_grade) ? 'Pass' : 'Needs retake'}
                                                    </span>
                                                )}
                                            </>
                                        )}
                                    </td>
                                    <td className="p-3">
                                        {enrollment.certification?.cert_status ?? (enrollment.assessment_score === null ? 'Assessment pending' : 'Not processed')}
                                    </td>
                                    <td className="p-3">
                                        {enrollment.certification ? (
                                            <span className="text-muted-foreground">Processed</span>
                                        ) : enrollment.assessment_score === null ? (
                                            <Link href={`/enrollments/${enrollment.id}/edit`} className="text-primary underline-offset-4 hover:underline">
                                                Record score
                                            </Link>
                                        ) : (
                                            <Link href="/certifications/create" className="text-primary underline-offset-4 hover:underline">
                                                Process certification
                                            </Link>
                                        )}
                                    </td>
                                </tr>
                            )) : (
                                <tr>
                                    <td className="text-muted-foreground p-6 text-center" colSpan={5}>
                                        No enrollments yet. Add an enrollment to get started.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                <nav className="flex flex-wrap gap-2" aria-label="Pagination">
                    {enrollments.links.map((link, index) => link.url ? (
                        <Link
                            key={index}
                            href={link.url}
                            className={`rounded border px-3 py-1 text-sm ${link.active ? 'bg-primary text-primary-foreground' : ''}`}
                            dangerouslySetInnerHTML={{ __html: link.label }}
                        />
                    ) : (
                        <span
                            key={index}
                            className="text-muted-foreground rounded border px-3 py-1 text-sm"
                            dangerouslySetInnerHTML={{ __html: link.label }}
                        />
                    ))}
                </nav>
            </main>
        </AppLayout>
    );
}
