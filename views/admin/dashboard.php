<div class="mx-auto max-w-6xl space-y-8">
    <section class="rounded-2xl border border-(--border) bg-(--card) p-6">
        <h2 class="text-2xl font-bold text-red-600">Welcome to the admin panel</h2>
        <p class="mt-2 text-sm text-muted-foreground">Manage products, branches, users and every editable section of the public site.</p>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($counts as $label => $count): ?>
            <div class="rounded-2xl border border-(--border) bg-(--card) p-5">
                <div class="text-3xl font-extrabold text-red-600"><?= (int) $count ?></div>
                <div class="text-sm text-muted-foreground"><?= e($label) ?></div>
            </div>
        <?php endforeach; ?>
    </section>

    <section class="grid gap-4 md:grid-cols-3">
        <a href="/admin/products" class="rounded-2xl border-2 border-red-600 bg-(--card) p-6 transition hover:shadow-lg">
            <div class="text-xl font-bold text-red-600">Products</div>
            <p class="mt-2 text-sm text-muted-foreground">Add, edit and remove products and their details.</p>
        </a>
        <a href="/admin/branches" class="rounded-2xl border-2 border-red-600 bg-(--card) p-6 transition hover:shadow-lg">
            <div class="text-xl font-bold text-red-600">Branches</div>
            <p class="mt-2 text-sm text-muted-foreground">Update branch addresses, contacts and map coordinates.</p>
        </a>
        <a href="/admin/content/home" class="rounded-2xl border-2 border-red-600 bg-(--card) p-6 transition hover:shadow-lg">
            <div class="text-xl font-bold text-red-600">Site content</div>
            <p class="mt-2 text-sm text-muted-foreground">Edit homepage, about, news, careers, contact and settings.</p>
        </a>
    </section>
</div>
