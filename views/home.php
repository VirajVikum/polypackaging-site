<?php
$sliderImages = site_json('home.slider_images');
if ($sliderImages === []) {
    $sliderImages = $GLOBALS['content_defaults']['home.slider_images'];
}
$allProducts = [];
foreach ($productTypes as $type) {
    foreach ($type['products'] as $product) {
        $allProducts[] = $product;
    }
}
$whoWeAreText = (string) site_content('home.who_we_are');
$testimonials = site_json('home.testimonials');
$clientImages = site_json('home.client_images');
?>
<div class="min-h-screen w-full flex flex-col bg-(--background) text-(--foreground)">

    <section class="border-b px-2 sm:px-4 md:px-0">
        <div class="main-slider absolute top-0 left-0 right-0 w-full h-152 overflow-hidden flex items-center justify-center bg-black/90 shadow-2xl">
            <?php foreach ($sliderImages as $index => $image): ?>
                <img class="main-slide absolute top-0 left-0 w-full h-full object-cover z-10 <?= $index === 0 ? '' : 'hidden' ?>" src="<?= e($image['src']) ?>" alt="<?= e($image['alt']) ?>" data-text="<?= e($image['text']) ?>" data-main-slide>
            <?php endforeach; ?>
            <div class="absolute left-0 bottom-0 w-full flex flex-col items-start justify-end z-20 p-8 pointer-events-none">
                <span id="main-slider-text" class="text-2xl md:text-4xl font-bold text-left px-0 py-0 pb-0 tracking-tight transition-all duration-1000 ease-out" style="font-family: Michroma, Montserrat, sans-serif; text-shadow: 0 2px 8px #ddb9b9; font-weight: 900; -webkit-text-stroke: 0.4px #111010; letter-spacing: -0.02em;"><?= e($sliderImages[0]['text']) ?></span>
            </div>
            <button type="button" class="main-slider-prev absolute left-4 top-1/2 -translate-y-1/2 z-30 p-0 bg-transparent border-none outline-none" aria-label="Previous slide">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><polyline points="32,12 16,24 32,36" stroke="#d32f2f" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" fill="none"></polyline></svg>
            </button>
            <button type="button" class="main-slider-next absolute right-4 top-1/2 -translate-y-1/2 z-30 p-0 bg-transparent border-none outline-none" aria-label="Next slide">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><polyline points="16,12 32,24 16,36" stroke="#d32f2f" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" fill="none"></polyline></svg>
            </button>
        </div>
    </section>

    <section style="margin-top: calc(38rem - 8rem);" class="py-10 sm:py-14 md:py-16 flex justify-center border-b bg-transparent px-2 sm:px-4 md:px-0">
        <div class="max-w-3xl w-full flex flex-col items-center px-2 sm:px-6 md:px-10 py-6 sm:py-8 md:py-10">
            <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold mb-8 sm:mb-10 md:mb-12 text-red-600 font-[Montserrat,sans-serif] tracking-tight drop-shadow-lg text-center">
                Who We Are
                <span class="block mx-auto mt-2 w-16 h-1 rounded-full bg-linear-to-r from-red-500 via-black to-red-500 opacity-80"></span>
            </h2>
            <p class="text-base sm:text-lg md:text-xl font-normal text-center text-(--foreground) font-[Inter,sans-serif] leading-relaxed max-w-2xl mt-4 mb-0" data-typewriter data-speed="7" data-text="<?= e($whoWeAreText) ?>"></p>
        </div>
    </section>



    <section data-reveal class="py-8 sm:py-10 md:py-12 border-b bg-(--background) px-2 sm:px-4 md:px-0 in-view">
        <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold mb-8 sm:mb-10 md:mb-12 text-red-600 font-[Montserrat,sans-serif] tracking-tight drop-shadow-lg text-center">Our Products</h2>
        <?php if ($allProducts !== []): ?>
            <div class="product-slider relative w-full max-w-6xl mx-auto flex items-center overflow-visible">
                <div class="flex flex-col justify-center items-center h-full mr-2">
                    <button type="button" class="product-slider-prev rounded-full bg-red-600 hover:bg-red-700 p-2 shadow" aria-label="Previous slide">
                        <svg width="22" height="22" viewBox="0 0 18 18" fill="none"><path d="M12 15L6 9L12 3" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </button>
                </div>
                <div class="product-slider-viewport relative flex-1 overflow-hidden">
                    <div class="product-slider-track flex items-stretch">
                        <?php for ($copy = 0; $copy < 3; $copy++): ?>
                            <?php foreach ($allProducts as $product): ?>
                                <div class="product-slide flex-1 px-2 sm:px-3">
                                    <div class="bg-white text-black rounded-2xl shadow-lg border-2 border-red-600 flex flex-col items-stretch overflow-hidden transition-transform hover:-translate-y-1" style="height: 340px; min-height: 300px; max-height: 380px;">
                                        <div class="w-full flex items-center justify-center overflow-hidden" style="height: 50%;">
                                            <img src="<?= e($product['image']) ?>" alt="<?= e($product['title']) ?>" class="w-full h-full object-cover shadow">
                                        </div>
                                        <div class="flex-1 flex flex-col items-center pb-3 pt-3 px-3 sm:pb-5 sm:pt-5 sm:px-5 min-h-0">
                                            <div class="w-full flex-1 flex flex-col justify-start min-h-0">
                                                <div class="font-bold text-base sm:text-lg mb-2 mt-0 text-center"><?= e($product['title']) ?></div>
                                                <div class="text-xs sm:text-sm opacity-80 mb-4 text-center" style="word-break: break-word; line-height: 1.3em; min-height: 4.2em;"><?= e($product['description']) ?></div>
                                            </div>
                                            <a href="/products/<?= e($product['slug']) ?>" class="px-3 py-1 rounded-full bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition w-full mt-auto text-xs sm:text-base border border-red-600 text-center block" style="margin-bottom: 0;">More</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="flex flex-col justify-center items-center h-full ml-2">
                    <button type="button" class="product-slider-next rounded-full bg-red-600 hover:bg-red-700 p-2 shadow" aria-label="Next slide">
                        <svg width="22" height="22" viewBox="0 0 18 18" fill="none"><path d="M6 3L12 9L6 15" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </button>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-12"><p class="text-(--foreground) text-lg">No products available at the moment.</p></div>
        <?php endif; ?>
    </section>

    <section data-reveal class="py-10 sm:py-14 md:py-16 border-b bg-(--background) px-2 sm:px-4 md:px-0 in-view">
        <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold mb-8 sm:mb-10 md:mb-12 text-red-600 font-[Montserrat,sans-serif] tracking-tight drop-shadow-lg text-center">Testimonials</h2>
        <div class="testimonial-carousel relative flex flex-col items-center w-full px-2 min-h-95 overflow-hidden">
            <div class="w-full max-w-xl mx-auto transition-opacity duration-500">
                <?php foreach ($testimonials as $index => $testimonial): ?>
                    <div class="testimonial-card <?= $index === 0 ? '' : 'hidden' ?>" data-testimonial="<?= $index ?>">
                        <div class="relative flex flex-col items-center min-w-[320px] max-w-xl w-full mx-auto">
                            <div class="group rounded-3xl bg-white shadow-xl p-8 flex flex-col items-center border border-red-200 w-full overflow-hidden z-10 transition-all duration-300" style="min-height: 340px; max-height: 340px; height: 340px; border-bottom-width: 0;">
                                <div class="flex items-center gap-1 mb-4"><span class="text-yellow-400 text-2xl">★</span><span class="text-yellow-400 text-2xl">★</span><span class="text-yellow-400 text-2xl">★</span><span class="text-yellow-400 text-2xl">★</span><span class="text-yellow-400 text-2xl">★</span></div>
                                <p class="text-lg text-black text-center mb-6 italic">&ldquo;<?= e($testimonial['text']) ?>&rdquo;</p>
                                <div class="font-bold text-red-600 text-base"><?= e($testimonial['name']) ?></div>
                                <div class="text-sm text-black"><?= e($testimonial['role']) ?><span class="font-semibold <?= e($testimonial['companyClass']) ?>"><?= e($testimonial['company']) ?></span></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="flex justify-center gap-2 mt-4">
                <?php foreach ($testimonials as $index => $testimonial): ?>
                    <button type="button" class="testimonial-dot h-2.5 w-2.5 rounded-full <?= $index === 0 ? 'bg-red-400' : 'bg-gray-400/40' ?>" data-testimonial-dot="<?= $index ?>" aria-label="Go to testimonial <?= $index + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section data-reveal class="py-10 sm:py-14 md:py-16 border-b bg-(--background) px-2 sm:px-4 md:px-0 in-view">
        <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold mb-8 sm:mb-10 md:mb-12 text-red-600 font-[Montserrat,sans-serif] tracking-tight drop-shadow-lg text-center">Our Clients</h2>
        <div class="client-ribbon relative w-full overflow-hidden py-6 bg-transparent flex flex-col gap-4">
            <?php foreach ([0, 1] as $row): ?>
                <div class="flex items-center gap-10 <?= $row === 0 ? 'client-ribbon-left' : 'client-ribbon-right' ?>">
                    <?php for ($repeat = 0; $repeat < 2; $repeat++): ?>
                        <?php foreach ($clientImages as $image): ?>
                            <img src="<?= e(client_image_url((string) $image)) ?>" alt="Client logo" class="h-14 w-auto object-contain opacity-80 hover:opacity-100 transition duration-200 drop-shadow-lg" draggable="false">
                        <?php endforeach; ?>
                    <?php endfor; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>