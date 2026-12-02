<form method="post" action="/reset-password" class="grid gap-6">
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="grid gap-2">
        <label class="field-label" for="email">Email</label>
        <input class="field-input" id="email" type="email" name="email" autocomplete="email" value="<?= e($email) ?>" readonly>
        <?php if (field_error('email') !== ''): ?><p class="field-error"><?= field_error('email') ?></p><?php endif; ?>
    </div>
    <div class="grid gap-2">
        <label class="field-label" for="password">Password</label>
        <div class="field-password">
            <input class="field-input pr-10" id="password" type="password" name="password" autocomplete="new-password" autofocus placeholder="Password">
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
    <button type="submit" class="btn btn-primary mt-4 w-full" data-test="reset-password-button">Reset password</button>
</form>
