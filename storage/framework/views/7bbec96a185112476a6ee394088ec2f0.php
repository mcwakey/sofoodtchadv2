<?php $__env->startSection('title', __('site.blog.title').' — '.__('site.brand.name')); ?>
<?php $__env->startSection('meta_description', __('site.blog.intro')); ?>

<?php $__env->startSection('content'); ?>
<section class="sf-section sf-section--sm"><div class="sf-container sf-stack">
    <nav class="sf-breadcrumb" aria-label="<?php echo e(__('site.nav.blog')); ?>"><a href="<?php echo e(route('home')); ?>"><?php echo e(__('site.nav.home')); ?></a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page"><?php echo e(__('site.nav.blog')); ?></span></nav>
    <div class="sf-blog-heading"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('site.blog.eyebrow'),'title' => __('fidelity.blog.title'),'intro' => __('fidelity.blog.intro'),'as' => 'h1','swoosh' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.blog.eyebrow')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.blog.title')),'intro' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.blog.intro')),'as' => 'h1','swoosh' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?><form class="sf-blog-search" method="get" action="<?php echo e(route('blog.index')); ?>"><label class="sf-field"><span class="sf-visually-hidden"><?php echo e(__('site.common.search')); ?></span><span class="sf-inputgroup"><i class="sf-inputgroup__icon" data-lucide="search"></i><input class="sf-input" type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('fidelity.blog.search')); ?>"><?php if(request('type')): ?><input type="hidden" name="type" value="<?php echo e(request('type')); ?>"><?php endif; ?></span></label></form></div>
    <nav class="sf-blog-filters" aria-label="<?php echo e(__('site.products.type')); ?>"><a class="sf-filter-pill" href="<?php echo e(route('blog.index', array_filter(['q'=>request('q')]))); ?>" <?php if(!request('type')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('fidelity.blog.all')); ?></a><a class="sf-filter-pill" href="<?php echo e(route('blog.index', array_filter(['type'=>'blog','q'=>request('q')]))); ?>" <?php if(request('type')==='blog'): ?> aria-current="page" <?php endif; ?>><?php echo e(__('site.blog.blog')); ?></a><a class="sf-filter-pill" href="<?php echo e(route('blog.index', array_filter(['type'=>'news','q'=>request('q')]))); ?>" <?php if(request('type')==='news'): ?> aria-current="page" <?php endif; ?>><?php echo e(__('site.blog.news')); ?></a></nav>
</div></section>

<?php ($featured = $posts->first()); ?>
<?php if($featured && !request()->filled('q') && !request()->filled('type')): ?><section class="sf-section sf-section--sm"><div class="sf-container"><article class="sf-card sf-card--horizontal sf-featured-article"><a class="sf-card__media sf-featured-article__media" href="<?php echo e(route('blog.show', $featured->slug)); ?>"><?php if($featured->image_url): ?><img src="<?php echo e($featured->image_url); ?>" alt="" width="900" height="620"><?php else: ?><span class="sf-card__empty-media"><i data-lucide="newspaper"></i></span><?php endif; ?></a><div class="sf-card__body sf-featured-article__body"><div class="sf-cluster"><span class="sf-badge sf-badge--gold"><?php echo e(__('site.blog.featured')); ?></span><span class="sf-badge sf-badge--brand"><?php echo e(__('site.blog.'.$featured->type)); ?></span></div><h2 class="sf-featured-article__title"><a href="<?php echo e(route('blog.show', $featured->slug)); ?>"><?php echo e(clean_public_title($featured->title)); ?></a></h2><?php if($featured->excerpt): ?><p class="sf-featured-article__excerpt"><?php echo e($featured->excerpt); ?></p><?php endif; ?><time class="sf-article-card__date" datetime="<?php echo e($featured->published_at?->toDateString()); ?>"><?php echo e(__('site.common.published_on', ['date' => $featured->published_at?->locale(app()->getLocale())->translatedFormat('j F Y')])); ?></time><span><?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e(route('blog.show', $featured->slug)).'','variant' => 'outline','icon' => ''.e(app()->getLocale()==='ar'?'arrow-left':'arrow-right').'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('blog.show', $featured->slug)).'','variant' => 'outline','icon' => ''.e(app()->getLocale()==='ar'?'arrow-left':'arrow-right').'']); ?><?php echo e(__('site.common.read_more')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?></span></div></article></div></section><?php endif; ?>

<section class="sf-section sf-section--sm"><div class="sf-container sf-stack sf-stack--lg">
    <?php if($posts->isEmpty()): ?><div class="sf-empty"><div class="sf-empty__icon"><i data-lucide="newspaper"></i></div><h2 class="sf-empty__title"><?php echo e(__('site.blog.none')); ?></h2></div><?php else: ?><div class="sf-grid sf-grid--2 sf-blog-grid"><?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(!$featured || request()->filled('q') || request()->filled('type') || $post->id !== $featured->id): ?><?php if (isset($component)) { $__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.article-card','data' => ['post' => $post]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('article-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['post' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15)): ?>
<?php $attributes = $__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15; ?>
<?php unset($__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15)): ?>
<?php $component = $__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15; ?>
<?php unset($__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15); ?>
<?php endif; ?><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
    <?php if($posts->hasPages()): ?><div class="sf-pagination-wrap"><?php echo e($posts->withQueryString()->links()); ?></div><?php endif; ?>
</div></section>

<section class="sf-section sf-section--sm sf-section--tail"><div class="sf-container"><?php if (isset($component)) { $__componentOriginalcaccc7c159de004e0967afab0e08461c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcaccc7c159de004e0967afab0e08461c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.newsletter','data' => ['title' => __('fidelity.newsletter.title'),'description' => __('fidelity.newsletter.blog_description')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('newsletter'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.newsletter.title')),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('fidelity.newsletter.blog_description'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcaccc7c159de004e0967afab0e08461c)): ?>
<?php $attributes = $__attributesOriginalcaccc7c159de004e0967afab0e08461c; ?>
<?php unset($__attributesOriginalcaccc7c159de004e0967afab0e08461c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcaccc7c159de004e0967afab0e08461c)): ?>
<?php $component = $__componentOriginalcaccc7c159de004e0967afab0e08461c; ?>
<?php unset($__componentOriginalcaccc7c159de004e0967afab0e08461c); ?>
<?php endif; ?></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\blog\index.blade.php ENDPATH**/ ?>