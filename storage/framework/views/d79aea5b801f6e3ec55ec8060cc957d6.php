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
    $lookupName = \Illuminate\Support\Str::of($partner->getTranslation('name', 'fr'))->lower()->ascii()->replaceMatches('/[^a-z0-9]+/', ' ')->trim()->value();
    $verifiedBrands = [
        'star oil tchad' => ['logo' => asset('assets/partners/star-oil.svg'), 'website' => 'https://staroilgroup.com/'],
    ];
    $verifiedBrand = $verifiedBrands[$lookupName] ?? null;
    $logoUrl = $partner->logo_url ?: ($verifiedBrand['logo'] ?? null);
    $website = $partner->website ?: ($verifiedBrand['website'] ?? null);
?>
<article class="sf-card sf-partner-card sf-partner-card--lg <?php echo e($logoUrl ? 'sf-partner-card--with-logo' : 'sf-partner-card--text'); ?> <?php echo e($website ? 'sf-card--interactive' : ''); ?>">
    <?php if($logoUrl): ?>
        <span class="sf-partner-card__logo"><img src="<?php echo e($logoUrl); ?>" alt="" loading="lazy"></span>
    <?php else: ?>
        <span class="sf-partner-card__initial" aria-hidden="true"><?php echo e($initials); ?></span>
    <?php endif; ?>
    <span class="sf-partner-card__copy">
        <strong class="sf-partner-card__name"><?php if($website): ?><a href="<?php echo e($website); ?>" target="_blank" rel="noopener"><?php echo e($partner->name); ?> <i data-lucide="external-link"></i></a><?php else: ?><?php echo e($partner->name); ?><?php endif; ?></strong>
        <span class="sf-partner-card__role"><?php echo e(__("ui.partner_types.{$partner->type}")); ?></span>
        <?php if($partner->description): ?><span class="sf-partner-card__desc"><?php echo e($partner->description); ?></span><?php endif; ?>
    </span>
</article>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views/components/partner-card.blade.php ENDPATH**/ ?>