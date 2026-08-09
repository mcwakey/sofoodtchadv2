<?php $__env->startSection('title', ($page ? resolve_locale($page->title) : __('site.footer.privacy')).' — '.__('site.brand.name')); ?>
<?php $__env->startSection('content'); ?>
<header class="sf-section sf-section--sm sf-section--soft"><div class="sf-container sf-contact-intro">
    <nav class="sf-breadcrumb" aria-label="<?php echo e(__('site.footer.privacy')); ?>"><a href="<?php echo e(route('home')); ?>"><?php echo e(__('site.nav.home')); ?></a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page"><?php echo e(__('site.footer.privacy')); ?></span></nav>
    <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('fidelity.legal.eyebrow'),'title' => $page ? resolve_locale($page->title) : __('site.footer.privacy'),'as' => 'h1','swoosh' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.legal.eyebrow')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page ? resolve_locale($page->title) : __('site.footer.privacy')),'as' => 'h1','swoosh' => true]); ?>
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
<section class="sf-section"><div class="sf-container sf-container--prose sf-richtext"><?php if($page): ?><?php echo safe_rich_text(resolve_locale($page->content)); ?><?php endif; ?></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views/legal/privacy-policy.blade.php ENDPATH**/ ?>