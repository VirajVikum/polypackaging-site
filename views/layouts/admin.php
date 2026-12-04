<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$adminNav = [
    ['title' => 'Dashboard', 'href' => '/admin/dashboard', 'icon' => '▦'],
    ['title' => 'Products', 'href' => '/admin/products', 'icon' => '▣'],
    ['title' => 'Product Types', 'href' => '/admin/product-types', 'icon' => '◫'],
    ['title' => 'Branches', 'href' => '/admin/branches', 'icon' => '◉'],
    ['title' => 'News & Events', 'href' => '/admin/news-events', 'icon' => '▤'],
    ['title' => 'Users', 'href' => '/admin/users', 'icon' => '♙'],
];
$contentNav = [
    ['title' => 'Homepage', 'href' => '/admin/content/home'],
    ['title' => 'About Us', 'href' => '/admin/content/about'],
    ['title' => 'Careers', 'href' => '/admin/content/careers'],
    ['title' => 'Contact', 'href' => '/admin/content/contact'],
    ['title' => 'Site Settings', 'href' => '/admin/content/settings'],
];
$adminUser = auth_user();
$flash = pull_flash();
$errors = pull_errors();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Admin') ?> - <?= e(site_setting('site.app_name', config('app_name'))) ?></title>
    <link rel="icon" href="/favicon.ico" sizes="any">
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
<body class="min-h-screen bg-(--background) text-(--foreground) font-sans antialiased">
<div class="flex min-h-screen flex-col lg:flex-row">
    <aside class="w-full border-b border-(--border) bg-(--card) lg:w-64 lg:border-b-0 lg:border-r">
        <div class="flex items-center justify-between gap-3 px-5 py-4">
            <div>
                <div class="text-lg font-extrabold text-red-600">Polypackaging</div>
                <div class="text-xs text-muted-foreground">Admin panel</div>
            </div>
            <a href="/" class="rounded-full border border-red-600 px-3 py-1 text-xs font-semibold text-red-600 hover:bg-red-50">View site</a>
        </div>
        <nav class="space-y-1 px-3 pb-4 text-sm" aria-label="Admin">
            <?php foreach ($adminNav as $item): ?>
                <?php $active = $currentPath === $item['href'] || str_starts_with($currentPath, $item['href'] . '/'); ?>
                <a href="<?= e($item['href']) ?>" class="flex items-center gap-2 rounded-lg px-3 py-2 font-medium <?= $active ? 'bg-red-600 text-white' : 'hover:bg-(--muted)' ?>">
                    <span aria-hidden="true"><?= e($item['icon']) ?></span>
                    <?= e($item['title']) ?>
                </a>
            <?php endforeach; ?>
            <div class="px-3 pb-1 pt-4 text-xs font-bold uppercase tracking-wide text-muted-foreground">Content</div>
            <?php foreach ($contentNav as $item): ?>
                <?php $active = $currentPath === $item['href']; ?>
                <a href="<?= e($item['href']) ?>" class="block rounded-lg px-3 py-2 pl-6 <?= $active ? 'bg-red-600 font-semibold text-white' : 'hover:bg-(--muted)' ?>"><?= e($item['title']) ?></a>
            <?php endforeach; ?>
            <div class="mt-4 border-t border-(--border) pt-4">
                <a href="/settings/profile" class="block rounded-lg px-3 py-2 hover:bg-(--muted)">My profile</a>
                <form method="post" action="/logout">
                    <?= csrf_field() ?>
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left hover:bg-(--muted)">Log out</button>
                </form>
            </div>
        </nav>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between border-b border-(--border) bg-(--card) px-5 py-3">
            <h1 class="text-xl font-bold text-red-600"><?= e($title ?? 'Admin') ?></h1>
            <?php if ($adminUser !== null): ?>
                <div class="text-sm text-muted-foreground"><?= e($adminUser['name']) ?> <span class="rounded-full bg-red-600 px-2 py-0.5 text-xs text-white">Admin</span></div>
            <?php endif; ?>
        </header>

        <main class="flex-1 p-5">
            <?php if ($flash !== []): ?>
                <div class="mb-4 rounded-lg border p-4 text-sm <?= $flash['type'] === 'error' ? 'border-red-300 bg-red-50 text-red-700' : 'border-green-300 bg-green-50 text-green-700' ?>">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>
            <?php if ($errors !== []): ?>
                <div class="mb-4 rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?= $content ?>
        </main>
    </div>
</div>
<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
