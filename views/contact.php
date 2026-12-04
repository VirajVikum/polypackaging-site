<?php $contactBranches = fetch_all('SELECT name, address, contact1, contact2, email, slug FROM branches ORDER BY name'); ?>
<div class="min-h-screen bg-(--background) px-4 sm:px-6 md:px-8 py-12">
    <div class="mx-auto max-w-6xl">
        <div class="text-center mb-12" data-reveal>
            <h1 class="text-4xl md:text-5xl font-extrabold text-red-600 mb-4 font-[Montserrat,sans-serif]">Contact Us</h1>
            <p class="text-lg text-(--foreground) max-w-2xl mx-auto"><?= e(site_content('contact.intro')) ?></p>
            <p class="mt-4 text-(--foreground)">Email: <?= e(site_setting('site.support_email', config('support_email'))) ?> | Phone: <?= e(site_setting('site.support_phone', config('support_phone'))) ?></p>
        </div>
        <div class="grid gap-6 md:grid-cols-3">
            <?php foreach ($contactBranches as $branch): ?>
                <div class="rounded-2xl border-2 border-red-600 bg-white p-6 shadow-lg" data-reveal>
                    <h2 class="text-xl font-bold text-red-600 mb-3"><?= e($branch['name']) ?></h2>
                    <p class="text-(--foreground) mb-2 whitespace-pre-wrap"><?= e($branch['address']) ?></p>
                    <p class="text-(--foreground) mb-1"><a href="tel:<?= e($branch['contact1']) ?>" class="hover:text-red-600"><?= e($branch['contact1']) ?></a></p>
                    <?php if (! empty($branch['contact2'])): ?><p class="text-(--foreground) mb-1"><a href="tel:<?= e($branch['contact2']) ?>" class="hover:text-red-600"><?= e($branch['contact2']) ?></a></p><?php endif; ?>
                    <p class="text-(--foreground) mb-4"><a href="mailto:<?= e($branch['email']) ?>" class="hover:text-red-600 break-all"><?= e($branch['email']) ?></a></p>
                    <a href="/branches/<?= e($branch['slug']) ?>" class="inline-block px-4 py-2 rounded-full bg-red-600 text-white font-semibold hover:bg-red-700 transition">View details</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
