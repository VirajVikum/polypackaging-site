<form method="post" action="/user/confirm-password" class="space-y-6">
    <?= csrf_field() ?>
    <div class="grid gap-2">
        <label class="field-label" for="password">Password</label>
        <div class="field-password">
            <input class="field-input pr-10" id="password" type="password" name="password" placeholder="Password" autocomplete="current-password" autofocus>
            <button type="button" class="field-password-toggle" aria-label="Show password">Show</button>
        </div>
        <?php if (field_error('password') !== ''): ?><p class="field-error"><?= field_error('password') ?></p><?php endif; ?>
    </div>
    <div class="flex items-center">
        <button type="submit" class="btn btn-primary w-full" data-test="confirm-password-button">Confirm password</button>
    </div>
</form>
