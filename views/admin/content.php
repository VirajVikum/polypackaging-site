<div class="mx-auto max-w-4xl space-y-5">
    <?php if ($config['kind'] === 'html'): ?>
        <form method="post" action="/admin/content/<?= e($page) ?>" class="space-y-5 rounded-2xl border border-(--border) bg-(--card) p-6">
            <?= csrf_field() ?>
            <div class="rounded-lg border border-amber-500/30 bg-amber-500/10 px-4 py-3 text-sm text-amber-800 dark:text-amber-200">
                Page HTML is managed in source files (<code>src/content-defaults.php</code>) and is not editable from the admin panel.
            </div>
            <?php if (isset($config['introKey'])): ?>
                <div class="space-y-2">
                    <label class="field-label" for="intro">Intro text</label>
                    <textarea id="intro" name="intro" rows="3" class="field-input h-auto py-2"><?= e(old('intro', $intro)) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Save Intro</button>
            <?php endif; ?>
        </form>
    <?php elseif ($config['kind'] === 'intro'): ?>
        <form method="post" action="/admin/content/<?= e($page) ?>" class="space-y-5 rounded-2xl border border-(--border) bg-(--card) p-6">
            <?= csrf_field() ?>
            <div class="space-y-2">
                <label class="field-label" for="intro">Intro text</label>
                <textarea id="intro" name="intro" rows="4" class="field-input h-auto py-2"><?= e(old('intro', $intro)) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Save Intro</button>
        </form>
    <?php elseif ($config['kind'] === 'contact'): ?>
        <form method="post" action="/admin/content/<?= e($page) ?>" class="space-y-6 rounded-2xl border border-(--border) bg-(--card) p-6">
            <?= csrf_field() ?>
            <div class="space-y-2">
                <label class="field-label" for="intro">Intro text</label>
                <textarea id="intro" name="intro" rows="3" class="field-input h-auto py-2"><?= e(old('intro', $intro)) ?></textarea>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="space-y-2">
                    <label class="field-label" for="support_email">Support email</label>
                    <input id="support_email" type="email" name="support_email" class="field-input" value="<?= e(old('support_email', $supportEmail)) ?>">
                </div>
                <div class="space-y-2">
                    <label class="field-label" for="support_phone">Support phone</label>
                    <input id="support_phone" name="support_phone" class="field-input" value="<?= e(old('support_phone', $supportPhone)) ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save contact page</button>
        </form>
    <?php else: ?>
        <form method="post" action="/admin/content/<?= e($page) ?>" class="space-y-6 rounded-2xl border border-(--border) bg-(--card) p-6">
            <?= csrf_field() ?>
            <div class="space-y-2">
                <label class="field-label" for="app_name">Site name</label>
                <input id="app_name" name="app_name" class="field-input" value="<?= e(old('app_name', $appName)) ?>">
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="space-y-2">
                    <label class="field-label" for="support_email">Support email</label>
                    <input id="support_email" type="email" name="support_email" class="field-input" value="<?= e(old('support_email', $supportEmail)) ?>">
                </div>
                <div class="space-y-2">
                    <label class="field-label" for="support_phone">Support phone</label>
                    <input id="support_phone" name="support_phone" class="field-input" value="<?= e(old('support_phone', $supportPhone)) ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save site settings</button>
        </form>
    <?php endif; ?>
</div>
