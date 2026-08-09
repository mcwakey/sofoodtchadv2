<?php $__env->startSection('title', clean_public_title($product->name).' — '.__('site.brand.name')); ?>
<?php $__env->startSection('meta_description', $product->short_description ?: Str::limit(strip_tags($product->description), 155)); ?>
<?php $__env->startSection('og_image', $product->image_url ?: asset('assets/photography/hero-08.jpg')); ?>

<?php $__env->startSection('content'); ?>
<?php
    $gallery = $product->images->pluck('image_path')->map(fn($path) => media_url($path))->filter()->values();
    $defaultSize = $product->sizes->first()?->name;
    $family = $product->type === 'grilled' ? 'roasted' : ($product->type === 'roasted' ? 'toasted' : 'natural');
?>
<section class="sf-section sf-section--sm"><div class="sf-container">
    <nav class="sf-breadcrumb" aria-label="<?php echo e(__('site.nav.products')); ?>"><a href="<?php echo e(route('home')); ?>"><?php echo e(__('site.nav.home')); ?></a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><a href="<?php echo e(route('products.index')); ?>"><?php echo e(__('site.nav.products')); ?></a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page"><?php echo e(clean_public_title($product->name)); ?></span></nav>
    <div class="sf-split sf-product-detail" x-data="{ active: <?php echo \Illuminate\Support\Js::from($gallery->first() ?: $product->image_url)->toHtml() ?>, size: <?php echo \Illuminate\Support\Js::from($defaultSize)->toHtml() ?>, tab: 'description' }">
        <div class="sf-gallery sf-product-gallery">
            <?php if($gallery->isNotEmpty()): ?><div class="sf-gallery__main"><img :src="active" alt="<?php echo e(clean_public_title($product->name)); ?>" width="760" height="760"></div><?php if($gallery->count() > 1): ?><div class="sf-gallery__thumbs"><?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button class="sf-gallery__thumb" type="button" @click="active = <?php echo \Illuminate\Support\Js::from($image)->toHtml() ?>" :aria-pressed="(active === <?php echo \Illuminate\Support\Js::from($image)->toHtml() ?>).toString()"><img src="<?php echo e($image); ?>" alt="" width="96" height="96"></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?> <?php else: ?><div class="sf-gallery__main sf-card__empty-media"><i data-lucide="package"></i></div><?php endif; ?>
        </div>
        <div class="sf-product-detail__summary">
            <span class="sf-badge sf-badge--<?php echo e($family); ?> sf-badge--lg"><?php echo e($product->type_label); ?></span>
            <h1><?php echo e(clean_public_title($product->name)); ?></h1>
            <?php if($product->short_description): ?><p class="sf-product-detail__lead"><?php echo e($product->short_description); ?></p><?php endif; ?>
            <div class="sf-product-attributes"><span class="sf-attr"><i data-lucide="leaf"></i><?php echo e(__('fidelity.products.attributes')[0]); ?></span><span class="sf-attr"><i data-lucide="map-pin"></i><?php echo e(__('fidelity.products.attributes')[1]); ?></span><span class="sf-attr"><i data-lucide="package"></i><?php echo e(__('fidelity.products.attributes')[2] ? str_replace(':count', $product->sizes->count(), __('fidelity.products.attributes')[2]) : ''); ?></span></div>
            <?php if($product->price): ?><p class="sf-product-detail__price"><?php echo e(number_format((float) $product->price, 0, ',', ' ')); ?> <small>FCFA · <span x-text="size"></span></small></p><?php endif; ?>
            <?php if($product->sizes->isNotEmpty()): ?><div class="sf-stack sf-stack--sm"><strong><?php echo e(__('fidelity.products.format')); ?></strong><div class="sf-sizes"><?php $__currentLoopData = $product->sizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><button class="sf-size" type="button" @click="size = <?php echo \Illuminate\Support\Js::from($size->name)->toHtml() ?>" :aria-pressed="(size === <?php echo \Illuminate\Support\Js::from($size->name)->toHtml() ?>).toString()"><?php echo e($size->name); ?></button><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div><?php endif; ?>
            <div class="sf-cluster"><?php ($wa = setting('contact_whatsapp', '+235 66 29 32 20')); ?><?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => 'https://wa.me/'.e(preg_replace('/\D+/', '', $wa)).'?text='.e(urlencode(__('site.products.inquiry', ['product' => clean_public_title($product->name)]))).'','variant' => 'whatsapp','size' => 'lg','external' => true,'iconStart' => 'message-circle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => 'https://wa.me/'.e(preg_replace('/\D+/', '', $wa)).'?text='.e(urlencode(__('site.products.inquiry', ['product' => clean_public_title($product->name)]))).'','variant' => 'whatsapp','size' => 'lg','external' => true,'icon-start' => 'message-circle']); ?><?php echo e(__('fidelity.products.inquire')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?><?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e(route('contact.index')).'','variant' => 'outline','size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('contact.index')).'','variant' => 'outline','size' => 'lg']); ?><?php echo e(__('fidelity.products.quote')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?></div>
            <div class="sf-quality-note"><i class="sf-quality-note__icon" data-lucide="shield-check"></i><span><strong class="sf-quality-note__title"><?php echo e(__('fidelity.products.quality')); ?></strong><span class="sf-quality-note__text"><?php echo e(__('fidelity.products.quality_note')); ?></span></span></div>
        </div>
        <div class="sf-product-tabs sf-product-tabs--wide">
            <div class="sf-tabs" role="tablist"><button class="sf-tab" type="button" role="tab" @click="tab='description'" :aria-selected="(tab==='description').toString()"><?php echo e(__('site.products.description')); ?></button><button class="sf-tab" type="button" role="tab" @click="tab='technical'" :aria-selected="(tab==='technical').toString()"><?php echo e(__('fidelity.products.technical')); ?></button></div>
            <div class="sf-product-tab-panel" x-show="tab==='description'"><?php if($product->description): ?><div class="sf-richtext"><?php echo safe_rich_text($product->description); ?></div><?php endif; ?></div>
            <div class="sf-product-tab-panel" x-show="tab==='technical'" x-cloak><table class="sf-spec"><tbody><?php if($product->sku): ?><tr><th><?php echo e(__('site.products.sku')); ?></th><td><?php echo e($product->sku); ?></td></tr><?php endif; ?><tr><th><?php echo e(__('fidelity.products.cooking')); ?></th><td><?php echo e($product->type_label); ?></td></tr><tr><th><?php echo e(__('site.products.sizes')); ?></th><td><?php echo e($product->sizes->pluck('name')->join(' · ')); ?></td></tr><tr><th><?php echo e(__('fidelity.products.origin')); ?></th><td><?php echo e(__('fidelity.products.origin_value')); ?></td></tr><tr><th><?php echo e(__('fidelity.products.storage')); ?></th><td><?php echo e(__('fidelity.products.storage_value')); ?></td></tr></tbody></table></div>
        </div>
    </div>
</div></section>
<?php if($relatedProducts->isNotEmpty()): ?><section class="sf-section sf-section--md sf-section--soft"><div class="sf-container sf-stack sf-stack--lg"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('site.products.related'),'title' => __('fidelity.products.related_title')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.products.related')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.products.related_title'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?><div class="sf-grid sf-grid--2"><?php $__currentLoopData = $relatedProducts->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $related,'variant' => 'compact']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($related),'variant' => 'compact']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div></section><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\products\show.blade.php ENDPATH**/ ?>