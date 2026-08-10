<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['href' => null, 'variant' => 'primary', 'size' => 'md', 'type' => 'button', 'icon' => null, 'iconStart' => null, 'external' => false]));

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

foreach (array_filter((['href' => null, 'variant' => 'primary', 'size' => 'md', 'type' => 'button', 'icon' => null, 'iconStart' => null, 'external' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php ($classes = "sf-btn sf-btn--{$variant} sf-btn--{$size}"); ?>
<?php if($href): ?>
    <a href="<?php echo e($href); ?>" <?php echo e($attributes->class($classes)); ?> <?php if($external): ?> target="_blank" rel="noopener" <?php endif; ?>>
        <?php if($iconStart): ?><i data-lucide="<?php echo e($iconStart); ?>" class="sf-icon-directional"></i><?php endif; ?><?php echo e($slot); ?><?php if($icon): ?><i data-lucide="<?php echo e($icon); ?>" class="sf-icon-directional"></i><?php endif; ?>
    </a>
<?php else: ?>
    <button type="<?php echo e($type); ?>" <?php echo e($attributes->class($classes)); ?>><?php if($iconStart): ?><i data-lucide="<?php echo e($iconStart); ?>" class="sf-icon-directional"></i><?php endif; ?><?php echo e($slot); ?><?php if($icon): ?><i data-lucide="<?php echo e($icon); ?>" class="sf-icon-directional"></i><?php endif; ?></button>
<?php endif; ?>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofoodtchadv2\resources\views/components/button.blade.php ENDPATH**/ ?>