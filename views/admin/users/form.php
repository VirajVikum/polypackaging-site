<div class="mx-auto max-w-2xl space-y-5">
    <a href="/admin/users" class="text-sm font-semibold text-red-600 hover:underline">&larr; Back to users</a>

    <form method="post" action="/admin/users<?= $id === null ? '/store' : '/' . (int) $id . '/update' ?>" class="space-y-6 rounded-2xl border border-(--border) bg-(--card) p-6">
        <?= csrf_field() ?>

        <div class="space-y-2">
            <label class="field-label" for="name">Name *</label>
            <input id="name" name="name" class="field-input" value="<?= old('name', (string) ($user['name'] ?? '')) ?>" required>
            <?php if (field_error('name') !== ''): ?><p class="field-error"><?= field_error('name') ?></p><?php endif; ?>
        </div>

        <div class="space-y-2">
            <label class="field-label" for="email">Email address *</label>
            <input id="email" type="email" name="email" class="field-input" value="<?= old('email', (string) ($user['email'] ?? '')) ?>" required>
            <?php if (field_error('email') !== ''): ?><p class="field-error"><?= field_error('email') ?></p><?php endif; ?>
        </div>

        <div class="space-y-2">
            <label class="field-label" for="role">Role *</label>
            <select id="role" name="role" class="field-input">
                <?php $selectedRole = old('role', (string) ($user['role'] ?? 'user')); ?>
                <option value="user" <?= $selectedRole === 'user' ? 'selected' : '' ?>>User</option>
                <option value="admin" <?= $selectedRole === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
            <?php if (field_error('role') !== ''): ?><p class="field-error"><?= field_error('role') ?></p><?php endif; ?>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-2">
                <label class="field-label" for="password"><?= $id === null ? 'Password *' : 'New password' ?></label>
                <input id="password" type="password" name="password" class="field-input" <?= $id === null ? 'required' : '' ?> autocomplete="new-password">
                <?php if (field_error('password') !== ''): ?><p class="field-error"><?= field_error('password') ?></p><?php endif; ?>
            </div>
            <div class="space-y-2">
                <label class="field-label" for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="field-input" <?= $id === null ? 'required' : '' ?> autocomplete="new-password">
                <?php if (field_error('password_confirmation') !== ''): ?><p class="field-error"><?= field_error('password_confirmation') ?></p><?php endif; ?>
            </div>
        </div>
        <?php if ($id !== null): ?><p class="text-xs text-muted-foreground">Leave both password fields blank to keep the current password.</p><?php endif; ?>

        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="email_verified" value="1" class="h-4 w-4 accent-red-600" <?= ($user['email_verified_at'] ?? null) !== null || isset($_SESSION['old']['email_verified']) ? 'checked' : '' ?>>
            Email address is verified
        </label>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Save user</button>
            <a href="/admin/users" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
