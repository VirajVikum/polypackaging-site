<div class="space-y-6">
    <form method="post" action="/two-factor-challenge" class="space-y-4" id="two-factor-form">
        <?= csrf_field() ?>
        <div id="code-section" class="flex flex-col items-center justify-center space-y-3 text-center">
            <div class="flex w-full items-center justify-center">
                <input class="otp-input field-input" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="6" name="code" placeholder="000000" autofocus autocomplete="one-time-code" required>
            </div>
            <?php if (field_error('code') !== ''): ?><p class="field-error"><?= field_error('code') ?></p><?php endif; ?>
        </div>
        <div id="recovery-section" class="hidden">
            <input class="field-input" type="text" name="recovery_code" placeholder="Enter recovery code" autocomplete="off" disabled>
            <?php if (field_error('recovery_code') !== ''): ?><p class="field-error"><?= field_error('recovery_code') ?></p><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary w-full">Continue</button>
        <div class="text-center text-sm text-muted-foreground">
            <span>or you can </span>
            <button type="button" id="toggle-recovery" class="auth-link" data-show-recovery="false">login using a recovery code</button>
        </div>
    </form>
</div>
