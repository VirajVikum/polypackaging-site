<?php
if ($selectedType !== null && ($selectedType['description'] ?? '') === '') {
    $selectedType['description'] = 'Explore our range of products';
}
?>
<div class="min-h-screen bg-(--background) px-4 sm:px-6 md:px-8 py-12">
    <div class="max-w-7xl mx-auto">
        <?php if ($selectedType !== null): ?>
            <div class="text-center mb-8 bg-white p-6 rounded-lg border-l-4 border-red-600" data-reveal>
                <h2 class="text-4xl font-bold text-red-600 mb-2"><?= e($selectedType['name']) ?></h2>
                <p class="text-(--foreground) text-base"><?= e($selectedType['description']) ?></p>
            </div>
        <?php endif; ?>

        <?php if ($selectedProducts !== []): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php foreach ($selectedProducts as $product): ?>
                    <a href="/products/<?= e($product['slug']) ?>" class="group" data-reveal>
                        <div class="bg-white text-black rounded-2xl shadow-lg border-2 border-red-600 overflow-hidden transition-transform hover:-translate-y-2 cursor-pointer h-full flex flex-col">
                            <div class="w-full h-48 overflow-hidden bg-gray-200">
                                <img src="<?= e($product['image']) ?>" alt="<?= e($product['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                            <div class="flex-1 flex flex-col p-5">
                                <h3 class="font-bold text-lg mb-2"><?= e($product['title']) ?></h3>
                                <p class="text-sm opacity-80 mb-4 flex-1 line-clamp-3"><?= e($product['description']) ?></p>
                                <div class="px-3 py-2 rounded-full bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition w-full text-sm text-center cursor-pointer">More Details</div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12" data-reveal><p class="text-(--foreground) text-lg">No products available for this category.</p></div>
        <?php endif; ?>
    </div>
</div>
