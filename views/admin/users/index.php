<div class="mx-auto max-w-6xl space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted-foreground">Manage accounts and administrator access.</p>
        <a href="/admin/users/create" class="rounded-full bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-700">Add user</a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-(--border) bg-(--card)">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="border-b border-(--border) text-xs uppercase tracking-wide text-muted-foreground">
            <tr>
                <th class="px-4 py-3">User</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">2FA</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-(--border)">
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-semibold"><?= e($user['name']) ?><?= (int) $user['id'] === $currentUserId ? ' <span class="text-xs text-muted-foreground">(you)</span>' : '' ?></div>
                            <div class="text-xs text-muted-foreground">Joined <?= e($user['created_at'] ?? '—') ?></div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-1 text-xs font-semibold <?= $user['role'] === 'admin' ? 'bg-red-600 text-white' : 'bg-(--muted)' ?>"><?= e(ucfirst($user['role'])) ?></span>
                        </td>
                        <td class="px-4 py-3">
                            <div><?= e($user['email']) ?></div>
                            <div class="text-xs <?= $user['email_verified_at'] === null ? 'text-red-600' : 'text-muted-foreground' ?>"><?= $user['email_verified_at'] === null ? 'Unverified' : 'Verified' ?></div>
                        </td>
                        <td class="px-4 py-3"><?= $user['two_factor_confirmed_at'] !== null ? 'Enabled' : 'Off' ?></td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="/admin/users/<?= (int) $user['id'] ?>/edit" class="rounded-lg border border-(--border) px-3 py-1.5 text-xs font-semibold hover:bg-(--muted)">Edit</a>
                                <form method="post" action="/admin/users/<?= (int) $user['id'] ?>/delete" data-confirm="Delete this user?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700" <?= (int) $user['id'] === $currentUserId ? 'disabled' : '' ?>>Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
