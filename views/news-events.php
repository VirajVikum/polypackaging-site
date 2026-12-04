<div class="min-h-screen bg-(--background) px-4 sm:px-6 md:px-8 py-12">
    <div class="mx-auto max-w-4xl">
        <h1 class="text-4xl md:text-5xl font-extrabold text-red-600 mb-6 font-[Montserrat,sans-serif]" data-reveal>News and Events</h1>
        <p class="text-lg text-(--foreground) leading-relaxed" data-reveal><?= e(site_content('news_events.intro')) ?></p>
        <?= site_content('news_events.html') ?>
    </div>
</div>
