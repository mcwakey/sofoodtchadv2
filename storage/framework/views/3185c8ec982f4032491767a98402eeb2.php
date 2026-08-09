<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => null, 'description' => null]));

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

foreach (array_filter((['title' => null, 'description' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<section class="sf-newsletter">
    <h2 class="sf-newsletter__title"><?php echo e($title ?? __('fidelity.newsletter.title')); ?></h2>
    <?php if($description): ?><p class="sf-newsletter__text"><?php echo e($description); ?></p><?php endif; ?>
    <form class="sf-newsletter__form" action="<?php echo e(route('contact.index')); ?>" method="get">
        <?php if(app()->getLocale() !== 'fr'): ?><input type="hidden" name="lang" value="<?php echo e(app()->getLocale()); ?>"><?php endif; ?>
        <input class="sf-input" type="email" name="email" aria-label="<?php echo e(__('site.contact.email')); ?>" placeholder="<?php echo e(__('fidelity.newsletter.placeholder')); ?>" required>
        <button class="sf-btn sf-btn--primary sf-btn--md" type="submit"><?php echo e(__('fidelity.newsletter.cta')); ?></button>
    </form>
</section>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\components\newsletter.blade.php ENDPATH**/ ?>