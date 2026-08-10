<?php
    $groups = [
        'Website' => [
            ['Homepage', 'admin.website.edit', ['page' => 'homepage'], 'homepage.manage', 'admin.website*'],
            ['Hero slideshow', 'admin.hero.index', [], 'homepage.manage', 'admin.hero*'],
            ['À propos', 'admin.website.edit', ['page' => 'about'], 'about.manage', 'admin.website*'],
            ['Production process', 'admin.process-steps.index', [], 'process.manage', 'admin.process-steps*'],
            ['Export & Distribution', 'admin.website.edit', ['page' => 'export'], 'export.manage', 'admin.website*'],
            ['Contact & Location', 'admin.location.edit', [], 'settings.manage', 'admin.location*'],
        ],
        'Catalogue' => [
            ['Products', 'admin.products.index', [], 'products.manage', 'admin.products*'],
            ['Categories', 'admin.categories.index', [], 'products.manage', 'admin.categories*'],
        ],
        'Content' => [
            ['Actualités', 'admin.posts.index', [], 'articles.manage', 'admin.posts*'],
            ['Partners', 'admin.partners.index', [], 'partners.manage', 'admin.partners*'],
            ['Media library', 'admin.media.index', [], 'media.manage', 'admin.media*'],
        ],
        'Enquiries' => [
            ['Contact', 'admin.messages.index', [], 'enquiries.manage', 'admin.messages*'],
            ['Distribution / B2B', 'admin.distributor-requests.index', [], 'enquiries.manage', 'admin.distributor-requests*'],
        ],
        'Localization' => [
            ['Translations', 'admin.translations.index', [], 'translations.manage', 'admin.translations*'],
        ],
        'Growth / SEO' => [
            ['SEO defaults', 'admin.seo.edit', [], 'seo.manage', 'admin.seo*'],
            ['Redirects', 'admin.redirects.index', [], 'seo.manage', 'admin.redirects*'],
        ],
        'System' => [
            ['Site settings', 'admin.settings.index', [], 'settings.manage', 'admin.settings*'],
            ['Users', 'admin.users.index', [], 'users.manage', 'admin.users*'],
            ['Roles', 'admin.roles.index', [], 'users.manage', 'admin.roles*'],
            ['Activity & revisions', 'admin.activity.index', [], 'activity.view', 'admin.activity*'],
        ],
    ];
    $user = auth()->user();
?>

<a href="<?php echo e(route('admin.dashboard')); ?>" class="mb-4 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold <?php echo e(request()->routeIs('admin.dashboard*') ? 'bg-emerald-700 text-white' : 'text-gray-200 hover:bg-gray-800'); ?>">
    <span class="grid h-7 w-7 place-items-center rounded-md bg-emerald-600 text-xs">SF</span> Dashboard
</a>

<?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php $visibleItems = collect($items)->filter(fn ($item) => $user?->hasPermission($item[3])); ?>
    <?php if($visibleItems->isNotEmpty()): ?>
        <section class="mb-5">
            <h2 class="mb-1 px-3 text-[11px] font-bold uppercase tracking-[0.16em] text-gray-500"><?php echo e($group); ?></h2>
            <ul class="space-y-1">
                <?php $__currentLoopData = $visibleItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $routeName, $parameters, $permission, $pattern]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $active = request()->routeIs($pattern);
                        if ($routeName === 'admin.website.edit') {
                            $active = $active && request()->route('page') === $parameters['page'];
                        }
                    ?>
                    <li><a href="<?php echo e(route($routeName, $parameters)); ?>" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm <?php echo e($active ? 'bg-emerald-700 font-semibold text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white'); ?>"><span class="h-1.5 w-1.5 rounded-full <?php echo e($active ? 'bg-amber-300' : 'bg-gray-600'); ?>"></span><?php echo e($label); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </section>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofoodtchadv2\resources\views/admin/partials/_sidebar-nav.blade.php ENDPATH**/ ?>