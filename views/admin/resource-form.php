<div class="mx-auto max-w-3xl space-y-5">
    <a href="/admin/<?= e($resource) ?>" class="text-sm font-semibold text-red-600 hover:underline">&larr; Back to <?= e($config['label']) ?></a>

    <form method="post" action="/admin/<?= e($resource) ?><?= $id === null ? '/store' : '/' . (int) $id . '/update' ?>" enctype="multipart/form-data" class="space-y-6 rounded-2xl border border-(--border) bg-(--card) p-6">
        <?= csrf_field() ?>

        <?php foreach ($config['fields'] as $field): ?>
            <?php
            $name = (string) $field['name'];
            $label = (string) $field['label'];
            $type = (string) $field['type'];
            $value = old($name, (string) ($item[$name] ?? ''));
            ?>
            <div class="space-y-2">
                <label class="field-label" for="field-<?= e($name) ?>"><?= e($label) ?><?= ($field['required'] ?? false) ? ' *' : '' ?></label>

                <?php if ($type === 'textarea'): ?>
                    <textarea id="field-<?= e($name) ?>" name="<?= e($name) ?>" rows="4" class="field-input h-auto py-2"><?= $value ?></textarea>
                <?php elseif ($type === 'select'): ?>
                    <select id="field-<?= e($name) ?>" name="<?= e($name) ?>" class="field-input">
                        <option value="">Choose...</option>
                        <?php foreach ($productTypes as $option): ?>
                            <option value="<?= (int) $option['id'] ?>" <?= $value === (string) $option['id'] ? 'selected' : '' ?>><?= e($option['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php elseif ($type === 'image'): ?>
                    <?php if ($value !== ''): ?>
                        <img src="<?= e(image_url($value)) ?>" alt="Current image" class="mb-3 h-28 w-28 rounded-lg border border-(--border) object-cover">
                    <?php endif; ?>
                    <input type="hidden" name="<?= e($name) ?>" value="<?= $value ?>">
                    <input id="field-<?= e($name) ?>" type="file" name="<?= e($name) ?>" accept="image/*" class="field-input">
                    <p class="text-xs text-muted-foreground">Uploading a new image replaces the current one. JPG, PNG, GIF or WebP up to 5 MB.</p>
                <?php elseif ($type === 'images'): ?>
                    <?php
                    $max = (int) ($field['max'] ?? 5);
                    $maxBytes = (int) ($field['maxBytes'] ?? MAX_UPLOAD_BYTES);
                    $maxMb = (int) ceil($maxBytes / (1024 * 1024));
                    $existingRaw = (string) old($name . '_existing', (string) ($item[$name] ?? '[]'));
                    $currentImages = json_decode($existingRaw, true);
                    $currentImages = is_array($currentImages) ? array_values(array_filter($currentImages, static fn ($v) => is_string($v) && $v !== '')) : [];
                    $removedImages = $_SESSION['old'][$name . '_remove'] ?? [];
                    $removedImages = is_array($removedImages) ? $removedImages : [];
                    $currentImages = array_values(array_filter($currentImages, static fn ($img) => ! in_array($img, $removedImages, true)));
                    ?>
                    <input type="hidden" name="<?= e($name) ?>_existing" value="<?= e(json_encode($currentImages, JSON_UNESCAPED_SLASHES)) ?>">
                    <?php if ($currentImages !== []): ?>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-3">
                            <?php foreach ($currentImages as $img): ?>
                                <label class="block rounded-lg border border-(--border) p-2">
                                    <img src="<?= e(image_url($img)) ?>" alt="News image" class="h-24 w-full rounded object-cover mb-2">
                                    <span class="flex items-center gap-2 text-xs text-muted-foreground">
                                        <input type="checkbox" name="<?= e($name) ?>_remove[]" value="<?= e($img) ?>">
                                        Remove
                                    </span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <input id="field-<?= e($name) ?>" type="file" name="<?= e($name) ?>[]" accept="image/*" multiple class="field-input">
                    <p class="text-xs text-muted-foreground">You can upload up to <?= $max ?> images total. JPG, PNG, GIF or WebP up to <?= $maxMb ?> MB each.</p>
                <?php else: ?>
                    <input id="field-<?= e($name) ?>" type="<?= e($type) ?>" name="<?= e($name) ?>" value="<?= $value ?>" class="field-input" <?= ($field['required'] ?? false) ? 'required' : '' ?>>
                <?php endif; ?>

                <?php if (isset($field['help'])): ?><p class="text-xs text-muted-foreground"><?= e($field['help']) ?></p><?php endif; ?>
                <?php if (field_error($name) !== ''): ?><p class="field-error"><?= field_error($name) ?></p><?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">Save <?= e(strtolower($config['singular'])) ?></button>
            <a href="/admin/<?= e($resource) ?>" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>
