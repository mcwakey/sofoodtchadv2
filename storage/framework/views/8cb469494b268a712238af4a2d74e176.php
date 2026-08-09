<?php $__env->startSection('title', __('site.products.title').' — '.__('site.brand.name')); ?>
<?php $__env->startSection('meta_description', __('site.products.intro')); ?>

<?php $__env->startSection('content'); ?>
<section class="sf-section sf-section--sm sf-section--soft"><div class="sf-container sf-stack">
    <nav class="sf-breadcrumb" aria-label="<?php echo e(__('site.nav.products')); ?>"><a href="<?php echo e(route('home')); ?>"><?php echo e(__('site.nav.home')); ?></a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page"><?php echo e(__('site.nav.products')); ?></span></nav>
    <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('fidelity.products.catalogue'),'title' => __('fidelity.products.title'),'intro' => __('fidelity.products.intro'),'as' => 'h1','swoosh' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.products.catalogue')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.products.title')),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.products.intro')),'as' => 'h1','swoosh' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
</div></section>
<section class="sf-section sf-section--md"><div class="sf-container sf-stack sf-stack--lg">
    <form class="sf-catalogue-filters" action="<?php echo e(route('products.index')); ?>" method="get">
        <?php if(app()->getLocale() !== 'fr'): ?><input type="hidden" name="lang" value="<?php echo e(app()->getLocale()); ?>"><?php endif; ?>
        <label class="sf-field sf-catalogue-search"><span class="sf-visually-hidden"><?php echo e(__('site.common.search')); ?></span><span class="sf-inputgroup"><i class="sf-inputgroup__icon" data-lucide="search"></i><input class="sf-input" name="q" type="search" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('fidelity.products.search')); ?>"><?php if(request()->filled('q')): ?><a class="sf-iconbtn sf-iconbtn--sm sf-inputgroup__clear" href="<?php echo e(route('products.index', array_filter(['type'=>request('type')]))); ?>" aria-label="<?php echo e(__('site.common.clear')); ?>"><i data-lucide="x"></i></a><?php endif; ?></span></label>
        <?php if($categories->count() > 1): ?><label class="sf-field sf-catalogue-select"><span class="sf-visually-hidden"><?php echo e(__('site.products.category')); ?></span><select class="sf-select" name="category" onchange="this.form.requestSubmit()"><option value=""><?php echo e(__('site.products.all_categories')); ?></option><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($item->slug); ?>" <?php if(request('category', $category->slug ?? '') === $item->slug): echo 'selected'; endif; ?>><?php echo e($item->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label><?php endif; ?>
        <label class="sf-field sf-catalogue-select"><span class="sf-visually-hidden"><?php echo e(__('site.products.type')); ?></span><select class="sf-select" name="type" onchange="this.form.requestSubmit()"><option value=""><?php echo e(__('fidelity.products.all_types')); ?></option><?php $__currentLoopData = array_keys($types); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($type); ?>" <?php if(request('type') === $type): echo 'selected'; endif; ?>><?php echo e(__('site.products.'.$type)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
        <p class="sf-filterbar__count"><?php echo e(trans_choice('ui.product_count', $products->total(), ['count' => $products->total()])); ?></p>
    </form>
    <div class="sf-grid sf-grid--3"><?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="sf-empty"><div class="sf-empty__icon"><i data-lucide="package-search"></i></div><h2 class="sf-empty__title"><?php echo e(__('site.products.none')); ?></h2><?php if(request()->hasAny(['q','category','type'])): ?><a class="sf-btn sf-btn--outline sf-btn--md" href="<?php echo e(route('products.index')); ?>"><?php echo e(__('site.common.clear')); ?></a><?php endif; ?></div><?php endif; ?></div>
    <?php if($products->hasPages()): ?><div class="sf-pagination-wrap"><?php echo e($products->withQueryString()->links()); ?></div><?php endif; ?>
</div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views/products/index.blade.php ENDPATH**/ ?>