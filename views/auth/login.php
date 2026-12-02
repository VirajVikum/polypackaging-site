<?php if ($status !== null): ?>
    <div class="mb-4 text-center text-sm font-medium text-green-600"><?= e($status === 'password-reset' ? 'Your password has been reset.' : $status) ?></div>
<?php endif; ?>
<form method="post" action="/login" class="flex flex-col gap-6" data-test="login-form">
    <?= csrf_field() ?>
    <div class="grid gap-6">
        <div class="grid gap-2">
            <label class="field-label" for="email">Email address</label>
            <input class="field-input" id="email" type="email" name="email" required autofocus autocomplete="email" placeholder="email@example.com" value="<?= old('email') ?>" tabindex="1">
            <?php if (field_error('email') !== ''): ?><p class="field-error"><?= field_error('email') ?></p><?php endif; ?>
        </div>
        <div class="grid gap-2">
            <div class="flex items-center">
                <label class="field-label" for="password">Password</label>
                <a href="/forgot-password" class="auth-link ml-auto text-sm" tabindex="5">Forgot password?</a>
            </div>
            <div class="field-password">
                <input class="field-input pr-10" id="password" type="password" name="password" required autocomplete="current-password" placeholder="Password" tabindex="2">
                <button type="button" class="field-password-toggle" aria-label="Show password">Show</button>
            </div>
            <?php if (field_error('password') !== ''): ?><p class="field-error"><?= field_error('password') ?></p><?php endif; ?>
        </div>
        <div class="flex items-center space-x-3">
            <input id="remember" type="checkbox" name="remember" value="1" class="h-4 w-4 accent-red-600" tabindex="3" <?= isset($_SESSION['old']['remember']) ? 'checked' : '' ?>>
            <label class="field-label" for="remember">Remember me</label>
        </div>
        <button type="submit" class="btn btn-primary mt-4 w-full" tabindex="4" data-test="login-button">Log in</button>
    </div>
    <div class="text-center text-sm text-muted-foreground">Don't have an account? <a href="/register" class="auth-link" tabindex="5">Sign up</a></div>
</form>
