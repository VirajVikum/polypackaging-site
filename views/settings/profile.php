<?php
$currentUser = $user ?? auth_user();
$mustVerify = $mustVerifyEmail ?? false;
$verificationStatus = $status ?? null;
?>
<h1 class="sr-only">Profile settings</h1>
<div class="space-y-6">
    <header>
        <h2 class="section-heading">Profile information</h2>
        <p class="section-description">Update your name and email address</p>
    </header>

    <form method="post" action="/settings/profile" class="space-y-6">
        <?= csrf_field() ?>
        <?= method_field('PATCH') ?>
        <div class="grid gap-2">
            <label class="field-label" for="name">Name</label>
            <input class="field-input" id="name" type="text" value="<?= e($currentUser['name']) ?>" name="name" required autocomplete="name" placeholder="Full name">
            <?php if (field_error('name') !== ''): ?><p class="field-error"><?= field_error('name') ?></p><?php endif; ?>
        </div>
        <div class="grid gap-2">
            <label class="field-label" for="email">Email address</label>
            <input class="field-input" id="email" type="email" value="<?= e($currentUser['email']) ?>" name="email" required autocomplete="username" placeholder="Email address">
            <?php if (field_error('email') !== ''): ?><p class="field-error"><?= field_error('email') ?></p><?php endif; ?>
        </div>

        <?php if ($mustVerify && $currentUser['email_verified_at'] === null): ?>
            <div>
                <p class="-mt-4 text-sm text-muted-foreground">Your email address is unverified. <a href="/email/verify" class="auth-link">Click here to resend the verification email.</a></p>
                <?php if ($verificationStatus === 'verification-link-sent'): ?>
                    <div class="mt-2 text-sm font-medium text-green-600">A new verification link has been sent to your email address.</div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary" data-test="update-profile-button">Save</button>
    </form>
</div>

<div class="space-y-6">
    <header>
        <h2 class="section-heading">Delete account</h2>
        <p class="section-description">Delete your account and all of its resources</p>
    </header>
    <div class="space-y-4 rounded-lg border border-red-100 bg-red-50 p-4 dark:border-red-200/10 dark:bg-red-700/10">
        <div class="space-y-0.5 text-red-600 dark:text-red-100">
            <p class="font-medium">Warning</p>
            <p class="text-sm">Please proceed with caution, this cannot be undone.</p>
        </div>
        <button type="button" class="btn btn-destructive" data-open-dialog="delete-account-dialog" data-test="delete-user-button">Delete account</button>
    </div>
</div>

<dialog id="delete-account-dialog" class="greeting-modal">
    <div class="p-5 sm:p-6">
        <h2 class="text-lg font-semibold">Are you sure you want to delete your account?</h2>
        <p class="mt-2 text-sm text-muted-foreground">Once your account is deleted, all of its resources and data will also be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.</p>
        <form method="post" action="/settings/profile" class="mt-6 space-y-6">
            <?= csrf_field() ?>
            <?= method_field('DELETE') ?>
            <div class="grid gap-2">
                <label class="sr-only" for="delete-password">Password</label>
                <div class="field-password">
                    <input class="field-input pr-10" id="delete-password" type="password" name="password" placeholder="Password" autocomplete="current-password">
                    <button type="button" class="field-password-toggle" aria-label="Show password">Show</button>
                </div>
                <?php if (field_error('password') !== ''): ?><p class="field-error"><?= field_error('password') ?></p><?php endif; ?>
            </div>
            <div class="flex gap-2">
                <button type="button" class="btn btn-outline" data-close-dialog>Cancel</button>
                <button type="submit" class="btn btn-destructive" data-test="confirm-delete-user-button">Delete account</button>
            </div>
        </form>
    </div>
</dialog>
