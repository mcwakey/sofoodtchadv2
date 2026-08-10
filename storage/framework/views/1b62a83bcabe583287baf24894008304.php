<!doctype html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() === 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#294E2D">
    <title><?php echo $__env->yieldContent('title', __('site.brand.name')); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', setting('seo_default_description', __('site.brand.description'))); ?>">
    <?php if(config('control-room.preview')): ?><meta name="robots" content="noindex,nofollow"><?php endif; ?>
    <script type="text/javascript">
        (() => {
            try {
                const savedTheme = localStorage.getItem('sf-theme');
                const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                const theme = savedTheme === 'dark' || savedTheme === 'light' ? savedTheme : preferredTheme;
                document.documentElement.dataset.theme = theme;
                document.documentElement.style.colorScheme = theme;
            } catch (_) {}
        })();
    </script>
    <link rel="canonical" href="<?php echo $__env->yieldContent('canonical', canonical_url()); ?>">
    <?php $__currentLoopData = ['fr', 'en', 'ar']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alternateLocale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <link rel="alternate" hreflang="<?php echo e($alternateLocale); ?>" href="<?php echo e(localized_url($alternateLocale)); ?>">
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <link rel="alternate" hreflang="x-default" href="<?php echo e(localized_url('fr')); ?>">
    <meta property="og:site_name" content="<?php echo e(__('site.brand.name')); ?>">
    <meta property="og:type" content="<?php echo $__env->yieldContent('og_type', 'website'); ?>">
    <meta property="og:url" content="<?php echo $__env->yieldContent('canonical', canonical_url()); ?>">
    <meta property="og:title" content="<?php echo $__env->yieldContent('og_title', trim($__env->yieldContent('title', __('site.brand.name')))); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('og_description', trim($__env->yieldContent('meta_description', setting('seo_default_description', __('site.brand.description'))))); ?>">
    <meta property="og:image" content="<?php echo $__env->yieldContent('og_image', setting('seo_social_image') ?: asset('assets/photography/hero-08.jpg')); ?>">
    <meta property="og:locale" content="<?php echo e(app()->getLocale()); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/brand/sofood-logo.png')); ?>">
    <?php if(setting('analytics_enabled') && setting('analytics_measurement_id')): ?><meta name="ga-measurement-id" content="<?php echo e(setting('analytics_measurement_id')); ?>"><?php endif; ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="sf-site">
    <a class="sf-skip-link" href="#main-content"><?php echo e(__('site.common.skip')); ?></a>
    <?php if (isset($component)) { $__componentOriginalfd1f218809a441e923395fcbf03e4272 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfd1f218809a441e923395fcbf03e4272 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.header','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfd1f218809a441e923395fcbf03e4272)): ?>
<?php $attributes = $__attributesOriginalfd1f218809a441e923395fcbf03e4272; ?>
<?php unset($__attributesOriginalfd1f218809a441e923395fcbf03e4272); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfd1f218809a441e923395fcbf03e4272)): ?>
<?php $component = $__componentOriginalfd1f218809a441e923395fcbf03e4272; ?>
<?php unset($__componentOriginalfd1f218809a441e923395fcbf03e4272); ?>
<?php endif; ?>
    <main id="main-content" class="sf-main">
        <?php if(session('success') || session('warning') || session('error')): ?>
            <div class="sf-status-banner" role="status" aria-live="polite">
                <div class="sf-alert sf-alert--<?php echo e(session('success') ? 'success' : (session('warning') ? 'warning' : 'error')); ?>">
                    <i data-lucide="<?php echo e(session('success') ? 'check' : 'circle-alert'); ?>" class="sf-alert__icon"></i>
                    <div class="sf-alert__body"><?php echo e(session('success') ?? session('warning') ?? session('error')); ?></div>
                </div>
            </div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    <?php if (isset($component)) { $__componentOriginal8a8716efb3c62a45938aca52e78e0322 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a8716efb3c62a45938aca52e78e0322 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $attributes = $__attributesOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__attributesOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a8716efb3c62a45938aca52e78e0322)): ?>
<?php $component = $__componentOriginal8a8716efb3c62a45938aca52e78e0322; ?>
<?php unset($__componentOriginal8a8716efb3c62a45938aca52e78e0322); ?>
<?php endif; ?>

    <?php if(setting('analytics_enabled') && setting('analytics_measurement_id') && !request()->cookie('sf_analytics_consent')): ?>
        <aside class="sf-cookie-consent sf-stack sf-stack--sm" x-data="cookieConsent" aria-label="Cookies">
            <p><?php echo e(__('site.cookie.text')); ?> <a href="<?php echo e(route('legal.privacy')); ?>"><?php echo e(__('site.cookie.learn')); ?></a></p>
            <div class="sf-cluster">
                <button class="sf-btn sf-btn--primary sf-btn--sm" type="button" @click="accept"><?php echo e(__('site.cookie.accept')); ?></button>
                <button class="sf-btn sf-btn--outline sf-btn--sm" type="button" @click="reject"><?php echo e(__('site.cookie.reject')); ?></button>
            </div>
        </aside>
    <?php endif; ?>

    <script type="application/ld+json"><?php echo json_encode(organization_schema(), JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofoodtchadv2\resources\views/layouts/app.blade.php ENDPATH**/ ?>