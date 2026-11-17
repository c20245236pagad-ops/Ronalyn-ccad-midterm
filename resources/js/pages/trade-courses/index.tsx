import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';

interface Course {
    id: number;
    course_name: string;
    training_hours: number;
    passing_grade: string;
    instructor?: { instructor_name: string } | null;
}

interface Props {
    courses: {
        data: Course[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Trade Courses', href: '/trade-courses' },
];

export default function TradeCoursesIndex({ courses }: Props) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Trade Courses" />
            <main className="space-y-6 p-4">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 className="text-2xl font-semibold">Trade Courses</h1>
                        <p className="text-muted-foreground mt-1">Manage short courses and passing requirements.</p>
                    </div>
                    <Link href="/trade-courses/create" className="rounded-md bg-primary px-4 py-2 text-primary-foreground">
                        Add course
                    </Link>
                </div>

                <div className="overflow-x-auto rounded-xl border bg-card">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b text-muted-foreground">
                            <tr>
                                <th className="p-3">Course</th>
                                <th className="p-3">Instructor</th>
                                <th className="p-3">Hours</th>
                                <th className="p-3">Passing grade</th>
                                <th className="p-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {courses.data.length ? courses.data.map((course) => (
                                <tr key={course.id} className="border-b last:border-0">
                                    <td className="p-3 font-medium">{course.course_name}</td>
                                    <td className="p-3">{course.instructor?.instructor_name ?? 'N/A'}</td>
                                    <td className="p-3">{course.training_hours}</td>
                                    <td className="p-3">{course.passing_grade}%</td>
                                    <td className="p-3">
                                        <Link href={`/trade-courses/${course.id}/edit`} className="text-primary underline-offset-4 hover:underline">
                                            Edit
                                        </Link>
                                    </td>
                                </tr>
                            )) : (
                                <tr><td className="text-muted-foreground p-6 text-center" colSpan={5}>No courses yet. Add a course to get started.</td></tr>
                            )}
                        </tbody>
                    </table>
                </div>

                <nav className="flex flex-wrap gap-2" aria-label="Pagination">
                    {courses.links.map((link, index) => link.url ? (
                        <Link key={index} href={link.url} className={`rounded border px-3 py-1 text-sm ${link.active ? 'bg-primary text-primary-foreground' : ''}`} dangerouslySetInnerHTML={{ __html: link.label }} />
                    ) : (
                        <span key={index} className="text-muted-foreground rounded border px-3 py-1 text-sm" dangerouslySetInnerHTML={{ __html: link.label }} />
                    ))}
                </nav>
            </main>
        </AppLayout>
    );
}
