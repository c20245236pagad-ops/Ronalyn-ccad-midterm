import AppLogoIcon from '@/components/app-logo-icon';
import { Link } from '@inertiajs/react';

interface AuthLayoutProps {
    children: React.ReactNode;
    name?: string;
    title?: string;
    description?: string;
}

export default function AuthSimpleLayout({ children, title, description }: AuthLayoutProps) {
    return (
        <main className="flex min-h-svh items-center justify-center bg-[#0a1222] px-4 py-10 text-white">
            <div className="w-full max-w-[380px]">
                <div className="flex flex-col gap-6">
                    <div className="flex flex-col items-center gap-4 text-center">
                        <Link href={route('home')} className="text-[#8ab4ff] transition-colors hover:text-white">
                            <AppLogoIcon className="size-10 fill-current" />
                            <span className="sr-only">{title}</span>
                        </Link>

                        <div className="space-y-2">
                            <h1 className="text-2xl font-semibold tracking-tight">{title}</h1>
                            <p className="text-sm text-[#aeb9cb]">{description}</p>
                        </div>
                    </div>
                    <div className="text-white">{children}</div>
                </div>
            </div>
        </main>
    );
}
