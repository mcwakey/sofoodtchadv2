<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['steps']));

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

foreach (array_filter((['steps']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="sf-timeline">
    <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="sf-timeline__step">
            <div class="sf-timeline__rail"><span class="sf-timeline__dot"><i data-lucide="<?php echo e(in_array($step->icon, ['leaf','cog','shield-check','truck','package']) ? $step->icon : 'check'); ?>"></i></span><?php if (! ($loop->last)): ?><span class="sf-timeline__line"></span><?php endif; ?></div>
            <div class="sf-timeline__content"><h3 class="sf-timeline__title"><?php echo e($step->title); ?></h3><p class="sf-timeline__text"><?php echo e($step->description); ?></p></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\components\process-timeline.blade.php ENDPATH**/ ?>