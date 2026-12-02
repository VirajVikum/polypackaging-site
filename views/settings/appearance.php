<h1 class="sr-only">Appearance settings</h1>
<div class="space-y-6">
    <header>
        <h2 class="section-heading">Appearance settings</h2>
        <p class="section-description">Update your account's appearance settings</p>
    </header>
    <form method="post" action="/settings/appearance" id="appearance-form" class="space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="appearance" id="appearance-input" value="system">
        <div class="inline-flex gap-1 rounded-lg bg-neutral-100 p-1 dark:bg-neutral-800">
            <?php foreach ([['light', 'Light'], ['dark', 'Dark'], ['system', 'System']] as $option): ?>
                <button type="button" class="appearance-tab flex items-center rounded-md px-3.5 py-1.5 text-sm transition-colors" data-appearance="<?= $option[0] ?>"><?= $option[1] ?></button>
            <?php endforeach; ?>
        </div>
        <noscript><button type="submit" class="btn btn-primary">Save</button></noscript>
    </form>
</div>
