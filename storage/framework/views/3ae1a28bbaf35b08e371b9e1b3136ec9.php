<?php $__env->startSection('title', clean_public_title($post->meta_title ?: $post->title).' — '.__('site.brand.name')); ?>
<?php $__env->startSection('meta_description', $post->meta_description ?: ($post->excerpt ?: Str::limit(strip_tags($post->content), 155))); ?>
<?php $__env->startSection('og_type', 'article'); ?>
<?php $__env->startSection('og_image', $post->image_url ?: asset('assets/photography/hero-08.jpg')); ?>

<?php $__env->startSection('content'); ?>
<article>
    <header class="sf-section sf-section--sm"><div class="sf-container"><nav class="sf-breadcrumb" aria-label="<?php echo e(__('site.nav.blog')); ?>"><a href="<?php echo e(route('home')); ?>"><?php echo e(__('site.nav.home')); ?></a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><a href="<?php echo e(route('blog.index')); ?>"><?php echo e(__('site.nav.blog')); ?></a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page"><?php echo e(clean_public_title($post->title)); ?></span></nav><div class="sf-article-header sf-stack"><div class="sf-article-meta"><span class="sf-badge sf-badge--brand"><?php echo e(__('site.blog.'.$post->type)); ?></span><time datetime="<?php echo e($post->published_at?->toDateString()); ?>"><?php echo e(__('site.common.published_on', ['date' => $post->published_at?->locale(app()->getLocale())->translatedFormat('j F Y')])); ?></time></div><h1 class="sf-article-title"><?php echo e(clean_public_title($post->title)); ?></h1><?php if($post->excerpt): ?><p class="sf-article-deck"><?php echo e($post->excerpt); ?></p><?php endif; ?></div></div></header>
    <?php if($post->image_url): ?><div class="sf-container sf-article-cover-wrap"><div class="sf-article-cover"><img src="<?php echo e($post->image_url); ?>" alt="" width="1400" height="680" fetchpriority="high"></div></div><?php endif; ?>
    <div class="sf-section sf-section--md"><div class="sf-container sf-container--prose"><div class="sf-richtext"><?php echo safe_rich_text($post->content); ?></div><footer class="sf-article-footer"><?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e(route('blog.index')).'','variant' => 'ghost','iconStart' => ''.e(app()->getLocale()==='ar'?'arrow-right':'arrow-left').'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('blog.index')).'','variant' => 'ghost','icon-start' => ''.e(app()->getLocale()==='ar'?'arrow-right':'arrow-left').'']); ?><?php echo e(__('site.blog.back')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?><div class="sf-share"><span><?php echo e(__('site.common.share')); ?></span><a class="sf-iconbtn sf-iconbtn--md sf-iconbtn--bordered" href="https://wa.me/?text=<?php echo e(urlencode(canonical_url())); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i data-lucide="message-circle"></i></a><button class="sf-iconbtn sf-iconbtn--md sf-iconbtn--bordered" data-copy-url="<?php echo e(canonical_url()); ?>" type="button" aria-label="<?php echo e(__('site.common.copy_link')); ?>"><i data-lucide="link"></i></button></div></footer></div></div>
</article>
<?php if($relatedPosts->isNotEmpty()): ?><section class="sf-section sf-section--md sf-section--soft"><div class="sf-container sf-stack sf-stack--lg"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => __('site.blog.eyebrow'),'title' => __('site.blog.related')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.blog.eyebrow')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.blog.related'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?><div class="sf-grid sf-grid--3"><?php $__currentLoopData = $relatedPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.article-card','data' => ['post' => $related]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('article-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['post' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($related)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15)): ?>
<?php $attributes = $__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15; ?>
<?php unset($__attributesOriginal2ef36d4355cd7834c6b42ce99ba2ff15); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15)): ?>
<?php $component = $__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15; ?>
<?php unset($__componentOriginal2ef36d4355cd7834c6b42ce99ba2ff15); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div></section><?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('head'); ?><meta property="article:published_time" content="<?php echo e($post->published_at?->toAtomString()); ?>"><?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views/blog/show.blade.php ENDPATH**/ ?>