<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['post']));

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

foreach (array_filter((['post']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<article class="sf-card sf-card--interactive">
    <a class="sf-article-link sf-article-link--media" href="<?php echo e(route('blog.show', $post->slug)); ?>">
        <div class="sf-card__media sf-article-card__media">
            <?php if($post->image_url): ?><img src="<?php echo e($post->image_url); ?>" alt="" loading="lazy" width="640" height="420"><?php else: ?><span class="sf-card__empty-media"><i data-lucide="newspaper"></i></span><?php endif; ?>
        </div>
    </a>
    <div class="sf-card__body">
        <span class="sf-badge sf-badge--brand"><?php echo e(__('site.blog.'.$post->type)); ?></span>
        <h3 class="sf-card__title"><a href="<?php echo e(route('blog.show', $post->slug)); ?>"><?php echo e(clean_public_title($post->title)); ?></a></h3>
        <?php if($post->excerpt): ?><p class="sf-card__text"><?php echo e($post->excerpt); ?></p><?php endif; ?>
        <time class="sf-article-card__date" datetime="<?php echo e($post->published_at?->toDateString()); ?>"><?php echo e($post->published_at?->locale(app()->getLocale())->translatedFormat('j F Y')); ?></time>
    </div>
</article>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views/components/article-card.blade.php ENDPATH**/ ?>