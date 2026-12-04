<?php $branchImage = ! empty($branch['image']) ? (str_starts_with((string) $branch['image'], '/') ? $branch['image'] : '/' . $branch['image']) : null; ?>
<div class="min-h-screen bg-(--background) px-4 sm:px-6 md:px-8 py-12">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-8" data-reveal>
            <h1 class="text-4xl md:text-5xl font-extrabold text-red-600 font-[Montserrat,sans-serif]"><?= e($branch['name']) ?></h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-start mb-12" data-reveal>
            <div class="flex flex-col justify-start">
                <div class="bg-(--card) p-6 rounded-lg space-y-6">
                    <div>
                        <h2 class="text-lg font-bold text-red-600 mb-2">Address</h2>
                        <p class="text-(--foreground) leading-relaxed whitespace-pre-wrap"><?= e($branch['address']) ?></p>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-red-600 mb-2">Phone</h2>
                        <p class="text-(--foreground)"><a href="tel:<?= e($branch['contact1']) ?>" class="hover:text-red-600 transition"><?= e($branch['contact1']) ?></a></p>
                        <?php if (! empty($branch['contact2'])): ?>
                            <p class="text-(--foreground)"><a href="tel:<?= e($branch['contact2']) ?>" class="hover:text-red-600 transition"><?= e($branch['contact2']) ?></a></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-red-600 mb-2">Email</h2>
                        <p class="text-(--foreground)"><a href="mailto:<?= e($branch['email']) ?>" class="hover:text-red-600 transition break-all"><?= e($branch['email']) ?></a></p>
                    </div>

                    <?php if ($otherBranches !== []): ?>
                        <div class="border-t border-(--card) pt-6">
                            <h2 class="text-2xl font-bold text-red-600 mb-6 font-[Montserrat,sans-serif]">Other Branches</h2>
                            <div class="flex flex-wrap gap-3">
                                <?php foreach ($otherBranches as $other): ?>
                                    <a href="/branches/<?= e($other['slug']) ?>" class="inline-block group">
                                        <div class="px-6 py-3 border-2 border-red-600 rounded-full text-red-600 font-semibold hover:bg-red-600 hover:text-white transition cursor-pointer"><?= e($other['name']) ?></div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($branchImage !== null): ?>
                <div class="flex items-center justify-center">
                    <div class="w-full bg-gray-200 rounded-2xl overflow-hidden shadow-lg border-2 border-red-600">
                        <img src="<?= e($branchImage) ?>" alt="<?= e($branch['name']) ?>" class="w-full h-auto object-cover min-h-[300px] max-h-[400px]">
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if (! empty($branch['latitude']) && ! empty($branch['longitude'])): ?>
            <div class="mt-16 pt-12 border-t border-(--card)" data-reveal>
                <h2 class="text-2xl font-bold text-red-600 mb-6 font-[Montserrat,sans-serif]">Location</h2>
                <div class="w-full rounded-2xl overflow-hidden shadow-lg border-2 border-red-600">
                    <div id="branch-map" class="w-full h-[400px]" data-latitude="<?= e($branch['latitude']) ?>" data-longitude="<?= e($branch['longitude']) ?>"></div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
