import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';

interface Certification {
    id: number;
    cert_number: string | null;
    issue_date: string | null;
    cert_status: string;
    enrollment?: {
        trainee?: { trainee_name: string } | null;
        trade_course?: { course_name: string } | null;
    } | null;
}

interface Props {
    certifications: {
        data: Certification[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Certifications', href: '/certifications' },
];

export default function CertificationsIndex({ certifications }: Props) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Certifications" />
            <main className="space-y-6 p-4">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 className="text-2xl font-semibold">Certifications</h1>
                        <p className="text-muted-foreground mt-1">Review outcomes generated from assessment scores and passing grades.</p>
                    </div>
                    <Link href="/certifications/create" className="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                        Process enrollment
                    </Link>
                </div>

                <div className="overflow-x-auto rounded-xl border bg-card">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b text-muted-foreground">
                            <tr>
                                <th className="p-3">Trainee</th>
                                <th className="p-3">Course</th>
                                <th className="p-3">Certificate number</th>
                                <th className="p-3">Issue date</th>
                                <th className="p-3">Outcome</th>
                                <th className="p-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {certifications.data.length ? certifications.data.map((certification) => (
                                <tr key={certification.id} className="border-b last:border-0">
                                    <td className="p-3">{certification.enrollment?.trainee?.trainee_name ?? 'N/A'}</td>
                                    <td className="p-3">{certification.enrollment?.trade_course?.course_name ?? 'N/A'}</td>
                                    <td className="p-3">{certification.cert_number ?? 'Not issued'}</td>
                                    <td className="p-3">{certification.issue_date ?? '—'}</td>
                                    <td className="p-3">
                                        <span className={`rounded-full px-2.5 py-1 text-xs font-medium ${certification.cert_status === 'Certified' ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200'}`}>
                                            {certification.cert_status}
                                        </span>
                                    </td>
                                    <td className="p-3">
                                        <Link href={`/certifications/${certification.id}/edit`} className="text-primary underline-offset-4 hover:underline">Edit</Link>
                                    </td>
                                </tr>
                            )) : (
                                <tr><td className="text-muted-foreground p-6 text-center" colSpan={6}>No outcomes recorded yet.</td></tr>
                            )}
                        </tbody>
                    </table>
                </div>

                <nav className="flex flex-wrap gap-2" aria-label="Pagination">
                    {certifications.links.map((link, index) => link.url ? (
                        <Link key={index} href={link.url} className={`rounded border px-3 py-1 text-sm ${link.active ? 'bg-primary text-primary-foreground' : ''}`} dangerouslySetInnerHTML={{ __html: link.label }} />
                    ) : (
                        <span key={index} className="text-muted-foreground rounded border px-3 py-1 text-sm" dangerouslySetInnerHTML={{ __html: link.label }} />
                    ))}
                </nav>
            </main>
        </AppLayout>
    );
}
