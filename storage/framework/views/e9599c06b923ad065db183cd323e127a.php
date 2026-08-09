<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['eyebrow' => null, 'title', 'intro' => null, 'center' => false, 'inverse' => false, 'as' => 'h2', 'swoosh' => false]));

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

foreach (array_filter((['eyebrow' => null, 'title', 'intro' => null, 'center' => false, 'inverse' => false, 'as' => 'h2', 'swoosh' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div <?php echo e($attributes->class(['sf-section-heading', 'sf-section-heading--center' => $center, 'sf-section-heading--inverse' => $inverse])); ?>>
    <?php if($eyebrow): ?><p class="sf-eyebrow <?php echo e($inverse ? 'sf-eyebrow--inverse' : ''); ?>"><?php echo e($eyebrow); ?></p><?php endif; ?>
    <?php if($as === 'h1'): ?><h1 class="sf-section-heading__title"><?php echo e($title); ?></h1><?php else: ?><h2 class="sf-section-heading__title"><?php echo e($title); ?></h2><?php endif; ?>
    <?php if($swoosh): ?><span class="sf-swoosh" aria-hidden="true"></span><?php endif; ?>
    <?php if($intro): ?><p class="sf-section-heading__intro"><?php echo e($intro); ?></p><?php endif; ?>
</div>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views/components/section-heading.blade.php ENDPATH**/ ?>