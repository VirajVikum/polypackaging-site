<div class="mx-auto max-w-4xl space-y-5">
    <?php if ($config['kind'] === 'html'): ?>
        <form method="post" action="/admin/content/<?= e($page) ?>" class="space-y-5 rounded-2xl border border-(--border) bg-(--card) p-6">
            <?= csrf_field() ?>
            <?php if (isset($config['introKey'])): ?>
                <div class="space-y-2">
                    <label class="field-label" for="intro">Intro text</label>
                    <textarea id="intro" name="intro" rows="3" class="field-input h-auto py-2"><?= e(old('intro', $intro)) ?></textarea>
                </div>
            <?php endif; ?>
            <div class="space-y-2">
                <label class="field-label" for="content">Page HTML</label>
                <textarea id="content" name="content" rows="24" spellcheck="false" class="field-input h-auto py-3 font-mono text-xs leading-relaxed"><?= htmlspecialchars((string) $content, ENT_QUOTES, 'UTF-8') ?></textarea>
                <p class="text-xs text-muted-foreground">Full HTML is allowed. Tailwind utility classes from the public site are available.</p>
            </div>
            <button type="submit" class="btn btn-primary">Save <?= e($config['title']) ?></button>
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
