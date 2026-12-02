<?php
$settingsContent = $content;
$currentSettingsPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$settingsNav = [
    ['title' => 'Profile', 'href' => '/settings/profile'],
    ['title' => 'Security', 'href' => '/settings/security'],
    ['title' => 'Appearance', 'href' => '/settings/appearance'],
];

ob_start();
?>
<div class="px-4 py-6">
    <header class="mb-8 space-y-0.5">
        <h1 class="text-xl font-semibold tracking-tight">Settings</h1>
        <p class="text-sm text-muted-foreground">Manage your profile and account settings</p>
    </header>
    <div class="flex flex-col lg:flex-row lg:space-x-12">
        <aside class="w-full max-w-xl lg:w-48">
            <nav class="flex flex-col space-y-1 space-x-0" aria-label="Settings">
                <?php foreach ($settingsNav as $item): ?>
                    <a href="<?= e($item['href']) ?>" class="rounded-md px-3 py-2 text-sm hover:bg-muted <?= str_starts_with($currentSettingsPath, $item['href']) ? 'bg-muted font-semibold' : '' ?>"><?= e($item['title']) ?></a>
                <?php endforeach; ?>
            </nav>
        </aside>
        <div class="mt-6 flex-1 md:max-w-2xl lg:mt-0">
            <section class="max-w-xl space-y-12">
                <?= $settingsContent ?>
            </section>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/public.php';
