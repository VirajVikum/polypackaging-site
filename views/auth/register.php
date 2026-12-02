<form method="post" action="/register" class="flex flex-col gap-6" data-test="register-form">
    <?= csrf_field() ?>
    <div class="grid gap-6">
        <div class="grid gap-2">
            <label class="field-label" for="name">Name</label>
            <input class="field-input" id="name" type="text" name="name" required autofocus autocomplete="name" placeholder="Full name" value="<?= old('name') ?>" tabindex="1">
            <?php if (field_error('name') !== ''): ?><p class="field-error"><?= field_error('name') ?></p><?php endif; ?>
        </div>
        <div class="grid gap-2">
            <label class="field-label" for="email">Email address</label>
            <input class="field-input" id="email" type="email" name="email" required autocomplete="email" placeholder="email@example.com" value="<?= old('email') ?>" tabindex="2">
            <?php if (field_error('email') !== ''): ?><p class="field-error"><?= field_error('email') ?></p><?php endif; ?>
        </div>
        <div class="grid gap-2">
            <label class="field-label" for="password">Password</label>
            <div class="field-password">
                <input class="field-input pr-10" id="password" type="password" name="password" required autocomplete="new-password" placeholder="Password" tabindex="3">
                <button type="button" class="field-password-toggle" aria-label="Show password">Show</button>
            </div>
            <?php if (field_error('password') !== ''): ?><p class="field-error"><?= field_error('password') ?></p><?php endif; ?>
        </div>
        <div class="grid gap-2">
            <label class="field-label" for="password_confirmation">Confirm password</label>
            <div class="field-password">
                <input class="field-input pr-10" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm password" tabindex="4">
                <button type="button" class="field-password-toggle" aria-label="Show password">Show</button>
            </div>
            <?php if (field_error('password_confirmation') !== ''): ?><p class="field-error"><?= field_error('password_confirmation') ?></p><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary mt-2 w-full" tabindex="5" data-test="register-user-button">Create account</button>
    </div>
    <div class="text-center text-sm text-muted-foreground">Already have an account? <a href="/login" class="auth-link" tabindex="6">Log in</a></div>
</form>
