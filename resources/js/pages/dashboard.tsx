import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';
import { Award, BookOpen, GraduationCap, RotateCcw, UserRoundCheck, Users } from 'lucide-react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

interface DashboardProps {
    stats: {
        courses: number;
        instructors: number;
        trainees: number;
        enrollments: number;
        certifications: number;
        retakes: number;
    };
    recentCertifications: Array<{
        id: number;
        cert_number: string | null;
        cert_status: string;
        enrollment?: {
            assessment_score: string | null;
            trainee?: { trainee_name: string } | null;
            trade_course?: { course_name: string } | null;
        } | null;
    }>;
}

export default function Dashboard({ stats, recentCertifications }: DashboardProps) {
    const cards = [
        { label: 'Trade courses', value: stats.courses, icon: BookOpen, href: '/trade-courses' },
        { label: 'Instructors', value: stats.instructors, icon: UserRoundCheck, href: '/trade-courses' },
        { label: 'Trainees', value: stats.trainees, icon: Users, href: '/enrollments' },
        { label: 'Enrollments', value: stats.enrollments, icon: GraduationCap, href: '/enrollments' },
        { label: 'Certifications issued', value: stats.certifications, icon: Award, href: '/certifications' },
        { label: 'Needs retake', value: stats.retakes, icon: RotateCcw, href: '/certifications' },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <div className="flex flex-col gap-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Vocational Training Dashboard</h1>
                    <p className="text-muted-foreground mt-1">Overview of courses, enrollments, and certification outcomes.</p>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    {cards.map(({ label, value, icon: Icon, href }) => (
                        <Link key={label} href={href} className="group rounded-xl border bg-card p-5 transition-colors hover:border-primary/50">
                            <div className="flex items-center justify-between">
                                <p className="text-muted-foreground text-sm">{label}</p>
                                <Icon className="text-muted-foreground size-5 transition-colors group-hover:text-primary" />
                            </div>
                            <p className="mt-3 text-3xl font-semibold">{value}</p>
                        </Link>
                    ))}
                </div>

                <div className="flex flex-wrap gap-3">
                    <Link href="/trade-courses" className="rounded-md bg-primary px-4 py-2 text-primary-foreground">Manage trade courses</Link>
                    <Link href="/enrollments" className="rounded-md border px-4 py-2">Manage enrollments</Link>
                    <Link href="/certifications" className="rounded-md border px-4 py-2">View certifications</Link>
                </div>

                <section className="rounded-xl border bg-card p-5">
                    <h2 className="text-lg font-semibold">Recent certification outcomes</h2>
                    {recentCertifications.length === 0 ? (
                        <p className="text-muted-foreground mt-4 text-sm">No certification outcomes recorded yet.</p>
                    ) : (
                        <div className="mt-4 overflow-x-auto">
                            <table className="w-full text-left text-sm">
                                <thead className="border-b text-muted-foreground">
                                    <tr>
                                        <th className="py-2 pr-4">Trainee</th>
                                        <th className="py-2 pr-4">Course</th>
                                        <th className="py-2 pr-4">Assessment score</th>
                                        <th className="py-2 pr-4">Certificate</th>
                                        <th className="py-2">Outcome</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {recentCertifications.map((certification) => (
                                        <tr key={certification.id} className="border-b last:border-0">
                                            <td className="py-3 pr-4">{certification.enrollment?.trainee?.trainee_name ?? 'N/A'}</td>
                                            <td className="py-3 pr-4">{certification.enrollment?.trade_course?.course_name ?? 'N/A'}</td>
                                            <td className="py-3 pr-4">{certification.enrollment?.assessment_score ?? 'Not recorded'}</td>
                                            <td className="py-3 pr-4">{certification.cert_number ?? 'Not issued'}</td>
                                            <td className="py-3">
                                                <span className={`rounded-full px-2.5 py-1 text-xs font-medium ${certification.cert_status === 'Certified' ? 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200'}`}>
                                                    {certification.cert_status}
                                                </span>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </section>
            </div>
        </AppLayout>
    );
}
