<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('page-header'); ?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"><div><p class="text-xs font-bold uppercase tracking-[.18em] text-green-700">SoFood Control Room</p><h1 class="mt-1 text-2xl font-bold text-gray-950">Good <?php echo e(now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening')); ?>, <?php echo e($user->name); ?></h1><p class="mt-1 text-sm text-gray-500">Website status, publishing and enquiries in one place.</p></div><a href="<?php echo e(route('home')); ?>" target="_blank" class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-bold text-gray-700 hover:border-green-700 hover:text-green-700">View public website ↗</a></div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="space-y-8">
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <?php $__currentLoopData = [
            ['Website', app()->environment('production') ? 'Production' : ucfirst(app()->environment()), app()->environment('production') ? 'bg-green-50 text-green-800' : 'bg-amber-50 text-amber-800'],
            ['Latest content', $latestContentAt ? \Carbon\Carbon::parse($latestContentAt)->diffForHumans() : 'No content yet', 'bg-blue-50 text-blue-800'],
            ['Languages', 'FR · EN · AR / RTL', 'bg-violet-50 text-violet-800'],
            ['Sitemap', 'Live and dynamic', 'bg-emerald-50 text-emerald-800'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label,$value,$tone]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-wider text-gray-400"><?php echo e($label); ?></p><p class="mt-3 inline-flex rounded-lg px-3 py-2 text-sm font-bold <?php echo e($tone); ?>"><?php echo e($value); ?></p></article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between"><div><h2 class="text-lg font-bold text-gray-950">Quick actions</h2><p class="text-sm text-gray-500">Go straight to the content you want to change.</p></div></div>
        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <?php $__currentLoopData = [
                ['Edit homepage','admin.website.edit',['page'=>'homepage'],'homepage.manage'], ['Add product','admin.products.create',[],'products.manage'], ['Add article','admin.posts.create',[],'articles.manage'], ['Edit partners','admin.partners.index',[],'partners.manage'],
                ['Update contact','admin.settings.index',['group'=>'contact'],'settings.manage'], ['Update location','admin.location.edit',[],'settings.manage'], ['Review enquiries','admin.messages.index',[],'enquiries.manage'], ['Translation status','admin.translations.index',[],'translations.manage'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label,$route,$parameters,$permission]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($user->hasPermission($permission) && Route::has($route)): ?><a href="<?php echo e(route($route, $parameters)); ?>" class="rounded-xl border border-gray-200 px-4 py-3 text-sm font-bold text-gray-700 hover:border-green-600 hover:bg-green-50 hover:text-green-800"><?php echo e($label); ?> <span class="float-right">→</span></a><?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php $__currentLoopData = [
            ['Published products',$stats['products_published'],'admin.products.index','products.manage'], ['Draft products',$stats['products_draft'],'admin.products.index','products.manage'],
            ['Published articles',$stats['articles_published'],'admin.posts.index','articles.manage'], ['Draft articles',$stats['articles_draft'],'admin.posts.index','articles.manage'],
            ['Active partners',$stats['partners_active'],'admin.partners.index','partners.manage'], ['New contacts',$stats['contact_new'],'admin.messages.index','enquiries.manage'],
            ['New B2B enquiries',$stats['distributor_new'],'admin.distributor-requests.index','enquiries.manage'], ['Pending translations','See report','admin.translations.index','translations.manage'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label,$value,$route,$permission]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($user->hasPermission($permission)): ?><a href="<?php echo e(route($route)); ?>" class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-green-500"><p class="text-sm text-gray-500"><?php echo e($label); ?></p><p class="mt-2 text-3xl font-bold text-gray-950"><?php echo e($value); ?></p></a><?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        <?php if($user->hasPermission('activity.view')): ?><div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"><div class="border-b border-gray-200 px-5 py-4"><h2 class="font-bold text-gray-950">Recent activity</h2></div><div class="divide-y divide-gray-100"><?php $__empty_1 = true; $__currentLoopData = $recentActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="px-5 py-4"><div class="flex items-start justify-between gap-4"><div><p class="text-sm font-semibold text-gray-800"><?php echo e($activity->description); ?></p><p class="mt-1 text-xs text-gray-500"><?php echo e($activity->actor?->name ?? 'System'); ?> · <?php echo e($activity->created_at->diffForHumans()); ?></p></div><span class="rounded-full bg-gray-100 px-2 py-1 text-[11px] font-bold uppercase text-gray-500"><?php echo e($activity->action); ?></span></div></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="p-8 text-center text-sm text-gray-500">Activity will appear as editors make changes.</div><?php endif; ?></div></div><?php endif; ?>
        <?php if($user->hasPermission('enquiries.manage')): ?><div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"><div class="flex items-center justify-between border-b border-gray-200 px-5 py-4"><h2 class="font-bold text-gray-950">Recent enquiries</h2><a href="<?php echo e(route('admin.messages.index')); ?>" class="text-sm font-bold text-green-700">Open inbox</a></div><div class="divide-y divide-gray-100"><?php $__empty_1 = true; $__currentLoopData = $recentEnquiries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><a href="<?php echo e(route('admin.messages.show',$message)); ?>" class="block px-5 py-4 hover:bg-gray-50"><div class="flex justify-between gap-4"><div><p class="text-sm font-semibold text-gray-900"><?php echo e($message->name); ?></p><p class="mt-1 line-clamp-1 text-xs text-gray-500"><?php echo e($message->subject); ?> — <?php echo e($message->message); ?></p></div><time class="shrink-0 text-xs text-gray-400"><?php echo e($message->created_at->diffForHumans()); ?></time></div></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="p-8 text-center text-sm text-gray-500">No enquiries yet.</div><?php endif; ?></div></div><?php endif; ?>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofoodtchadv2\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>