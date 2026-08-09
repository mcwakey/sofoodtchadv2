<?php $__env->startSection('title', __('site.distributor.title').' — '.__('site.brand.name')); ?>
<?php $__env->startSection('meta_description', __('site.distributor.intro')); ?>

<?php $__env->startSection('content'); ?>
<section class="sf-section sf-section--sm sf-section--soft"><div class="sf-container sf-contact-intro"><nav class="sf-breadcrumb" aria-label="<?php echo e(__('site.distributor.title')); ?>"><a href="<?php echo e(route('home')); ?>"><?php echo e(__('site.nav.home')); ?></a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><a href="<?php echo e(route('partners.index')); ?>"><?php echo e(__('site.nav.partners')); ?></a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page"><?php echo e(__('site.distributor.title')); ?></span></nav><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('site.distributor.eyebrow'),'title' => __('site.distributor.title'),'intro' => __('site.distributor.intro'),'as' => 'h1','swoosh' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.distributor.eyebrow')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.distributor.title')),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.distributor.intro')),'as' => 'h1','swoosh' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?></div></section>
<section class="sf-section"><div class="sf-container sf-contact-layout">
    <div class="sf-form-surface sf-stack sf-stack--lg">
        <?php if($errors->any()): ?><div class="sf-alert sf-alert--error sf-form-errors" role="alert"><i data-lucide="circle-alert" class="sf-alert__icon"></i><div class="sf-alert__body"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div></div><?php endif; ?>
        <form method="post" action="<?php echo e(route('partners.distributor-request')); ?>" class="sf-form-grid" x-data="submissionForm" @submit="submit">
            <?php echo csrf_field(); ?><input type="hidden" name="form_started_at" value="<?php echo e(form_started_token()); ?>"><div class="sf-honeypot" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
            <?php $__currentLoopData = [['company_name','company','organization'],['contact_name','contact','name'],['email','email','email'],['phone','phone','tel'],['city','city','address-level2'],['country','country','country-name']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$name,$label,$autocomplete]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="sf-field"><span class="sf-field__label"><?php echo e(__('site.distributor.'.$label)); ?> <span class="sf-field__required">*</span></span><input class="sf-input" name="<?php echo e($name); ?>" type="<?php echo e($name==='email'?'email':($name==='phone'?'tel':'text')); ?>" value="<?php echo e(old($name)); ?>" required maxlength="190" autocomplete="<?php echo e($autocomplete); ?>"></label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <label class="sf-field sf-field--wide"><span class="sf-field__label"><?php echo e(__('site.distributor.message')); ?> <span class="sf-field__required">*</span></span><textarea class="sf-textarea" name="message" rows="8" minlength="10" maxlength="3000" required><?php echo e(old('message')); ?></textarea></label>
            <div class="sf-field--wide"><button class="sf-btn sf-btn--primary sf-btn--lg" type="submit" :class="{'sf-btn--loading': submitting}" :disabled="submitting"><span x-show="submitting" class="sf-submit-spinner"></span><span x-text="submitting ? <?php echo \Illuminate\Support\Js::from(__('site.contact.sending'))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(__('site.distributor.send'))->toHtml() ?>"></span></button></div>
        </form>
    </div>
    <aside class="sf-stack"><div class="sf-editorial-media"><img src="<?php echo e(optimized_photo('hero-12.jpg', 768)); ?>" alt="Produits SoFood Tchad" loading="lazy"></div><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['title' => __('site.partners.why'),'intro' => __('site.partners.why_text')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.partners.why')),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.partners.why_text'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?><a class="sf-btn sf-btn--link" href="<?php echo e(route('partners.index')); ?>"><i data-lucide="<?php echo e(app()->getLocale()==='ar'?'arrow-right':'arrow-left'); ?>"></i><?php echo e(__('site.common.back')); ?></a></aside>
</div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\partners\become-distributor.blade.php ENDPATH**/ ?>