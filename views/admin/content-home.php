<div class="mx-auto max-w-5xl space-y-6">
    <form method="post" action="/admin/content/home" enctype="multipart/form-data" class="space-y-8 rounded-2xl border border-(--border) bg-(--card) p-6">
        <?= csrf_field() ?>

        <section class="space-y-3">
            <h2 class="text-lg font-bold text-red-600">Who We Are</h2>
            <textarea name="who_we_are" rows="5" class="field-input h-auto py-3"><?= e(old('who_we_are', $whoWeAre)) ?></textarea>
        </section>

        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-red-600">Main Slider</h2>
                <button type="button" class="rounded-full border border-red-600 px-4 py-1.5 text-sm font-semibold text-red-600 hover:bg-red-50" data-repeater-add="#slider-repeater" data-template="#slider-template">+ Add slide</button>
            </div>
            <div id="slider-repeater" class="space-y-4" data-repeater="sliders">
                <?php foreach ($sliders as $index => $slide): ?>
                    <div class="repeater-row grid gap-3 rounded-xl border border-(--border) p-4 md:grid-cols-[100px_1fr_1fr_1fr_auto]">
                        <div>
                            <img src="<?= e(image_url($slide['src'] ?? '')) ?>" alt="" class="h-20 w-20 rounded-lg object-cover">
                        </div>
                        <div class="space-y-1">
                            <label class="field-label">Image path</label>
                            <input name="sliders[<?= e((string) $index) ?>][src]" class="field-input" value="<?= e(old('sliders.' . $index . '.src', (string) ($slide['src'] ?? ''))) ?>">
                            <input type="file" name="slider_files[<?= e((string) $index) ?>]" accept="image/*" class="field-input text-xs">
                        </div>
                        <div class="space-y-1">
                            <label class="field-label">Alt text</label>
                            <input name="sliders[<?= e((string) $index) ?>][alt]" class="field-input" value="<?= e(old('sliders.' . $index . '.alt', (string) ($slide['alt'] ?? ''))) ?>">
                        </div>
                        <div class="space-y-1">
                            <label class="field-label">Slide text</label>
                            <input name="sliders[<?= e((string) $index) ?>][text]" class="field-input" value="<?= e(old('sliders.' . $index . '.text', (string) ($slide['text'] ?? ''))) ?>">
                        </div>
                        <button type="button" class="self-end rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white" data-repeater-remove>Remove</button>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if (field_error('sliders') !== ''): ?><p class="field-error"><?= field_error('sliders') ?></p><?php endif; ?>
        </section>

        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-red-600">Testimonials</h2>
                <button type="button" class="rounded-full border border-red-600 px-4 py-1.5 text-sm font-semibold text-red-600 hover:bg-red-50" data-repeater-add="#testimonial-repeater" data-template="#testimonial-template">+ Add testimonial</button>
            </div>
            <div id="testimonial-repeater" class="space-y-4" data-repeater="testimonials">
                <?php foreach ($testimonials as $index => $testimonial): ?>
                    <div class="repeater-row grid gap-3 rounded-xl border border-(--border) p-4 md:grid-cols-2">
                        <div class="space-y-1 md:col-span-2">
                            <label class="field-label">Quote</label>
                            <textarea name="testimonials[<?= e((string) $index) ?>][text]" rows="2" class="field-input h-auto py-2"><?= e(old('testimonials.' . $index . '.text', (string) ($testimonial['text'] ?? ''))) ?></textarea>
                        </div>
                        <div class="space-y-1"><label class="field-label">Name</label><input name="testimonials[<?= e((string) $index) ?>][name]" class="field-input" value="<?= e(old('testimonials.' . $index . '.name', (string) ($testimonial['name'] ?? ''))) ?>"></div>
                        <div class="space-y-1"><label class="field-label">Role</label><input name="testimonials[<?= e((string) $index) ?>][role]" class="field-input" value="<?= e(old('testimonials.' . $index . '.role', (string) ($testimonial['role'] ?? ''))) ?>"></div>
                        <div class="space-y-1"><label class="field-label">Company</label><input name="testimonials[<?= e((string) $index) ?>][company]" class="field-input" value="<?= e(old('testimonials.' . $index . '.company', (string) ($testimonial['company'] ?? ''))) ?>"></div>
                        <div class="space-y-1"><label class="field-label">Company color class</label><input name="testimonials[<?= e((string) $index) ?>][companyClass]" class="field-input" value="<?= e(old('testimonials.' . $index . '.companyClass', (string) ($testimonial['companyClass'] ?? ''))) ?>"></div>
                        <button type="button" class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white" data-repeater-remove>Remove testimonial</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-red-600">Client Logos</h2>
                <button type="button" class="rounded-full border border-red-600 px-4 py-1.5 text-sm font-semibold text-red-600 hover:bg-red-50" data-repeater-add="#client-repeater" data-template="#client-template">+ Add logo</button>
            </div>
            <div id="client-repeater" class="space-y-4" data-repeater="clients">
                <?php foreach ($clients as $index => $client): ?>
                    <div class="repeater-row flex flex-wrap items-end gap-3 rounded-xl border border-(--border) p-4">
                        <img src="<?= e(client_image_url((string) $client)) ?>" alt="" class="h-16 w-16 rounded-lg object-contain">
                        <div class="min-w-56 flex-1 space-y-1">
                            <label class="field-label">Image path or filename</label>
                            <input name="clients[<?= e((string) $index) ?>][image]" class="field-input" value="<?= e(old('clients.' . $index . '.image', (string) $client)) ?>">
                            <input type="file" name="client_files[<?= e((string) $index) ?>]" accept="image/*" class="field-input text-xs">
                        </div>
                        <button type="button" class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white" data-repeater-remove>Remove</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <button type="submit" class="btn btn-primary">Save homepage</button>
    </form>
</div>

<template id="slider-template">
    <div class="repeater-row grid gap-3 rounded-xl border border-(--border) p-4 md:grid-cols-[100px_1fr_1fr_1fr_auto]">
        <div class="text-xs text-muted-foreground">New slide</div>
        <div class="space-y-1"><label class="field-label">Image path</label><input name="sliders[__INDEX__][src]" class="field-input"><input type="file" name="slider_files[__INDEX__]" accept="image/*" class="field-input text-xs"></div>
        <div class="space-y-1"><label class="field-label">Alt text</label><input name="sliders[__INDEX__][alt]" class="field-input"></div>
        <div class="space-y-1"><label class="field-label">Slide text</label><input name="sliders[__INDEX__][text]" class="field-input"></div>
        <button type="button" class="self-end rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white" data-repeater-remove>Remove</button>
    </div>
</template>

<template id="testimonial-template">
    <div class="repeater-row grid gap-3 rounded-xl border border-(--border) p-4 md:grid-cols-2">
        <div class="space-y-1 md:col-span-2"><label class="field-label">Quote</label><textarea name="testimonials[__INDEX__][text]" rows="2" class="field-input h-auto py-2"></textarea></div>
        <div class="space-y-1"><label class="field-label">Name</label><input name="testimonials[__INDEX__][name]" class="field-input"></div>
        <div class="space-y-1"><label class="field-label">Role</label><input name="testimonials[__INDEX__][role]" class="field-input"></div>
        <div class="space-y-1"><label class="field-label">Company</label><input name="testimonials[__INDEX__][company]" class="field-input"></div>
        <div class="space-y-1"><label class="field-label">Company color class</label><input name="testimonials[__INDEX__][companyClass]" class="field-input"></div>
        <button type="button" class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white" data-repeater-remove>Remove testimonial</button>
    </div>
</template>

<template id="client-template">
    <div class="repeater-row flex flex-wrap items-end gap-3 rounded-xl border border-(--border) p-4">
        <div class="text-xs text-muted-foreground">New logo</div>
        <div class="min-w-56 flex-1 space-y-1"><label class="field-label">Image path or filename</label><input name="clients[__INDEX__][image]" class="field-input"><input type="file" name="client_files[__INDEX__]" accept="image/*" class="field-input text-xs"></div>
        <button type="button" class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white" data-repeater-remove>Remove</button>
    </div>
</template>
