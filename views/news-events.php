<div class="min-h-screen bg-(--background) px-4 sm:px-6 md:px-8 py-12">
    <div class="mx-auto max-w-4xl">
        <h1 class="text-4xl md:text-5xl font-extrabold text-red-600 mb-6 font-[Montserrat,sans-serif]" data-reveal>News and Events</h1>
        <p class="text-lg text-(--foreground) leading-relaxed" data-reveal><?= e(site_content('news_events.intro')) ?></p>

        <div class="mt-10 space-y-4">
            <?php foreach ($items as $item): ?>
                <?php
                $images = json_decode((string) ($item['images'] ?? '[]'), true);
                $images = is_array($images) ? array_values(array_filter($images, static fn ($v) => is_string($v) && $v !== '')) : [];
                ?>
                <article class="rounded-2xl border-2 border-red-600 bg-white p-6 shadow-lg" data-reveal>
                    <?php if (! empty($item['year'])): ?>
                        <p class="text-sm text-muted-foreground"><?= e($item['year']) ?></p>
                    <?php endif; ?>
                    <h2 class="text-xl font-bold text-red-600 mt-1"><?= e($item['title']) ?></h2>
                    <?php if (! empty($item['body'])): ?>
                        <p class="mt-2 text-(--foreground)"><?= nl2br(e($item['body'])) ?></p>
                    <?php endif; ?>
                    <?php if ($images !== []): ?>
                        <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <?php foreach ($images as $image): ?>
                                <img src="<?= e(image_url($image)) ?>" alt="<?= e($item['title'] . ' image') ?>" class="h-40 w-full rounded-lg border border-red-100 object-cover" loading="lazy">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>

            <?php if ($items === []): ?>
                <p class="text-muted-foreground">No news or events yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
