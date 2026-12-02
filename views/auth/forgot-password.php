<?php if ($status !== null): ?>
    <div class="mb-4 text-center text-sm font-medium text-green-600"><?= e($status) ?></div>
<?php endif; ?>
<div class="space-y-6">
    <form method="post" action="/forgot-password" class="space-y-6">
        <?= csrf_field() ?>
        <div class="grid gap-2">
            <label class="field-label" for="email">Email address</label>
            <input class="field-input" id="email" type="email" name="email" autocomplete="off" autofocus placeholder="email@example.com" value="<?= old('email') ?>">
            <?php if (field_error('email') !== ''): ?><p class="field-error"><?= field_error('email') ?></p><?php endif; ?>
        </div>
        <div class="my-6 flex items-center justify-start">
            <button type="submit" class="btn btn-primary w-full" data-test="email-password-reset-link-button">Email password reset link</button>
        </div>
    </form>
    <div class="space-x-1 text-center text-sm text-muted-foreground"><span>Or, return to</span><a href="/login" class="auth-link">log in</a></div>
</div>
