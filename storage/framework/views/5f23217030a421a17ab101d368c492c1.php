<?php $__env->startSection('title', clean_public_title($page->title).' — '.__('site.brand.name')); ?>
<?php $__env->startSection('meta_description', $page->meta_description ?: __('site.brand.description')); ?>

<?php $__env->startSection('content'); ?>
<header class="sf-section sf-section--sm sf-section--soft"><div class="sf-container sf-contact-intro">
    <nav class="sf-breadcrumb" aria-label="<?php echo e(clean_public_title($page->title)); ?>"><a href="<?php echo e(route('home')); ?>"><?php echo e(__('site.nav.home')); ?></a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page"><?php echo e(clean_public_title($page->title)); ?></span></nav>
    <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['title' => clean_public_title($page->title),'intro' => $page->meta_description,'as' => 'h1','swoosh' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(clean_public_title($page->title)),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->meta_description),'as' => 'h1','swoosh' => true]); ?>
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
</div></header>
<?php $__currentLoopData = $page->sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $content = $section->content ?? [];
        $title = resolve_locale($content['title'] ?? null);
        $text = resolve_locale($content['text'] ?? $content['content'] ?? null);
        $image = media_url($content['image'] ?? null);
    ?>
    <?php if($section->section_type === 'cta'): ?>
        <section class="sf-forest-cta"><div class="sf-container sf-forest-cta__inner"><div><h2 class="sf-forest-cta__title"><?php echo e($title); ?></h2></div><div class="sf-forest-cta__actions"><?php if($text): ?><p><?php echo e($text); ?></p><?php endif; ?> <?php if($content['button_url'] ?? null): ?><?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e($content['button_url']).'','variant' => 'accent']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e($content['button_url']).'','variant' => 'accent']); ?><?php echo e(resolve_locale($content['button_text'] ?? __('site.common.learn_more'))); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?><?php endif; ?></div></div></section>
    <?php else: ?>
        <section class="sf-section <?php echo e($loop->even ? 'sf-section--soft' : ''); ?>"><div class="sf-container <?php echo e($image ? 'sf-split' : 'sf-container--prose'); ?>"><?php if($image && $loop->even): ?><div class="sf-editorial-media"><img src="<?php echo e($image); ?>" alt="" loading="lazy"></div><?php endif; ?><div class="sf-stack"><?php if($title): ?><h2><?php echo e($title); ?></h2><?php endif; ?> <?php if($text): ?><div class="sf-richtext"><?php echo safe_rich_text($text); ?></div><?php endif; ?></div><?php if($image && $loop->odd): ?><div class="sf-editorial-media"><img src="<?php echo e($image); ?>" alt="" loading="lazy"></div><?php endif; ?></div></section>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\pages\show.blade.php ENDPATH**/ ?>