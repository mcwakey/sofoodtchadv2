<?php ($aboutActive = request()->routeIs('about', 'process.*')); ?>
<div class="sf-announce"><div class="sf-announce__inner"><span><?php echo e(__('fidelity.announcement.text')); ?></span><a href="<?php echo e(route('partners.index')); ?>"><?php echo e(__('site.common.learn_more')); ?></a></div></div>
<header class="sf-header" x-data="siteHeader" @keydown.escape.window="closeAbout(); if(drawerOpen) closeDrawer()">
    <div class="sf-header__inner">
        <span class="sf-header__logo"><a href="<?php echo e(route('home')); ?>" aria-label="<?php echo e(__('site.brand.name')); ?>"><img src="<?php echo e(asset('assets/brand/sofood-logo.png')); ?>" alt="SoFood Tchad" width="174" height="40"></a></span>
        <nav class="sf-header__nav" aria-label="<?php echo e(__('site.nav.menu')); ?>">
            <a class="sf-header__link" href="<?php echo e(route('home')); ?>" <?php if(request()->routeIs('home')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('site.nav.home')); ?></a>
            <a class="sf-header__link" href="<?php echo e(route('products.index')); ?>" <?php if(request()->routeIs('products.*')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('site.nav.products')); ?></a>
            <span class="sf-nav-group" @mouseenter="aboutOpen = true" @mouseleave="aboutOpen = false" @click.outside="closeAbout">
                <a class="sf-header__link sf-header__link--group" href="<?php echo e(route('about')); ?>" @focus="aboutOpen = true" :aria-expanded="aboutOpen.toString()" aria-haspopup="true" <?php if($aboutActive): ?> aria-current="page" <?php endif; ?>><?php echo e(__('site.nav.about')); ?> <i class="sf-header__caret" data-lucide="chevron-down"></i></a>
                <span class="sf-nav-menu" :data-open="aboutOpen.toString()" role="menu" aria-label="<?php echo e(__('site.nav.about')); ?>">
                    <a class="sf-nav-menu__link" href="<?php echo e(route('about')); ?>#qui-sommes-nous" role="menuitem"><span class="sf-nav-menu__label"><?php echo e(__('site.nav.who')); ?></span></a>
                    <a class="sf-nav-menu__link" href="<?php echo e(route('about')); ?>#savoir-faire" role="menuitem"><span class="sf-nav-menu__label"><?php echo e(__('site.nav.craft')); ?></span></a>
                    <a class="sf-nav-menu__link" href="<?php echo e(route('about')); ?>#processus" role="menuitem"><span class="sf-nav-menu__label"><?php echo e(__('site.nav.process')); ?></span></a>
                    <a class="sf-nav-menu__link" href="<?php echo e(route('about')); ?>#qualite" role="menuitem"><span class="sf-nav-menu__label"><?php echo e(__('site.nav.quality')); ?></span></a>
                </span>
            </span>
            <a class="sf-header__link" href="<?php echo e(route('partners.index')); ?>" <?php if(request()->routeIs('partners.*')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('site.nav.partners')); ?></a>
            <a class="sf-header__link" href="<?php echo e(route('blog.index')); ?>" <?php if(request()->routeIs('blog.*')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('site.nav.blog')); ?></a>
            <a class="sf-header__link" href="<?php echo e(route('contact.index')); ?>" <?php if(request()->routeIs('contact.*')): ?> aria-current="page" <?php endif; ?>><?php echo e(__('site.nav.contact')); ?></a>
        </nav>
        <div class="sf-header__actions">
            <div class="sf-langswitch" aria-label="<?php echo e(__('site.nav.language')); ?>">
                <?php $__currentLoopData = ['fr' => 'FR', 'en' => 'EN', 'ar' => 'العربية']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a class="sf-langswitch__btn sf-language-link" href="<?php echo e(localized_url($locale)); ?>" lang="<?php echo e($locale); ?>" <?php if(app()->getLocale() === $locale): ?> aria-current="true" <?php endif; ?>><?php echo e($label); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e(route('partners.become-distributor')).'','size' => 'sm']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('partners.become-distributor')).'','size' => 'sm']); ?><?php echo e(__('site.common.become_distributor')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
            <button x-ref="menuButton" class="sf-iconbtn sf-iconbtn--md sf-header__burger" type="button" @click="openDrawer" aria-label="<?php echo e(__('site.nav.menu')); ?>" :aria-expanded="drawerOpen.toString()"><i data-lucide="menu"></i></button>
        </div>
    </div>

    <div class="sf-drawer-backdrop" x-show="drawerOpen" x-transition.opacity x-cloak @click="closeDrawer"></div>
    <aside class="sf-drawer" x-show="drawerOpen" x-transition x-trap.noscroll="drawerOpen" x-cloak role="dialog" aria-modal="true" aria-label="<?php echo e(__('site.nav.menu')); ?>">
        <div class="sf-drawer__head"><img src="<?php echo e(asset('assets/brand/sofood-logo.png')); ?>" alt="SoFood Tchad" width="150" height="32"><button class="sf-iconbtn sf-iconbtn--md" type="button" @click="closeDrawer" aria-label="<?php echo e(__('site.nav.close')); ?>"><i data-lucide="x"></i></button></div>
        <nav class="sf-drawer__body">
            <a class="sf-drawer__link" href="<?php echo e(route('home')); ?>"><?php echo e(__('site.nav.home')); ?> <i data-lucide="chevron-right" class="sf-icon-directional"></i></a>
            <a class="sf-drawer__link" href="<?php echo e(route('products.index')); ?>"><?php echo e(__('site.nav.products')); ?> <i data-lucide="chevron-right" class="sf-icon-directional"></i></a>
            <a class="sf-drawer__link" href="<?php echo e(route('about')); ?>"><?php echo e(__('site.nav.about')); ?> <i data-lucide="chevron-right" class="sf-icon-directional"></i></a>
            <a class="sf-drawer__sublink" href="<?php echo e(route('about')); ?>#qui-sommes-nous"><?php echo e(__('site.nav.who')); ?></a>
            <a class="sf-drawer__sublink" href="<?php echo e(route('about')); ?>#savoir-faire"><?php echo e(__('site.nav.craft')); ?></a>
            <a class="sf-drawer__sublink" href="<?php echo e(route('about')); ?>#processus"><?php echo e(__('site.nav.process')); ?></a>
            <a class="sf-drawer__sublink" href="<?php echo e(route('about')); ?>#qualite"><?php echo e(__('site.nav.quality')); ?></a>
            <a class="sf-drawer__link" href="<?php echo e(route('partners.index')); ?>"><?php echo e(__('site.nav.partners')); ?> <i data-lucide="chevron-right" class="sf-icon-directional"></i></a>
            <a class="sf-drawer__link" href="<?php echo e(route('blog.index')); ?>"><?php echo e(__('site.nav.blog')); ?> <i data-lucide="chevron-right" class="sf-icon-directional"></i></a>
            <a class="sf-drawer__link" href="<?php echo e(route('contact.index')); ?>"><?php echo e(__('site.nav.contact')); ?> <i data-lucide="chevron-right" class="sf-icon-directional"></i></a>
        </nav>
        <div class="sf-drawer__foot"><div class="sf-langswitch"><?php $__currentLoopData = ['fr' => 'FR', 'en' => 'EN', 'ar' => 'العربية']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a class="sf-langswitch__btn sf-language-link" href="<?php echo e(localized_url($locale)); ?>" lang="<?php echo e($locale); ?>" <?php if(app()->getLocale() === $locale): ?> aria-current="true" <?php endif; ?>><?php echo e($label); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button','data' => ['href' => ''.e(route('partners.become-distributor')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => ''.e(route('partners.become-distributor')).'']); ?><?php echo e(__('site.common.become_distributor')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?></div>
    </aside>
</header>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\components\header.blade.php ENDPATH**/ ?>