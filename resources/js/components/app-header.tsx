import { Link, usePage } from '@inertiajs/react';
import React, { useEffect, useState } from 'react';
import { Menu, Youtube, Facebook, Linkedin, ChevronDown } from 'lucide-react';
import AppLogo from '@/components/app-logo';
import AppLogoIcon from '@/components/app-logo-icon';
import { Breadcrumbs } from '@/components/breadcrumbs';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Sheet,
    SheetContent,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import {
    Tooltip,
    TooltipContent,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import { UserMenuContent } from '@/components/user-menu-content';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { useInitials } from '@/hooks/use-initials';
import { cn, toUrl } from '@/lib/utils';
import type { BreadcrumbItem, NavItem } from '@/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
};

const mainNavItems: NavItem[] = [
    { title: 'Home', href: '/' },
    { title: 'About Us', href: '/aboutus' },
    { title: 'Products', href: '/products' },
    { title: 'News and Events', href: '/news-events' },
    { title: 'Careers', href: '/careers' },
    { title: 'Branches', href: '/branches' },
    { title: 'Contact Us', href: '/contact' },
];

const rightNavItems: NavItem[] = [
    // {
    //     title: 'Repository',
    //     href: 'https://github.com/laravel/react-starter-kit',
    //     icon: Folder,
    // },
    // {
    //     title: 'Documentation',
    //     href: 'https://laravel.com/docs/starter-kits#react',
    //     icon: BookOpen,
    // },
];

export function AppHeader({ breadcrumbs = [] }: Props) {
        const [showNav, setShowNav] = useState(true);
        const [productTypes, setProductTypes] = useState<Array<{ id: number; name: string; slug: string; firstProductSlug?: string }>>([]);
        const [branches, setBranches] = useState<Array<{ id: number; name: string; slug: string }>>([]);
        const [isProductDropdownOpen, setIsProductDropdownOpen] = useState(false);
        const [isBranchesDropdownOpen, setIsBranchesDropdownOpen] = useState(false);
        const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
        const lastScrollY = React.useRef(window.scrollY);
        const lastDirection = React.useRef<'up' | 'down' | null>(null);
        const lastToggleY = React.useRef(window.scrollY);
        const HIDE_THRESHOLD = 60;
        const SHOW_THRESHOLD = 60;

        useEffect(() => {
            const onScroll = () => {
                const currentScrollY = window.scrollY;
                if (currentScrollY <= 0) {
                    setShowNav(true);
                    lastDirection.current = null;
                    lastToggleY.current = 0;
                    lastScrollY.current = 0;
                    return;
                }
                const direction = currentScrollY > lastScrollY.current ? 'down' : 'up';
                if (direction !== lastDirection.current) {
                    lastToggleY.current = currentScrollY;
                    lastDirection.current = direction;
                }
                if (
                    direction === 'down' &&
                    showNav &&
                    currentScrollY - lastToggleY.current > HIDE_THRESHOLD
                ) {
                    setShowNav(false);
                } else if (
                    direction === 'up' &&
                    !showNav &&
                    lastToggleY.current - currentScrollY > SHOW_THRESHOLD
                ) {
                    setShowNav(true);
                }
                lastScrollY.current = currentScrollY;
            };
            window.addEventListener('scroll', onScroll);
            return () => window.removeEventListener('scroll', onScroll);
        }, [showNav]);

        useEffect(() => {
            fetch('/products/api/types')
                .then(res => res.json())
                .then(data => {
                    console.log('Product types API response:', data);
                    setProductTypes(data);
                })
                .catch(err => console.error('Failed to fetch product types:', err));

            fetch('/branches/api/list')
                .then(res => res.json())
                .then(data => {
                    console.log('Branches API response:', data);
                    setBranches(data);
                })
                .catch(err => console.error('Failed to fetch branches:', err));
        }, []);
    const page = usePage();
    const { auth } = page.props;
    const getInitials = useInitials();
    const { isCurrentUrl, whenCurrentUrl } = useCurrentUrl();

    return (
        <>
            {showNav && (
                <div className="sticky top-0 z-40 w-full bg-(--primary) border-b border-sidebar-border/80 shadow-lg">
                    {/* First line: Social Media Icons */}
                    <div className="flex items-center w-full px-4 md:px-8 h-12">
                        <div className="flex items-center space-x-2 ml-auto">
                            <a
                                href="https://www.youtube.com/"
                                target="_blank"
                                rel="noopener noreferrer"
                                className="group h-10 w-10 flex items-center justify-center rounded-full hover:bg-cyan-400/10 transition"
                                aria-label="YouTube"
                            >
                                <Youtube className="size-6 text-white group-hover:scale-110 transition-transform" />
                            </a>
                            <a
                                href="https://www.facebook.com/"
                                target="_blank"
                                rel="noopener noreferrer"
                                className="group h-10 w-10 flex items-center justify-center rounded-full hover:bg-red-100 transition"
                                aria-label="Facebook"
                            >
                                <Facebook className="size-6 text-blue-500 group-hover:scale-110 transition-transform" />
                            </a>
                            <a
                                href="https://www.linkedin.com/"
                                target="_blank"
                                rel="noopener noreferrer"
                                className="group h-10 w-10 flex items-center justify-center rounded-full hover:bg-red-100 transition"
                                aria-label="LinkedIn"
                            >
                                <Linkedin className="size-6 text-blue-700 group-hover:scale-110 transition-transform" />
                            </a>
                        </div>
                    </div>
                    {/* Second line: Navigation and other header content */}
                    <div className="flex h-20 items-center w-full px-4 md:px-8 transition-all duration-300">
                        {/* Mobile Menu */}
                        <div className="lg:hidden">
                            <Sheet open={isMobileMenuOpen} onOpenChange={setIsMobileMenuOpen}>
                                <SheetTrigger asChild>
                                    <Button
                                        variant="ghost"
                                        size="icon"
                                        className="mr-2 h-8.5 w-8.5"
                                    >
                                        <Menu className="h-5 w-5" />
                                    </Button>
                                </SheetTrigger>
                                <SheetContent
                                    side="left"
                                    className="flex h-full w-64 flex-col items-stretch justify-between bg-white/95 border-r border-red-200"
                                >
                                    <SheetTitle className="sr-only">
                                        Navigation menu
                                    </SheetTitle>
                                    <SheetHeader className="flex justify-start text-left">
                                        <AppLogoIcon className="h-6 w-6 fill-current text-black dark:text-white" />
                                    </SheetHeader>
                                    <div className="flex h-full flex-1 flex-col space-y-4 p-4">
                                        <div className="flex h-full flex-col justify-between text-sm">
                                            <div className="flex flex-col space-y-4">
                                                {mainNavItems.map((item) => (
                                                    <div key={item.title}>
                                                        {item.title === 'Products' ? (
                                                            <div className="flex flex-col space-y-2">
                                                                <Link
                                                                    href={item.href}
                                                                    onClick={() => setIsMobileMenuOpen(false)}
                                                                    className="flex items-center space-x-2 font-medium"
                                                                >
                                                                    {item.icon && (
                                                                        <item.icon className="h-5 w-5" />
                                                                    )}
                                                                    <span>{item.title}</span>
                                                                </Link>
                                                                {productTypes.length > 0 && (
                                                                    <div className="flex flex-col space-y-2 pl-4">
                                                                        {productTypes.map((type) => (
                                                                            <Link
                                                                                key={type.id}
                                                                                href={type.firstProductSlug ? `/products/${type.firstProductSlug}` : `/products?type=${type.slug}`}
                                                                                onClick={() => setIsMobileMenuOpen(false)}
                                                                                className="flex items-center space-x-2 text-sm text-gray-600 hover:text-red-600"
                                                                            >
                                                                                <span>{type.name}</span>
                                                                            </Link>
                                                                        ))}
                                                                    </div>
                                                                )}
                                                            </div>
                                                        ) : item.title === 'Branches' ? (
                                                            <div className="flex flex-col space-y-2">
                                                                <Link
                                                                    href={item.href}
                                                                    onClick={() => setIsMobileMenuOpen(false)}
                                                                    className="flex items-center space-x-2 font-medium"
                                                                >
                                                                    {item.icon && (
                                                                        <item.icon className="h-5 w-5" />
                                                                    )}
                                                                    <span>{item.title}</span>
                                                                </Link>
                                                                {branches.length > 0 && (
                                                                    <div className="flex flex-col space-y-2 pl-4">
                                                                        {branches.map((branch) => (
                                                                            <Link
                                                                                key={branch.id}
                                                                                href={`/branches/${branch.slug}`}
                                                                                onClick={() => setIsMobileMenuOpen(false)}
                                                                                className="flex items-center space-x-2 text-sm text-gray-600 hover:text-red-600"
                                                                            >
                                                                                <span>{branch.name}</span>
                                                                            </Link>
                                                                        ))}
                                                                    </div>
                                                                )}
                                                            </div>
                                                        ) : (
                                                            <Link
                                                                href={item.href}
                                                                onClick={() => setIsMobileMenuOpen(false)}
                                                                className="flex items-center space-x-2 font-medium"
                                                            >
                                                                {item.icon && (
                                                                    <item.icon className="h-5 w-5" />
                                                                )}
                                                                <span>{item.title}</span>
                                                            </Link>
                                                        )}
                                                    </div>
                                                ))}
                                            </div>

                                            <div className="flex flex-col space-y-4">
                                                {rightNavItems.map((item) => (
                                                    <a
                                                        key={item.title}
                                                        href={toUrl(item.href)}
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        className="flex items-center space-x-2 font-medium"
                                                    >
                                                        {item.icon && (
                                                            <item.icon className="h-5 w-5" />
                                                        )}
                                                        <span>{item.title}</span>
                                                    </a>
                                                ))}
                                            </div>
                                        </div>
                                    </div>
                                </SheetContent>
                            </Sheet>
                        </div>

                        <Link
                            href="/"
                            prefetch
                            className="flex items-center space-x-2 group"
                            aria-label="Home"
                        >
                            <AppLogo />
                            <span className="sr-only">Home</span>
                        </Link>

                        {/* Desktop Navigation */}
                        <div className="ml-6 hidden h-full items-center space-x-2 lg:flex">
                            
                        </div>

                        <div className="ml-auto flex items-center space-x-2">
                            <nav className="hidden lg:flex h-full items-stretch">
                                <ul className="flex h-full items-stretch space-x-1 list-none">
                                    {mainNavItems.map((item, index) => (
                                        <li
                                            key={index}
                                            className="relative flex h-full items-center"
                                        >
                                            {item.title === 'Products' && productTypes.length > 0 ? (
                                                <DropdownMenu open={isProductDropdownOpen} onOpenChange={setIsProductDropdownOpen}>
                                                    <DropdownMenuTrigger asChild>
                                                        <button
                                                            className={cn(
                                                                'px-4 py-2 rounded-lg font-medium transition-all duration-200 text-white flex items-center gap-1',
                                                                whenCurrentUrl(
                                                                    item.href,
                                                                    'bg-white/10 text-white shadow-inner',
                                                                ),
                                                                'hover:bg-red-100 hover:text-red-600 focus-visible:ring-2 focus-visible:ring-red-600',
                                                            )}
                                                        >
                                                            {item.title}
                                                            <ChevronDown className="h-4 w-4" />
                                                        </button>
                                                    </DropdownMenuTrigger>
                                                    <DropdownMenuContent align="start" className="w-48">
                                                        <div>
                                                            {productTypes.map((type) => (
                                                                <Link
                                                                    key={type.id}
                                                                    href={type.firstProductSlug ? `/products/${type.firstProductSlug}` : `/products?type=${type.slug}`}
                                                                    onClick={() => setIsProductDropdownOpen(false)}
                                                                    className="block px-3 py-2 rounded-md text-sm font-medium text-foreground hover:bg-accent hover:text-accent-foreground transition-colors"
                                                                >
                                                                    {type.name}
                                                                </Link>
                                                            ))}
                                                        </div>
                                                    </DropdownMenuContent>
                                                </DropdownMenu>
                                            ) : item.title === 'Branches' && branches.length > 0 ? (
                                                <DropdownMenu open={isBranchesDropdownOpen} onOpenChange={setIsBranchesDropdownOpen}>
                                                    <DropdownMenuTrigger asChild>
                                                        <button
                                                            className={cn(
                                                                'px-4 py-2 rounded-lg font-medium transition-all duration-200 text-white flex items-center gap-1',
                                                                whenCurrentUrl(
                                                                    item.href,
                                                                    'bg-white/10 text-white shadow-inner',
                                                                ),
                                                                'hover:bg-red-100 hover:text-red-600 focus-visible:ring-2 focus-visible:ring-red-600',
                                                            )}
                                                        >
                                                            {item.title}
                                                            <ChevronDown className="h-4 w-4" />
                                                        </button>
                                                    </DropdownMenuTrigger>
                                                    <DropdownMenuContent align="start" className="w-48">
                                                        <div>
                                                            {branches.map((branch) => (
                                                                <Link
                                                                    key={branch.id}
                                                                    href={`/branches/${branch.slug}`}
                                                                    onClick={() => setIsBranchesDropdownOpen(false)}
                                                                    className="block px-3 py-2 rounded-md text-sm font-medium text-foreground hover:bg-accent hover:text-accent-foreground transition-colors"
                                                                >
                                                                    {branch.name}
                                                                </Link>
                                                            ))}
                                                        </div>
                                                    </DropdownMenuContent>
                                                </DropdownMenu>
                                            ) : (
                                                <Link
                                                    href={item.href}
                                                    className={cn(
                                                        'px-4 py-2 rounded-lg font-medium transition-all duration-200 text-white',
                                                        whenCurrentUrl(
                                                            item.href,
                                                            'bg-white/10 text-white shadow-inner',
                                                        ),
                                                        'hover:bg-red-100 hover:text-red-600 focus-visible:ring-2 focus-visible:ring-red-600',
                                                    )}
                                                >
                                                    {item.icon && (
                                                        <item.icon className="mr-2 h-4 w-4" />
                                                    )}
                                                    {item.title}
                                                </Link>
                                            )}
                                            {isCurrentUrl(item.href) && (
                                                <div className="absolute bottom-0 left-2 right-2 h-1 rounded bg-red-600"></div>
                                            )}
                                        </li>
                                    ))}
                                </ul>
                            </nav>
                            <div className="ml-1 hidden gap-1 lg:flex">
                                {rightNavItems.map((item) => (
                                    <Tooltip key={item.title}>
                                        <TooltipTrigger asChild>
                                            <a
                                                href={toUrl(item.href)}
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                className="group inline-flex h-9 w-9 items-center justify-center rounded-md bg-transparent p-0 text-sm font-medium text-accent-foreground ring-offset-background transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                                            >
                                                <span className="sr-only">
                                                    {item.title}
                                                </span>
                                                {item.icon && (
                                                    <item.icon className="size-5 opacity-80 group-hover:opacity-100" />
                                                )}
                                            </a>
                                        </TooltipTrigger>
                                        <TooltipContent>
                                            <p>{item.title}</p>
                                        </TooltipContent>
                                    </Tooltip>
                                ))}
                            </div>
                            {/* Only show user avatar/menu if user is admin */}
                            {auth.user?.is_admin && (
                                <DropdownMenu>
                                    <DropdownMenuTrigger asChild>
                                        <Button
                                            variant="ghost"
                                            className="size-10 rounded-full p-1"
                                        >
                                            <Avatar className="size-8 overflow-hidden rounded-full">
                                                <AvatarImage
                                                    src={auth.user?.avatar}
                                                    alt={auth.user?.name}
                                                />
                                                <AvatarFallback className="rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                                    {getInitials(auth.user?.name ?? '')}
                                                </AvatarFallback>
                                            </Avatar>
                                        </Button>
                                    </DropdownMenuTrigger>
                                    <DropdownMenuContent className="w-56" align="end">
                                        <UserMenuContent user={auth.user} />
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            )}
                        </div>
                    </div>
                </div>
            )}
            {breadcrumbs.length > 1 && (
                <div className="flex w-full border-b border-sidebar-border/70">
                    <div className="mx-auto flex h-12 w-full items-center justify-start px-4 text-neutral-500 md:max-w-7xl">
                        <Breadcrumbs breadcrumbs={breadcrumbs} />
                    </div>
                </div>
            )}
        </>
    );
}
