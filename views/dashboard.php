<div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
    <h1 class="text-3xl font-bold text-red-600">Dashboard</h1>
    <div class="grid auto-rows-min gap-4 md:grid-cols-3">
        <?php for ($i = 0; $i < 3; $i++): ?>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 bg-(--card)">
                <svg class="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" aria-hidden="true"><defs><pattern id="pattern-<?= $i ?>" width="12" height="12" patternUnits="userSpaceOnUse"><path d="M-1 5L5 -1M12 11L11 12M5 13L13 5" fill="none" stroke-width="1"></path></pattern></defs><rect width="100%" height="100%" fill="url(#pattern-<?= $i ?>)"></rect></svg>
            </div>
        <?php endfor; ?>
    </div>
    <?php if (is_admin()): ?>
        <a href="/admin/dashboard" class="block rounded-xl border-2 border-red-600 bg-(--card) p-6 transition hover:shadow-lg">
            <span class="text-xl font-bold text-red-600">Admin panel</span>
            <span class="mt-1 block text-sm text-muted-foreground">Manage products, branches, users and all site content.</span>
        </a>
    <?php endif; ?>
    <div class="relative min-h-[60vh] flex-1 overflow-hidden rounded-xl border border-sidebar-border/70 bg-(--card)">
        <svg class="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" aria-hidden="true"><defs><pattern id="pattern-large" width="18" height="18" patternUnits="userSpaceOnUse"><path d="M-2 8L8 -2M18 16L16 18M8 20L20 8" fill="none" stroke-width="1"></path></pattern></defs><rect width="100%" height="100%" fill="url(#pattern-large)"></rect></svg>
    </div>
</div>
