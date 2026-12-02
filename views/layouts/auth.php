<?php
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
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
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
<body class="font-sans antialiased bg-muted">
<div class="flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
    <div class="flex w-full max-w-md flex-col gap-6">
        <a href="/" class="flex items-center gap-2 self-center font-medium" aria-label="Home">
            <div class="flex h-9 w-9 items-center justify-center">
                <svg class="size-9 fill-current text-black dark:text-white" viewBox="0 0 40 42" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="<?= e($logoPath) ?>"></path></svg>
            </div>
        </a>

        <?php if ($flash !== [] || $errors !== []): ?>
            <div class="space-y-2">
                <?php if ($flash !== []): ?>
                    <div class="rounded-lg border p-3 text-sm <?= $flash['type'] === 'error' ? 'border-red-300 bg-red-50 text-red-700' : 'border-green-300 bg-green-50 text-green-700' ?>">
                        <?= e($flash['message']) ?>
                        <?php $debugLink = pull_debug_mail_link(); ?>
                        <?php if ($debugLink !== null): ?>
                            <a class="mt-2 block underline" href="<?= e($debugLink['url']) ?>">Open <?= e($debugLink['label']) ?> link (local development)</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($errors !== []): ?>
                    <div class="rounded-lg border border-red-300 bg-red-50 p-3 text-sm text-red-700">
                        <ul class="list-disc space-y-1 pl-5"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="flex flex-col gap-6">
            <div class="rounded-xl bg-card text-card-foreground shadow-sm">
                <?php if (! empty($layoutTitle)): ?>
                    <div class="px-10 pt-8 pb-0 text-center">
                        <h1 id="layout-title" class="text-xl font-semibold"><?= e($layoutTitle) ?></h1>
                        <?php if (! empty($layoutDescription)): ?><p id="layout-description" class="text-sm text-muted-foreground"><?= e($layoutDescription) ?></p><?php endif; ?>
                    </div>
                <?php endif; ?>
                <div class="px-10 py-8"><?= $content ?></div>
            </div>
        </div>
    </div>
</div>
<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
