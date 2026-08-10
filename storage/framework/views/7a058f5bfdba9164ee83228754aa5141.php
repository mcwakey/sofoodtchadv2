<?php $__env->startSection('title', __('site.contact.title').' — '.__('site.brand.name')); ?>
<?php $__env->startSection('meta_description', __('site.contact.intro')); ?>

<?php $__env->startSection('content'); ?>
<section class="sf-section sf-section--md"><div class="sf-container sf-contact-intro"><nav class="sf-breadcrumb" aria-label="<?php echo e(__('site.nav.contact')); ?>"><a href="<?php echo e(route('home')); ?>"><?php echo e(__('site.nav.home')); ?></a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page"><?php echo e(__('site.nav.contact')); ?></span></nav><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('site.contact.eyebrow'),'title' => __('fidelity.contact.title'),'intro' => __('site.contact.intro'),'as' => 'h1','swoosh' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.contact.eyebrow')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.contact.title')),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.contact.intro')),'as' => 'h1','swoosh' => true]); ?>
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

<section class="sf-section sf-section--sm"><div class="sf-container sf-contact-layout">
    <div class="sf-form-surface"><div class="sf-stack sf-stack--lg"><div class="sf-stack sf-stack--sm"><h2><?php echo e(__('site.contact.form_title')); ?></h2><p class="sf-copy"><?php echo e(__('fidelity.contact.form_intro')); ?></p></div>
        <?php if($errors->any()): ?><div class="sf-alert sf-alert--error sf-form-errors" role="alert"><i data-lucide="circle-alert" class="sf-alert__icon"></i><div class="sf-alert__body"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div></div><?php endif; ?>
        <form method="post" action="<?php echo e(route('contact.submit')); ?>" class="sf-form-grid" x-data="submissionForm" @submit="submit">
            <?php echo csrf_field(); ?><input type="hidden" name="form_started_at" value="<?php echo e(form_started_token()); ?>"><div class="sf-honeypot" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
            <label class="sf-field"><span class="sf-field__label"><?php echo e(__('site.contact.name')); ?> <span class="sf-field__required">*</span></span><input class="sf-input" name="name" value="<?php echo e(old('name')); ?>" placeholder="<?php echo e(__('fidelity.contact.name_placeholder')); ?>" required maxlength="120" autocomplete="name"></label>
            <label class="sf-field"><span class="sf-field__label"><?php echo e(__('site.contact.email')); ?> <span class="sf-field__required">*</span></span><input class="sf-input" name="email" type="email" dir="ltr" value="<?php echo e(old('email', request('email'))); ?>" placeholder="vous@entreprise.td" required maxlength="190" autocomplete="email" inputmode="email"></label>
            <label class="sf-field"><span class="sf-field__label"><?php echo e(__('site.contact.phone')); ?></span><span class="sf-phone"><select class="sf-select sf-phone__code" aria-label="Indicatif pays"><option>TD +235</option></select><input class="sf-input" name="phone" type="tel" dir="ltr" value="<?php echo e(old('phone')); ?>" placeholder="66 00 00 00" maxlength="40" autocomplete="tel" inputmode="tel"></span></label>
            <label class="sf-field"><span class="sf-field__label"><?php echo e(__('fidelity.contact.company')); ?></span><input class="sf-input" name="company_name" value="<?php echo e(old('company_name')); ?>" placeholder="<?php echo e(__('fidelity.contact.company_placeholder')); ?>" maxlength="190" autocomplete="organization"></label>
            <label class="sf-field sf-field--wide"><span class="sf-field__label"><?php echo e(__('site.contact.subject')); ?> <span class="sf-field__required">*</span></span><select class="sf-select" name="subject" required><option value=""><?php echo e(__('fidelity.contact.subject_placeholder')); ?></option><?php $__currentLoopData = __('site.contact.subjects'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($label); ?>" <?php if(old('subject')===$label): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></label>
            <label class="sf-field sf-field--wide"><span class="sf-field__label"><?php echo e(__('site.contact.message')); ?> <span class="sf-field__required">*</span></span><textarea class="sf-textarea" name="message" rows="7" placeholder="<?php echo e(__('fidelity.contact.message_placeholder')); ?>" minlength="10" maxlength="5000" required><?php echo e(old('message')); ?></textarea></label>
            <label class="sf-choice sf-choice--checkbox sf-field--wide"><input type="checkbox" name="privacy_consent" value="1" required <?php if(old('privacy_consent')): echo 'checked'; endif; ?>><span class="sf-choice__box" aria-hidden="true"></span><span class="sf-choice__label"><?php echo e(__('fidelity.contact.privacy')); ?> <a href="<?php echo e(route('legal.privacy')); ?>"><?php echo e(__('fidelity.contact.privacy_link')); ?></a></span></label>
            <div class="sf-field--wide"><button class="sf-btn sf-btn--primary sf-btn--lg" type="submit" :class="{'sf-btn--loading': submitting}" :disabled="submitting"><span x-show="submitting" class="sf-submit-spinner"></span><span x-text="submitting ? <?php echo \Illuminate\Support\Js::from(__('site.contact.sending'))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(__('site.contact.send'))->toHtml() ?>"></span></button></div>
        </form>
    </div></div>
    <aside class="sf-contact-aside"><p class="sf-eyebrow"><?php echo e(__('site.contact.info')); ?></p><?php ($phone=setting('contact_phone','+235 66 29 32 20')); ?> <?php ($email=setting('contact_email','contact@sofoodtchad.td')); ?> <?php ($whatsapp=setting('contact_whatsapp','+235 66 29 32 20')); ?>
        <div class="sf-contact-methods"><div class="sf-contact-method"><span class="sf-contact-method__icon"><i data-lucide="map-pin"></i></span><span class="sf-contact-method__copy"><span class="sf-contact-method__label"><?php echo e(__('ui.address')); ?></span><strong class="sf-contact-method__value"><?php echo e(__('site.contact.address')); ?></strong></span></div><hr class="sf-divider"><a class="sf-contact-method" href="tel:<?php echo e(preg_replace('/\s+/', '', $phone)); ?>"><span class="sf-contact-method__icon"><i data-lucide="phone"></i></span><span class="sf-contact-method__copy"><span class="sf-contact-method__label"><?php echo e(__('site.contact.phone')); ?></span><strong class="sf-contact-method__value" dir="ltr"><?php echo e($phone); ?></strong></span></a><hr class="sf-divider"><a class="sf-contact-method" href="mailto:<?php echo e($email); ?>"><span class="sf-contact-method__icon"><i data-lucide="mail"></i></span><span class="sf-contact-method__copy"><span class="sf-contact-method__label"><?php echo e(__('site.contact.email')); ?></span><strong class="sf-contact-method__value" dir="ltr"><?php echo e($email); ?></strong></span></a><hr class="sf-divider"><a class="sf-contact-method" href="https://wa.me/<?php echo e(preg_replace('/\D+/', '', $whatsapp)); ?>" target="_blank" rel="noopener"><span class="sf-contact-method__icon"><i data-lucide="message-circle"></i></span><span class="sf-contact-method__copy"><span class="sf-contact-method__label">WhatsApp</span><strong class="sf-contact-method__value"><?php echo e(__('fidelity.contact.whatsapp')); ?></strong></span></a></div>
        <div class="sf-contact-map">
            <iframe class="sf-contact-map__frame" src="https://www.openstreetmap.org/export/embed.html?bbox=15.0157%2C12.0948%2C15.0957%2C12.1748&amp;layer=mapnik" title="<?php echo e(__('fidelity.contact.map_title')); ?>" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            <div class="sf-contact-map__caption"><span class="sf-contact-map__pin"><i data-lucide="map-pin"></i></span><span><strong><?php echo e(__('fidelity.contact.map_title')); ?></strong><small><?php echo e(__('fidelity.contact.map_text')); ?></small></span><a href="https://www.openstreetmap.org/#map=13/12.1348/15.0557" target="_blank" rel="noopener"><?php echo e(__('fidelity.contact.map_link')); ?> <i data-lucide="external-link"></i></a></div>
        </div>
    </aside>
</div></section>

<section class="sf-section sf-section--sm sf-section--tail"><div class="sf-container"><div class="sf-photo-cta"><img class="sf-photo-cta__media" src="<?php echo e(optimized_photo('hero-06.jpg', 1200)); ?>" alt="" loading="lazy"><div class="sf-photo-cta__scrim"></div><div class="sf-photo-cta__content"><div class="sf-stack sf-stack--sm"><p class="sf-eyebrow sf-eyebrow--inverse"><?php echo e(__('site.nav.partners')); ?></p><h2><?php echo e(__('fidelity.contact.partner_title')); ?></h2><p><?php echo e(__('fidelity.contact.partner_text')); ?></p></div><?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e(route('partners.become-distributor')).'','variant' => 'accent','size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('partners.become-distributor')).'','variant' => 'accent','size' => 'lg']); ?><?php echo e(__('site.common.become_distributor')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?></div></div></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views/contact/index.blade.php ENDPATH**/ ?>