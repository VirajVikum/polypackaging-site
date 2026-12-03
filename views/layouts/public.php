<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$navItems = [
    ['title' => 'Home', 'href' => '/'],
    ['title' => 'About Us', 'href' => '/aboutus'],
    ['title' => 'Products', 'href' => '/products'],
    ['title' => 'News and Events', 'href' => '/news-events'],
    ['title' => 'Careers', 'href' => '/careers'],
    ['title' => 'Branches', 'href' => '/branches'],
    ['title' => 'Contact Us', 'href' => '/contact'],
];
$navTypes = fetch_all('SELECT t.id, t.name, t.slug, (SELECT p.slug FROM products p WHERE p.product_type_id = t.id ORDER BY p.id LIMIT 1) AS first_product_slug FROM product_types t ORDER BY t.name');
$navBranches = fetch_all('SELECT id, name, slug FROM branches ORDER BY name');
$navAddress = fetch_all('SELECT address FROM branches ORDER BY id LIMIT 1')[0]['address'] ?? '';
$navEmail = (string) site_setting('site.support_email', config('support_email'));
$navPhone = (string) site_setting('site.support_phone', config('support_phone'));
$navPhoneHref = preg_replace('/[^0-9+]/', '', $navPhone) ?? '';
$user = auth_user();
$flash = pull_flash();
$errors = pull_errors();
$logoPath = 'M17.2 5.63325L8.6 0.855469L0 5.63325V32.1434L16.2 41.1434L32.4 32.1434V23.699L40 19.4767V9.85547L31.4 5.07769L22.8 9.85547V18.2999L17.2 21.411V5.63325ZM38 18.2999L32.4 21.411V15.2545L38 12.1434V18.2999ZM36.9409 10.4439L31.4 13.5221L25.8591 10.4439L31.4 7.36561L36.9409 10.4439ZM24.8 18.2999V12.1434L30.4 15.2545V21.411L24.8 18.2999ZM23.8 20.0323L29.3409 23.1105L16.2 30.411L10.6591 27.3328L23.8 20.0323ZM7.6 27.9212L15.2 32.1434V38.2999L2 30.9666V7.92116L7.6 11.0323V27.9212ZM8.6 9.29991L3.05913 6.22165L8.6 3.14339L14.1409 6.22165L8.6 9.29991ZM30.4 24.8101L17.2 32.1434V38.2999L30.4 30.9666V24.8101ZM9.6 11.0323L15.2 7.92117V22.5221L9.6 25.6333V11.0323Z';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? site_setting('site.app_name', config('app_name'))) ?> - <?= e(site_setting('site.app_name', config('app_name'))) ?></title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Michroma&family=Montserrat:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/custom.css')) ?>">
    <script>
        (function () {
            var saved = localStorage.getItem('appearance') || 'system';
            var dark = saved === 'dark' || (saved === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            if (dark) document.documentElement.classList.add('dark');
        })();
    </script>
</head>
<body class="font-sans antialiased">
<div id="site-header" class="sticky top-0 z-40 w-full bg-black/80 border-b border-sidebar-border/80 shadow-none">
    <div class="flex items-center w-full px-4 md:px-8 h-12">
        <div class="nav-contact">
            <?php if ($navAddress !== ''): ?>
                <span class="nav-contact__item" title="<?= e($navAddress) ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                    <span class="nav-contact__address"><?= e($navAddress) ?></span>
                </span>
            <?php endif; ?>
            <?php if ($navEmail !== ''): ?>
                <a href="mailto:<?= e($navEmail) ?>" class="nav-contact__item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-10 6L2 7"></path></svg>
                    <span><?= e($navEmail) ?></span>
                </a>
            <?php endif; ?>
            <?php if ($navPhone !== ''): ?>
                <a href="tel:<?= e($navPhoneHref) ?>" class="nav-contact__item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.9.33 1.78.62 2.63a2 2 0 0 1-.45 2.11L8 9.73a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.85.29 1.73.5 2.63.62A2 2 0 0 1 22 16.92z"></path></svg>
                    <span><?= e($navPhone) ?></span>
                </a>
            <?php endif; ?>
        </div>
        <div class="flex items-center space-x-2 ml-auto">
            <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" class="group h-10 w-10 flex items-center justify-center rounded-full hover:bg-cyan-400/10 transition" aria-label="YouTube">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="4"></rect><path d="M10 9l5 3-5 3z" fill="white" stroke="none"></path></svg>
            </a>
            <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="group h-10 w-10 flex items-center justify-center rounded-full hover:bg-red-100 transition" aria-label="Facebook">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="blue"><path d="M14 8h3V4h-3c-2.2 0-4 1.8-4 4v2H8v4h3v6h4v-6h3l1-4h-4V8c0-.6.4-1 1-1z"></path></svg>
            </a>
            <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" class="group h-10 w-10 flex items-center justify-center rounded-full hover:bg-red-100 transition" aria-label="LinkedIn">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="#0a66c2"><rect x="2" y="2" width="20" height="20" rx="3"></rect><text x="12" y="17" font-size="13" font-weight="bold" text-anchor="middle" fill="white">in</text></svg>
            </a>
        </div>
    </div>

    <div class="flex h-20 items-center w-full px-4 md:px-8 transition-all duration-300">
        <button type="button" id="mobile-menu-button" class="lg:hidden mr-2 rounded-md p-2 text-white" aria-label="Open navigation menu">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>

        <a href="/" class="flex items-center space-x-2 group" aria-label="Home">
            <div class="flex aspect-square size-8 items-center justify-center rounded-md bg-sidebar-primary text-sidebar-primary-foreground">
                <svg class="size-5 fill-current text-white" viewBox="0 0 40 42" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="<?= e($logoPath) ?>"></path></svg>
            </div>
            <div class="ml-1 grid flex-1 text-left text-sm">
                <span class="mb-0.5 truncate leading-tight font-semibold text-white"><?= e(site_setting('site.app_name', 'Polypackaging pvt ltd')) ?></span>
            </div>
        </a>

        <div class="ml-auto flex items-center space-x-2">
            <nav class="hidden lg:flex h-full items-stretch">
                <ul class="flex h-full items-stretch space-x-1 list-none">
                    <?php foreach ($navItems as $item): ?>
                        <?php
                        $isActive = $item['href'] === '/' ? $currentPath === '/' : str_starts_with($currentPath, $item['href']);
                        $linkClasses = 'px-4 py-2 rounded-lg font-medium transition-all duration-200 text-white hover:bg-red-100 hover:text-red-600 focus-visible:ring-2 focus-visible:ring-red-600';
                        ?>
                        <li class="relative flex h-full items-center">
                            <?php if ($item['title'] === 'Products' && $navTypes !== []): ?>
                                <button type="button" class="nav-dropdown-toggle <?= e($linkClasses) ?> flex items-center gap-1" data-dropdown="products-dropdown">
                                    Products
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 8l5 5 5-5"></path></svg>
                                </button>
                                <div id="products-dropdown" class="nav-dropdown hidden absolute top-full left-0 z-50 mt-0 w-48 rounded-md bg-white p-2 shadow-lg">
                                    <?php foreach ($navTypes as $type): ?>
                                        <a href="<?= e($type['first_product_slug'] ? '/products/' . $type['first_product_slug'] : '/products?type=' . $type['slug']) ?>" class="block px-3 py-2 rounded-md text-sm font-medium text-black hover:bg-red-50 hover:text-red-600 transition-colors"><?= e($type['name']) ?></a>
                                    <?php endforeach; ?>
                                </div>
                            <?php elseif ($item['title'] === 'Branches' && $navBranches !== []): ?>
                                <button type="button" class="nav-dropdown-toggle <?= e($linkClasses) ?> flex items-center gap-1" data-dropdown="branches-dropdown">
                                    Branches
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 8l5 5 5-5"></path></svg>
                                </button>
                                <div id="branches-dropdown" class="nav-dropdown hidden absolute top-full left-0 z-50 mt-0 w-48 rounded-md bg-white p-2 shadow-lg">
                                    <?php foreach ($navBranches as $branch): ?>
                                        <a href="/branches/<?= e($branch['slug']) ?>" class="block px-3 py-2 rounded-md text-sm font-medium text-black hover:bg-red-50 hover:text-red-600 transition-colors"><?= e($branch['name']) ?></a>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <a href="<?= e($item['href']) ?>" class="<?= e($linkClasses) ?><?= $isActive ? ' bg-white/10 shadow-inner' : '' ?>"><?= e($item['title']) ?></a>
                            <?php endif; ?>
                            <?php if ($isActive): ?><div class="absolute bottom-0 left-2 right-2 h-1 rounded bg-red-600"></div><?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <?php if ($user !== null): ?>
                <div class="relative ml-1">
                    <button type="button" id="user-menu-button" class="flex size-10 items-center justify-center rounded-full bg-white/20 text-sm font-semibold text-white" aria-label="Account menu">
                        <?= e(strtoupper(mb_substr($user['name'], 0, 1))) ?>
                    </button>
                    <div id="user-menu" class="nav-dropdown hidden absolute right-0 top-full z-50 mt-2 w-56 rounded-md bg-white p-2 shadow-lg">
                        <div class="border-b px-2 py-2 text-sm">
                            <div class="font-semibold text-black"><?= e($user['name']) ?></div>
                            <div class="text-xs text-gray-500"><?= e($user['email']) ?></div>
                        </div>
                        <?php if (is_admin()): ?><a href="/admin/dashboard" class="block px-2 py-2 text-sm text-black hover:bg-red-50">Admin panel</a><?php endif; ?>
                        <a href="/settings/profile" class="block px-2 py-2 text-sm text-black hover:bg-red-50">Settings</a>
                        <form method="post" action="/logout">
                            <?= csrf_field() ?>
                            <button type="submit" class="block w-full px-2 py-2 text-left text-sm text-black hover:bg-red-50">Log out</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <a href="/login" class="ml-1 px-4 py-2 rounded-lg font-medium text-white hover:bg-white/10">Log in</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="mobile-menu" class="fixed inset-0 z-50 hidden">
    <div class="mobile-menu-backdrop absolute inset-0 bg-black/50" data-close-mobile-menu></div>
    <div class="relative h-full w-72 max-w-[85%] overflow-y-auto bg-white p-4 shadow-xl">
        <div class="mb-6 flex items-center justify-between">
            <svg class="size-8 fill-current text-red-600" viewBox="0 0 40 42" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="<?= e($logoPath) ?>"></path></svg>
            <button type="button" class="text-2xl text-black" aria-label="Close menu" data-close-mobile-menu>&times;</button>
        </div>
        <nav class="flex flex-col space-y-4 text-sm">
            <?php foreach ($navItems as $item): ?>
                <div>
                    <a href="<?= e($item['href']) ?>" class="font-medium text-black hover:text-red-600"><?= e($item['title']) ?></a>
                    <?php if ($item['title'] === 'Products'): ?>
                        <div class="mt-2 flex flex-col space-y-2 pl-4">
                            <?php foreach ($navTypes as $type): ?>
                                <a href="<?= e($type['first_product_slug'] ? '/products/' . $type['first_product_slug'] : '/products?type=' . $type['slug']) ?>" class="text-sm text-gray-600 hover:text-red-600"><?= e($type['name']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif ($item['title'] === 'Branches'): ?>
                        <div class="mt-2 flex flex-col space-y-2 pl-4">
                            <?php foreach ($navBranches as $branch): ?>
                                <a href="/branches/<?= e($branch['slug']) ?>" class="text-sm text-gray-600 hover:text-red-600"><?= e($branch['name']) ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <?php if ($user !== null): ?>
                <?php if (is_admin()): ?><a href="/admin/dashboard" class="font-medium text-black hover:text-red-600">Admin panel</a><?php endif; ?>
                <a href="/settings/profile" class="font-medium text-black hover:text-red-600">Settings</a>
                <form method="post" action="/logout"><?= csrf_field() ?><button type="submit" class="font-medium text-black hover:text-red-600">Log out</button></form>
            <?php endif; ?>
        </nav>
    </div>
</div>

<?php if ($flash !== [] || $errors !== []): ?>
    <div class="fixed right-4 top-32 z-50 w-80 max-w-[calc(100%-2rem)]" id="flash-messages">
        <?php if ($flash !== []): ?>
            <div class="mb-2 rounded-lg border p-4 shadow-lg <?= $flash['type'] === 'error' ? 'border-red-300 bg-red-50 text-red-700' : 'border-green-300 bg-green-50 text-green-700' ?>">
                <div class="flex items-start justify-between gap-4">
                    <span class="text-sm"><?= e($flash['message']) ?></span>
                    <button type="button" class="text-lg leading-none" data-dismiss-flash aria-label="Dismiss">&times;</button>
                </div>
                <?php $debugLink = pull_debug_mail_link(); ?>
                <?php if ($debugLink !== null): ?>
                    <a class="mt-2 block text-sm underline" href="<?= e($debugLink['url']) ?>">Open <?= e($debugLink['label']) ?> link (local development)</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if ($errors !== []): ?>
            <div class="rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-700 shadow-lg">
                <ul class="list-disc space-y-1 pl-5">
                    <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<main class="w-full bg-(--background) text-(--foreground)">
    <?= $content ?>
</main>

<?php if ($currentPath !== '/contact'): ?>
<a href="/contact" class="floating-contact" aria-label="Contact us">
    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
    </svg>
    <span class="floating-contact__label">Contact Us</span>
</a>
<?php endif; ?>

<footer class="py-8 sm:py-10 md:py-12 text-center border-t bg-(--primary) text-(--primary-foreground) w-full px-2 sm:px-4 md:px-0">
    <h2 class="text-xl sm:text-2xl font-bold mb-2 text-(--secondary)">Contact Us</h2>
    <p class="max-w-2xl mx-auto text-sm sm:text-base">Email: <?= e(site_setting('site.support_email', config('support_email'))) ?> | Phone: <?= e(site_setting('site.support_phone', config('support_phone'))) ?></p>
</footer>

<dialog id="greeting-modal" class="greeting-modal">
    <div class="max-h-[90vh] overflow-y-auto p-5 sm:p-8">
        <h2 class="mb-1 text-xl font-bold">Welcome!</h2>
        <p class="text-sm text-gray-600">We&rsquo;re glad to have you here.</p>
        <div class="landing-slider mt-6 flex flex-col items-center">
            <div class="relative h-48 w-48 sm:h-80 sm:w-80">
                <?php
                $landingImages = [
                    ['src' => '/images/landing-modal/Recycle.png', 'alt' => 'Eco Friendly Recycling'],
                    ['src' => '/images/landing-modal/new-year.png', 'alt' => 'New Year Celebration'],
                    ['src' => '/images/landing-modal/vesak.png', 'alt' => 'Vesak Festival'],
                ];
                foreach ($landingImages as $index => $image): ?>
                    <img class="landing-slide h-full w-full object-contain drop-shadow-lg transition-all duration-500 <?= $index === 0 ? '' : 'hidden' ?>" src="<?= e($image['src']) ?>" alt="<?= e($image['alt']) ?>" data-landing-slide>
                <?php endforeach; ?>
                <button type="button" class="landing-prev absolute left-0 top-1/2 -translate-y-1/2 rounded-full border border-gray-200 bg-white/70 px-2 py-1 text-xl shadow" aria-label="Previous image">&lsaquo;</button>
                <button type="button" class="landing-next absolute right-0 top-1/2 -translate-y-1/2 rounded-full border border-gray-200 bg-white/70 px-2 py-1 text-xl shadow" aria-label="Next image">&rsaquo;</button>
            </div>
            <div class="mt-2 flex gap-2">
                <?php foreach ($landingImages as $index => $image): ?>
                    <button type="button" class="landing-dot h-2.5 w-2.5 rounded-full <?= $index === 0 ? 'bg-red-600' : 'bg-gray-300' ?>" data-landing-dot="<?= $index ?>" aria-label="Go to image <?= $index + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
        <form method="dialog" class="mt-6"><button class="w-full rounded bg-red-600 py-2 font-semibold text-white hover:bg-red-700">Close</button></form>
    </div>
</dialog>

<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
