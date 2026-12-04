<div class="mx-auto max-w-6xl space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted-foreground">Manage all <?= e(strtolower($config['label'])) ?> shown on the public site.</p>
        <a href="/admin/<?= e($resource) ?>/create" class="rounded-full bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-700">Add <?= e(strtolower($config['singular'])) ?></a>
    </div>

    <?php if ($resource === 'news-events'): ?>
        <form method="post" action="/admin/content/news-events" class="space-y-3 rounded-2xl border border-(--border) bg-(--card) p-5">
            <?= csrf_field() ?>
            <div class="space-y-2">
                <label class="field-label" for="intro">Intro text</label>
                <textarea id="intro" name="intro" rows="3" class="field-input h-auto py-2"><?= e(old('intro', (string) ($intro ?? ''))) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save intro</button>
        </form>
    <?php endif; ?>

    <?php if ($items === []): ?>
        <div class="rounded-2xl border border-(--border) bg-(--card) p-10 text-center text-muted-foreground">Nothing here yet.</div>
    <?php else: ?>
        <div class="overflow-x-auto rounded-2xl border border-(--border) bg-(--card)">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="border-b border-(--border) text-xs uppercase tracking-wide text-muted-foreground">
                <tr>
                    <?php if ($resource === 'products' || $resource === 'branches'): ?><th class="px-4 py-3">Image</th><?php endif; ?>
                    <?php if ($resource === 'news-events'): ?><th class="px-4 py-3">Year</th><?php endif; ?>
                    <th class="px-4 py-3"><?= $resource === 'news-events' ? 'Title' : 'Name' ?></th>
                    <?php if ($resource === 'products'): ?><th class="px-4 py-3">Product type</th><?php endif; ?>
                    <?php if ($resource !== 'news-events'): ?><th class="px-4 py-3">Slug</th><?php endif; ?>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-(--border)">
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <?php if ($resource === 'products' || $resource === 'branches'): ?>
                                <td class="px-4 py-3"><img src="<?= e(image_url($item['image'] ?? '')) ?>" alt="" class="h-12 w-12 rounded-lg object-cover"></td>
                            <?php endif; ?>
                            <?php if ($resource === 'news-events'): ?>
                                <td class="px-4 py-3 text-muted-foreground"><?= e($item['year'] ?? '—') ?></td>
                            <?php endif; ?>
                            <td class="px-4 py-3 font-semibold"><?= e($item['title'] ?? $item['name'] ?? '') ?></td>
                            <?php if ($resource === 'products'): ?>
                                <td class="px-4 py-3 text-muted-foreground"><?= e($item['product_type_name'] ?? '—') ?></td>
                            <?php endif; ?>
                            <?php if ($resource !== 'news-events'): ?>
                                <td class="px-4 py-3 font-mono text-xs text-muted-foreground"><?= e($item['slug'] ?? '') ?></td>
                            <?php endif; ?>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="/admin/<?= e($resource) ?>/<?= (int) $item['id'] ?>/edit" class="rounded-lg border border-(--border) px-3 py-1.5 text-xs font-semibold hover:bg-(--muted)">Edit</a>
                                    <form method="post" action="/admin/<?= e($resource) ?>/<?= (int) $item['id'] ?>/delete" data-confirm="Delete this <?= e(strtolower($config['singular'])) ?>?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
