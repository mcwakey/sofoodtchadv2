<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['product', 'variant' => 'default']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['product', 'variant' => 'default']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $family = $product->type === 'grilled' ? 'roasted' : ($product->type === 'roasted' ? 'toasted' : 'natural');
    $accent = "var(--sf-product-{$family})";
?>
<article class="sf-card sf-card--interactive sf-product-card sf-product-card--<?php echo e($variant); ?> <?php echo e($variant === 'compact' ? 'sf-card--horizontal' : ''); ?>">
    <span class="sf-card__rule" style="background: <?php echo e($accent); ?>" aria-hidden="true"></span>
    <a class="sf-product-link" href="<?php echo e(route('products.show', $product->slug)); ?>">
        <div class="sf-card__media sf-product-card__media">
            <?php if($product->image_url): ?>
                <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e(clean_public_title($product->name)); ?>" loading="lazy" width="640" height="520">
            <?php else: ?>
                <span class="sf-card__empty-media"><i data-lucide="package"></i></span>
            <?php endif; ?>
        </div>
        <div class="sf-card__body">
            <span class="sf-badge sf-badge--<?php echo e($family); ?>"><?php echo e($product->type_label); ?></span>
            <h3 class="sf-card__title"><?php echo e(clean_public_title($product->name)); ?></h3>
            <?php if($product->short_description && $variant !== 'compact'): ?><p class="sf-card__text"><?php echo e($product->short_description); ?></p><?php endif; ?>
            <div class="sf-product-card__meta">
                <?php if($product->price): ?><strong class="sf-product-card__price"><?php echo e(number_format((float) $product->price, 0, ',', ' ')); ?> <small>FCFA</small></strong><?php endif; ?>
                <?php if($product->relationLoaded('sizes') && $product->sizes->isNotEmpty() && $variant !== 'compact'): ?><span class="sf-card__text sf-product-card__formats"><?php echo e($product->sizes->pluck('name')->join(' · ')); ?></span><?php endif; ?>
            </div>
        </div>
    </a>
</article>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views/components/product-card.blade.php ENDPATH**/ ?>