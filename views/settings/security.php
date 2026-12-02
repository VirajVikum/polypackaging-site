<?php $isEnabled = $twoFactorEnabled ?? false; ?>
<h1 class="sr-only">Security settings</h1>
<div class="space-y-6">
    <header>
        <h2 class="section-heading">Update password</h2>
        <p class="section-description">Ensure your account is using a long, random password to stay secure</p>
    </header>
    <form method="post" action="/settings/password" class="space-y-6">
        <?= csrf_field() ?>
        <?= method_field('PUT') ?>
        <div class="grid gap-2">
            <label class="field-label" for="current_password">Current password</label>
            <div class="field-password">
                <input class="field-input pr-10" id="current_password" type="password" name="current_password" autocomplete="current-password" placeholder="Current password">
                <button type="button" class="field-password-toggle" aria-label="Show password">Show</button>
            </div>
            <?php if (field_error('current_password') !== ''): ?><p class="field-error"><?= field_error('current_password') ?></p><?php endif; ?>
        </div>
        <div class="grid gap-2">
            <label class="field-label" for="password">New password</label>
            <div class="field-password">
                <input class="field-input pr-10" id="password" type="password" name="password" autocomplete="new-password" placeholder="New password">
                <button type="button" class="field-password-toggle" aria-label="Show password">Show</button>
            </div>
            <?php if (field_error('password') !== ''): ?><p class="field-error"><?= field_error('password') ?></p><?php endif; ?>
        </div>
        <div class="grid gap-2">
            <label class="field-label" for="password_confirmation">Confirm password</label>
            <div class="field-password">
                <input class="field-input pr-10" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" placeholder="Confirm password">
                <button type="button" class="field-password-toggle" aria-label="Show password">Show</button>
            </div>
            <?php if (field_error('password_confirmation') !== ''): ?><p class="field-error"><?= field_error('password_confirmation') ?></p><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary" data-test="update-password-button">Save password</button>
    </form>
</div>

<?php if ($canManageTwoFactor ?? false): ?>
    <div class="space-y-6">
        <header>
            <h2 class="section-heading">Two-factor authentication</h2>
            <p class="section-description">Manage your two-factor authentication settings</p>
        </header>

        <?php if ($isEnabled): ?>
            <div class="flex flex-col items-start justify-start space-y-4">
                <p class="text-sm text-muted-foreground">You will be prompted for a secure, random pin during login, which you can retrieve from the TOTP-supported application on your phone.</p>
                <form method="post" action="/two-factor/disable">
                    <?= csrf_field() ?>
                    <div class="field-password mb-2 max-w-sm">
                        <input class="field-input pr-10" type="password" name="password" placeholder="Current password" autocomplete="current-password" required>
                        <button type="button" class="field-password-toggle" aria-label="Show password">Show</button>
                    </div>
                    <?php if (field_error('password') !== ''): ?><p class="field-error"><?= field_error('password') ?></p><?php endif; ?>
                    <button type="submit" class="btn btn-destructive">Disable 2FA</button>
                </form>
                <form method="post" action="/two-factor/recovery-codes">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline">Show recovery codes</button>
                </form>
            </div>
        <?php else: ?>
            <div class="flex flex-col items-start justify-start space-y-4">
                <p class="text-sm text-muted-foreground">When you enable two-factor authentication, you will be prompted for a secure pin during login. This pin can be retrieved from a TOTP-supported application on your phone.</p>
                <form method="post" action="/two-factor/enable">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary">Enable 2FA</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if (! empty($setup)): ?>
    <?php $otpauthUrl = otpauth_url($setup['secret'], $user['email']); ?>
    <dialog class="greeting-modal" data-auto-open>
        <div class="p-5 sm:p-6">
            <h2 class="text-lg font-semibold">Set up two-factor authentication</h2>
            <p class="mt-2 text-sm text-muted-foreground">Scan the QR code with your authenticator app, or enter the setup key manually, then confirm with a code from the app.</p>
            <div class="mt-4 flex flex-col items-center gap-4">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= e(rawurlencode($otpauthUrl)) ?>" alt="Two-factor setup QR code" class="h-48 w-48 border border-gray-200">
                <p class="break-all text-sm"><span class="font-semibold">Setup key:</span> <code><?= e($setup['secret']) ?></code></p>
            </div>
            <?php if (field_error('code') !== ''): ?><p class="field-error"><?= field_error('code') ?></p><?php endif; ?>
            <form method="post" action="/two-factor/confirm" class="mt-4 space-y-3">
                <?= csrf_field() ?>
                <input class="field-input" type="text" name="code" inputmode="numeric" pattern="[0-9]*" maxlength="6" placeholder="Authentication code" autocomplete="one-time-code" required>
                <button type="submit" class="btn btn-primary w-full">Confirm</button>
            </form>
            <form method="dialog" class="mt-2"><button class="btn btn-ghost w-full">Cancel</button></form>
        </div>
    </dialog>
<?php endif; ?>

<?php if (! empty($recoveryCodes)): ?>
    <dialog class="greeting-modal" data-auto-open>
        <div class="p-5 sm:p-6">
            <h2 class="text-lg font-semibold">Recovery codes</h2>
            <p class="mt-2 text-sm text-muted-foreground">Store these codes somewhere safe. Each code can be used once if you lose access to your authenticator app.</p>
            <ul class="mt-4 grid grid-cols-2 gap-2 rounded-lg bg-muted p-4 font-mono text-sm">
                <?php foreach ($recoveryCodes as $code): ?><li><?= e($code) ?></li><?php endforeach; ?>
            </ul>
            <form method="dialog" class="mt-4"><button class="btn btn-primary w-full">Close</button></form>
        </div>
    </dialog>
<?php endif; ?>
