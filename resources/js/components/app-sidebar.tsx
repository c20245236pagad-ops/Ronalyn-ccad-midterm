<<<<<<< HEAD
=======
import { NavFooter } from '@/components/nav-footer';
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/react';
<<<<<<< HEAD
import { Award, BookOpen, GraduationCap, LayoutGrid } from 'lucide-react';
=======
import { BookOpen, Folder, LayoutGrid } from 'lucide-react';
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
import AppLogo from './app-logo';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        url: '/dashboard',
        icon: LayoutGrid,
    },
<<<<<<< HEAD
    {
        title: 'Trade Courses',
        url: '/trade-courses',
        icon: BookOpen,
    },
    {
        title: 'Enrollments',
        url: '/enrollments',
        icon: GraduationCap,
    },
    {
        title: 'Certifications',
        url: '/certifications',
        icon: Award,
    },
=======
];

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        url: 'https://github.com/laravel/react-starter-kit',
        icon: Folder,
    },
    {
        title: 'Documentation',
        url: 'https://laravel.com/docs/starter-kits',
        icon: BookOpen,
    },
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
];

export function AppSidebar() {
    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href="/dashboard" prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
<<<<<<< HEAD
=======
                <NavFooter items={footerNavItems} className="mt-auto" />
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
