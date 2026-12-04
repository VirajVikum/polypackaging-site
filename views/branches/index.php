<div class="min-h-screen bg-(--background) px-4 sm:px-6 md:px-8 py-12">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12" data-reveal>
            <h1 class="text-4xl md:text-5xl font-extrabold text-red-600 mb-4 font-[Montserrat,sans-serif]">Our Branches</h1>
            <p class="text-lg text-(--foreground) max-w-2xl mx-auto">Visit our branches across different locations to experience our services and products.</p>
        </div>

        <?php if ($branches !== []): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($branches as $branch): ?>
                    <?php $branchImage = ! empty($branch['image']) ? (str_starts_with((string) $branch['image'], '/') ? $branch['image'] : '/' . $branch['image']) : null; ?>
                    <a href="/branches/<?= e($branch['slug']) ?>" class="group" data-reveal>
                        <div class="bg-(--card) rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition border border-(--card) h-full flex flex-col">
                            <?php if ($branchImage !== null): ?>
                                <div class="w-full h-48 overflow-hidden bg-gray-200">
                                    <img src="<?= e($branchImage) ?>" alt="<?= e($branch['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                            <?php endif; ?>
                            <div class="flex-1 flex flex-col p-6">
                                <h3 class="text-xl font-bold text-red-600 mb-3 group-hover:text-red-700 transition"><?= e($branch['name']) ?></h3>
                                <div class="space-y-3 flex-1 mb-4">
                                    <div><p class="text-sm font-semibold text-(--foreground) opacity-70">Address</p><p class="text-(--foreground) line-clamp-2"><?= e($branch['address']) ?></p></div>
                                    <div>
                                        <p class="text-sm font-semibold text-(--foreground) opacity-70">Phone</p>
                                        <p class="text-(--foreground)"><?= e($branch['contact1']) ?></p>
                                        <?php if (! empty($branch['contact2'])): ?><p class="text-(--foreground)"><?= e($branch['contact2']) ?></p><?php endif; ?>
                                    </div>
                                    <div><p class="text-sm font-semibold text-(--foreground) opacity-70">Email</p><p class="text-(--foreground) truncate"><?= e($branch['email']) ?></p></div>
                                </div>
                                <div class="px-3 py-2 rounded-full bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition w-full text-sm text-center cursor-pointer">View Details</div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12" data-reveal><p class="text-(--foreground) text-lg">No branches available.</p></div>
        <?php endif; ?>
    </div>
</div>
