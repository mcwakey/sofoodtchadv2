<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['partners', 'eyebrow' => null, 'title' => null, 'intro' => null]));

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

foreach (array_filter((['partners', 'eyebrow' => null, 'title' => null, 'intro' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php if($partners->isNotEmpty()): ?>
<section class="sf-partner-signature sf-on-inverse" style="--sf-ps-img-sm:url('<?php echo e(optimized_photo('atelier-tri-700.jpg', 768)); ?>');--sf-ps-img-md:url('<?php echo e(optimized_photo('atelier-tri-1100.jpg', 1200)); ?>');--sf-ps-img-lg:url('<?php echo e(optimized_photo('atelier-tri-1800.jpg', 1800)); ?>');--sf-ps-focus:68% 46%" aria-label="<?php echo e($title ?? __('site.partners.directory')); ?>">
    <span class="sf-visually-hidden"><?php echo e(__('fidelity.partner_signature.image_alt')); ?></span>
    <div class="sf-partner-signature__inner">
        <header class="sf-partner-signature__head">
            <p class="sf-eyebrow sf-eyebrow--gold"><?php echo e($eyebrow ?? __('fidelity.partner_signature.eyebrow')); ?></p>
            <h2 class="sf-partner-signature__title"><?php echo e($title ?? __('fidelity.partner_signature.title')); ?></h2>
            <?php if($intro): ?><p class="sf-partner-signature__intro"><?php echo e($intro); ?></p><?php endif; ?>
        </header>
        <div class="sf-partner-signature__strip">
            <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="sf-partner-sig-item" href="<?php echo e(route('partners.index')); ?>">
                    <span class="sf-partner-sig-item__index"><?php echo e(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)); ?></span>
                    <strong class="sf-partner-sig-item__name"><?php echo e($partner->name); ?></strong>
                    <span class="sf-partner-sig-item__role"><?php echo e(__("ui.partner_types.{$partner->type}")); ?></span>
                    <span class="sf-partner-sig-item__rule" aria-hidden="true"></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="sf-partner-signature__cta"><a class="sf-partner-signature__link" href="<?php echo e(route('partners.index')); ?>"><?php echo e(__('fidelity.partner_signature.cta')); ?> <i data-lucide="<?php echo e(app()->getLocale() === 'ar' ? 'arrow-left' : 'arrow-right'); ?>" class="sf-icon-directional"></i></a></div>
    </div>
</section>
<?php endif; ?>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views/components/partner-signature.blade.php ENDPATH**/ ?>