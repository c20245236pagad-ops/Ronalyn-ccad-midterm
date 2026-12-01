<<<<<<< HEAD
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';
import { Award, BookOpen, GraduationCap } from 'lucide-react';
=======
import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/react';
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

<<<<<<< HEAD
interface DashboardProps {
    stats: {
        courses: number;
        enrollments: number;
        certifications: number;
        retakes: number;
    };
    recentCertifications: Array<{
        id: number;
        cert_number: string | null;
        cert_status: string;
        enrollment?: {
            trainee?: { trainee_name: string } | null;
            trade_course?: { course_name: string } | null;
        } | null;
    }>;
}

export default function Dashboard({ stats, recentCertifications }: DashboardProps) {
    const cards = [
        { label: 'Trade courses', value: stats.courses, icon: BookOpen },
        { label: 'Enrollments', value: stats.enrollments, icon: GraduationCap },
        { label: 'Certifications issued', value: stats.certifications, icon: Award },
        { label: 'Needs retake', value: stats.retakes, icon: GraduationCap },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <div className="flex flex-col gap-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Vocational Training Dashboard</h1>
                    <p className="text-muted-foreground mt-1">Overview of courses, enrollments, and certification outcomes.</p>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    {cards.map(({ label, value, icon: Icon }) => (
                        <div key={label} className="rounded-xl border bg-card p-5">
                            <div className="flex items-center justify-between">
                                <p className="text-muted-foreground text-sm">{label}</p>
                                <Icon className="text-muted-foreground size-5" />
                            </div>
                            <p className="mt-3 text-3xl font-semibold">{value}</p>
                        </div>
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
                                        <th className="py-2 pr-4">Certificate</th>
                                        <th className="py-2">Outcome</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {recentCertifications.map((certification) => (
                                        <tr key={certification.id} className="border-b last:border-0">
                                            <td className="py-3 pr-4">{certification.enrollment?.trainee?.trainee_name ?? 'N/A'}</td>
                                            <td className="py-3 pr-4">{certification.enrollment?.trade_course?.course_name ?? 'N/A'}</td>
                                            <td className="py-3 pr-4">{certification.cert_number ?? 'Not issued'}</td>
                                            <td className="py-3">{certification.cert_status}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </section>
=======
export default function Dashboard() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <div className="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
                <div className="grid auto-rows-min gap-4 md:grid-cols-3">
                    <div className="border-sidebar-border/70 dark:border-sidebar-border relative aspect-video overflow-hidden rounded-xl border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                    <div className="border-sidebar-border/70 dark:border-sidebar-border relative aspect-video overflow-hidden rounded-xl border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                    <div className="border-sidebar-border/70 dark:border-sidebar-border relative aspect-video overflow-hidden rounded-xl border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                </div>
                <div className="border-sidebar-border/70 dark:border-sidebar-border relative min-h-[100vh] flex-1 rounded-xl border md:min-h-min">
                    <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                </div>
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
            </div>
        </AppLayout>
    );
}
