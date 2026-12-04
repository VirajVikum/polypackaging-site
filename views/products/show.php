<?php $imagePath = str_starts_with((string) $product['image'], '/') ? $product['image'] : '/' . $product['image']; ?>
<div class="min-h-screen bg-(--background) px-4 sm:px-6 md:px-8 py-12">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-8" data-reveal>
            <h1 class="text-4xl md:text-5xl font-extrabold text-red-600 font-[Montserrat,sans-serif]"><?= e($product['title']) ?></h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-start mb-12" data-reveal>
            <div class="flex flex-col justify-start">
                <?php if (! empty($product['type_name'])): ?>
                    <div class="inline-flex items-center mb-4">
                        <span class="text-sm text-red-600 font-semibold bg-red-50 px-3 py-1 rounded-full"><?= e($product['type_name']) ?></span>
                    </div>
                <?php endif; ?>
                <p class="text-lg text-(--foreground) mb-0 leading-relaxed italic"><?= e($product['description']) ?></p>
                <div class="bg-(--card) p-6 rounded-lg mb-6">
                    <p class="text-(--foreground) leading-relaxed whitespace-pre-wrap"><?= e($product['long_description']) ?></p>
                </div>

                <?php if ($relatedProducts !== []): ?>
                    <div>
                        <h2 class="text-3xl font-bold text-red-600 mb-8 font-[Montserrat,sans-serif]">Related Products</h2>
                        <div class="flex flex-wrap gap-3">
                            <?php foreach ($relatedProducts as $related): ?>
                                <a href="/products/<?= e($related['slug']) ?>" class="inline-block group">
                                    <div class="px-6 py-3 border-2 border-red-600 rounded-full text-red-600 font-semibold hover:bg-red-600 hover:text-white transition cursor-pointer"><?= e($related['title']) ?></div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="flex items-center justify-center">
                <div class="w-full bg-gray-200 rounded-2xl overflow-hidden shadow-lg border-2 border-red-600">
                    <img src="<?= e($imagePath) ?>" alt="<?= e($product['title']) ?>" class="w-full h-auto object-cover min-h-[350px] max-h-[350px]">
                </div>
            </div>
        </div>

        <div class="mt-16 pt-12 border-t border-(--card) bg-(--card) rounded-2xl p-8 text-center" data-reveal>
            <h2 class="text-2xl font-bold text-(--foreground) mb-4">Interested in this product?</h2>
            <p class="text-(--foreground) mb-6 text-lg">Contact us today to get a quote or discuss your packaging needs.</p>
            <a href="/contact" class="inline-block px-8 py-3 rounded-full bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition">Contact Us</a>
        </div>
    </div>
</div>
