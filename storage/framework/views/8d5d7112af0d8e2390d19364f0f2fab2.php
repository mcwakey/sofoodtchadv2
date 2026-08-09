<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['partner']));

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

foreach (array_filter((['partner']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $words = preg_split('/\s+/u', trim($partner->name));
    $initials = collect($words)->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->join('');
?>
<article class="sf-card sf-partner-card sf-partner-card--lg <?php echo e($partner->logo_url ? '' : 'sf-partner-card--text'); ?> <?php echo e($partner->website ? 'sf-card--interactive' : ''); ?>">
    <?php if($partner->logo_url): ?>
        <?php if($partner->website): ?><a class="sf-partner-card__logo-link" href="<?php echo e($partner->website); ?>" target="_blank" rel="noopener" aria-label="<?php echo e($partner->name); ?>"><img src="<?php echo e($partner->logo_url); ?>" alt="<?php echo e($partner->name); ?>" loading="lazy"></a><?php else: ?><img src="<?php echo e($partner->logo_url); ?>" alt="<?php echo e($partner->name); ?>" loading="lazy"><?php endif; ?>
    <?php else: ?>
        <span class="sf-partner-card__initial" aria-hidden="true"><?php echo e($initials); ?></span>
        <span class="sf-partner-card__copy">
            <strong class="sf-partner-card__name"><?php if($partner->website): ?><a href="<?php echo e($partner->website); ?>" target="_blank" rel="noopener"><?php echo e($partner->name); ?></a><?php else: ?><?php echo e($partner->name); ?><?php endif; ?></strong>
            <span class="sf-partner-card__role"><?php echo e(__("ui.partner_types.{$partner->type}")); ?></span>
            <?php if($partner->description): ?><span class="sf-partner-card__desc"><?php echo e($partner->description); ?></span><?php endif; ?>
        </span>
    <?php endif; ?>
</article>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\components\partner-card.blade.php ENDPATH**/ ?>