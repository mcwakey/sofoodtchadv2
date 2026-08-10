<?php $__env->startSection('title', ($page?->title ?: __('site.about.title')).' — '.__('site.brand.name')); ?>
<?php $__env->startSection('meta_description', $page?->meta_description ?: __('site.about.intro')); ?>

<?php $__env->startSection('content'); ?>
<section class="sf-photo-hero sf-on-inverse"><picture class="sf-photo-hero__media"><img src="<?php echo e(optimized_photo('settings-08.jpg', 1800)); ?>" alt="" width="1800" height="1000" fetchpriority="high"></picture><div class="sf-photo-hero__scrim"></div><div class="sf-container sf-photo-hero__content"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('site.about.eyebrow'),'title' => $page?->title ?: __('site.about.title'),'intro' => $page?->meta_description ?: __('site.about.intro'),'as' => 'h1','inverse' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.about.eyebrow')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->title ?: __('site.about.title')),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page?->meta_description ?: __('site.about.intro')),'as' => 'h1','inverse' => true]); ?>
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

<nav class="sf-anchor-nav" aria-label="<?php echo e(__('site.nav.about')); ?>" x-data="{ active: location.hash.replace('#', '') || 'qui-sommes-nous' }"><div class="sf-anchor-nav__inner"><a class="sf-anchor-nav__link" href="#qui-sommes-nous" @click="active='qui-sommes-nous'" :aria-current="active==='qui-sommes-nous' ? 'true' : null"><?php echo e(__('site.nav.who')); ?></a><a class="sf-anchor-nav__link" href="#savoir-faire" @click="active='savoir-faire'" :aria-current="active==='savoir-faire' ? 'true' : null"><?php echo e(__('site.nav.craft')); ?></a><a class="sf-anchor-nav__link" href="#processus" @click="active='processus'" :aria-current="active==='processus' ? 'true' : null"><?php echo e(__('site.nav.process')); ?></a><a class="sf-anchor-nav__link" href="#qualite" @click="active='qualite'" :aria-current="active==='qualite' ? 'true' : null"><?php echo e(__('site.nav.quality')); ?></a></div></nav>

<section id="qui-sommes-nous" class="sf-section sf-section--md sf-about-block"><div class="sf-container">
    <div class="sf-split"><div class="sf-stack"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('site.about.who_eyebrow'),'title' => __('site.about.who_title'),'swoosh' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.about.who_eyebrow')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.about.who_title')),'swoosh' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?><p class="sf-lead-copy"><?php echo e(__('fidelity.about.who_text')); ?></p><p class="sf-copy"><?php echo e(__('site.brand.tagline')); ?> <?php echo e(__('site.brand.description')); ?></p><div class="sf-cluster"><?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e(route('products.index')).'','icon' => ''.e(app()->getLocale()==='ar'?'arrow-left':'arrow-right').'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('products.index')).'','icon' => ''.e(app()->getLocale()==='ar'?'arrow-left':'arrow-right').'']); ?><?php echo e(__('site.nav.products')); ?> <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e(route('export.index')).'','variant' => 'outline']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('export.index')).'','variant' => 'outline']); ?><?php echo e(__('site.nav.export')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?></div></div><div class="sf-editorial-media"><img src="<?php echo e(optimized_photo('hero-06.jpg', 1200)); ?>" alt="" loading="lazy" width="1200" height="900"></div></div>
    <div class="sf-grid sf-about-stats"><?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article class="sf-card sf-stat-card"><span class="sf-stat__value"><?php echo e($value); ?></span><span class="sf-stat__label"><?php echo e(__('fidelity.about.stats')[$index]); ?></span></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
</div></section>

<section class="sf-section sf-section--md sf-section--soft"><div class="sf-container"><div class="sf-history">
    <div class="sf-history__heading"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('fidelity.about.history_eyebrow'),'title' => __('fidelity.about.history'),'intro' => __('fidelity.about.history_intro'),'swoosh' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.about.history_eyebrow')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.about.history')),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.about.history_intro')),'swoosh' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?></div>
    <div class="sf-history__layout">
        <figure class="sf-history__media"><img src="<?php echo e(optimized_photo('atelier-tri-1800.jpg', 1200)); ?>" alt="<?php echo e(__('fidelity.about.history_image_alt')); ?>" loading="lazy" width="1200" height="800"><figcaption><i data-lucide="map-pin"></i><?php echo e(__('fidelity.about.history_location')); ?></figcaption></figure>
        <div class="sf-history__story sf-stack">
            <h3><?php echo e(__('fidelity.about.history_title')); ?></h3>
            <?php ($historyContent = $history ? resolve_locale($history->content['text'] ?? $history->content['content'] ?? null) : null); ?>
            <?php if($historyContent): ?>
                <div class="sf-richtext"><?php echo safe_rich_text($historyContent); ?></div>
            <?php else: ?>
                <?php $__currentLoopData = __('fidelity.about.history_paragraphs'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <p><?php echo e($paragraph); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="sf-history__chapters"><?php $__currentLoopData = [['leaf', 0], ['cog', 1], ['trending-up', 2]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $index]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article class="sf-history-chapter"><span class="sf-history-chapter__icon"><i data-lucide="<?php echo e($icon); ?>"></i></span><span><small>0<?php echo e($loop->iteration); ?></small><h3><?php echo e(__('fidelity.about.history_chapters')[$index][0]); ?></h3><p><?php echo e(__('fidelity.about.history_chapters')[$index][1]); ?></p></span></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
</div></div></section>

<section id="savoir-faire" class="sf-section sf-section--md sf-about-block"><div class="sf-container sf-split"><div class="sf-editorial-media sf-editorial-media--regular"><img src="<?php echo e(optimized_photo('hero-12.jpg', 1200)); ?>" alt="" loading="lazy" width="1200" height="900"></div><div class="sf-stack sf-stack--lg"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('site.about.craft_eyebrow'),'title' => __('site.about.craft_title'),'intro' => __('fidelity.about.craft_text')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.about.craft_eyebrow')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.about.craft_title')),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.about.craft_text'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?><blockquote class="sf-quote"><p class="sf-quote__text"><?php echo e(__('fidelity.about.quote')); ?></p><footer class="sf-quote__author"><b>SoFood Tchad</b></footer></blockquote></div></div></section>

<?php if($processSteps->isNotEmpty()): ?><section id="processus" class="sf-section sf-section--md sf-section--soft sf-about-block"><div class="sf-container sf-stack sf-stack--lg"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('site.about.process_eyebrow'),'title' => __('fidelity.about.process_title')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.about.process_eyebrow')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.about.process_title'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?><?php if (isset($component)) { $__componentOriginalcc1a4b58872ee880f9504d5826111963 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcc1a4b58872ee880f9504d5826111963 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.process-timeline','data' => ['steps' => $processSteps,'orientation' => 'horizontal']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('process-timeline'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['steps' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($processSteps),'orientation' => 'horizontal']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcc1a4b58872ee880f9504d5826111963)): ?>
<?php $attributes = $__attributesOriginalcc1a4b58872ee880f9504d5826111963; ?>
<?php unset($__attributesOriginalcc1a4b58872ee880f9504d5826111963); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcc1a4b58872ee880f9504d5826111963)): ?>
<?php $component = $__componentOriginalcc1a4b58872ee880f9504d5826111963; ?>
<?php unset($__componentOriginalcc1a4b58872ee880f9504d5826111963); ?>
<?php endif; ?></div></section><?php endif; ?>

<section id="qualite" class="sf-section sf-section--md sf-about-block"><div class="sf-container sf-quality-section"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('site.about.quality_eyebrow'),'title' => __('fidelity.about.quality_title')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.about.quality_eyebrow')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.about.quality_title'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?><div class="sf-accordion"><?php $__currentLoopData = __('fidelity.about.faq'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$question,$answer]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="sf-accordion__item" x-data="{ open: <?php echo e($loop->first ? 'true' : 'false'); ?> }" :data-open="open.toString()"><button class="sf-accordion__trigger" type="button" @click="open=!open" :aria-expanded="open.toString()"><span><?php echo e($question); ?></span><i class="sf-accordion__icon" data-lucide="chevron-down"></i></button><div class="sf-accordion__panel" x-show="open"><div class="sf-accordion__panel-inner"><?php echo e($answer); ?></div></div></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div></section>

<section class="sf-section sf-section--sm sf-section--tail"><div class="sf-container"><div class="sf-inline-cta sf-on-inverse"><div class="sf-stack sf-stack--sm"><p class="sf-eyebrow sf-eyebrow--inverse"><?php echo e(__('site.about.eyebrow')); ?></p><h2><?php echo e(__('site.about.cta_title')); ?></h2><p><?php echo e(__('fidelity.about.cta_text')); ?></p></div><div class="sf-cluster"><?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e(route('products.index')).'','variant' => 'accent','size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('products.index')).'','variant' => 'accent','size' => 'lg']); ?><?php echo e(__('site.nav.products')); ?> <?php echo $__env->renderComponent(); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e(route('contact.index')).'','variant' => 'inverse','size' => 'lg']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('contact.index')).'','variant' => 'inverse','size' => 'lg']); ?><?php echo e(__('site.common.contact_us')); ?> <?php echo $__env->renderComponent(); ?>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views/pages/about.blade.php ENDPATH**/ ?>