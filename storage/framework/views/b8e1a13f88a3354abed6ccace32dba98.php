<?php $__env->startSection('title', $schema['label']); ?>
<?php $__env->startSection('page-title', $schema['label']); ?>

<?php $__env->startSection('page-header'); ?>
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[.18em] text-green-700">Website</p>
        <h1 class="mt-1 text-2xl font-bold text-gray-950"><?php echo e($schema['label']); ?></h1>
        <p class="mt-1 text-sm text-gray-500">Structured content in the same order as the public page. Presentation remains locked by the Design System.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <?php $__currentLoopData = config('control-room.locales'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('admin.website.preview', ['page' => $page, 'lang' => $locale])); ?>" target="_blank" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:border-green-600 hover:text-green-700">Preview <?php echo e(strtoupper($locale)); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<form method="POST" action="<?php echo e(route('admin.website.update', $page)); ?>" enctype="multipart/form-data" class="space-y-6" data-warn-unsaved>
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <?php $__currentLoopData = $schema['sections']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sectionKey => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php ($block = $blocks->get($sectionKey)); ?>
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" x-data="{ locale: 'fr' }">
            <header class="flex flex-col gap-4 border-b border-gray-200 bg-gray-50 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="font-semibold text-gray-950"><?php echo e($section['label']); ?></h2>
                    <p class="text-xs text-gray-500"><?php echo e($page); ?>.<?php echo e($sectionKey); ?></p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700"><input type="hidden" name="visible[<?php echo e($sectionKey); ?>]" value="0"><input type="checkbox" name="visible[<?php echo e($sectionKey); ?>]" value="1" <?php if(old("visible.{$sectionKey}", $block->is_visible)): echo 'checked'; endif; ?> class="rounded border-gray-300 text-green-700 focus:ring-green-600"> Visible</label>
                    <select name="status[<?php echo e($sectionKey); ?>]" class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                        <option value="draft" <?php if(old("status.{$sectionKey}", $block->status) === 'draft'): echo 'selected'; endif; ?>>Draft</option>
                        <?php if(auth()->user()->hasPermission('content.publish')): ?><option value="published" <?php if(old("status.{$sectionKey}", $block->status) === 'published'): echo 'selected'; endif; ?>>Published</option><?php endif; ?>
                    </select>
                    <div class="inline-flex rounded-lg bg-white p-1 ring-1 ring-gray-200">
                        <?php $__currentLoopData = config('control-room.locales'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" @click="locale='<?php echo e($locale); ?>'" :class="locale==='<?php echo e($locale); ?>' ? 'bg-green-700 text-white' : 'text-gray-600'" class="rounded-md px-3 py-1.5 text-xs font-bold"><?php echo e(strtoupper($locale)); ?></button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </header>
            <div class="space-y-5 p-5">
                <?php if(!empty($section['image'])): ?>
                    <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4">
                        <label class="block text-sm font-semibold text-gray-900">Supporting image</label>
                        <?php if(data_get($block->media, 'image')): ?><img src="<?php echo e(media_url(data_get($block->media, 'image'))); ?>" alt="" class="mt-3 h-36 w-56 rounded-lg object-cover"><?php endif; ?>
                        <input type="file" name="images[<?php echo e($sectionKey); ?>]" accept="image/jpeg,image/png,image/webp" class="mt-3 block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-green-50 file:px-4 file:py-2 file:font-semibold file:text-green-700">
                    </div>
                <?php endif; ?>
                <?php $__currentLoopData = config('control-room.locales'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale => $localeLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div x-show="locale==='<?php echo e($locale); ?>'" <?php if($locale !== 'fr'): ?> x-cloak <?php endif; ?> dir="<?php echo e($locale === 'ar' ? 'rtl' : 'ltr'); ?>" class="grid gap-5 md:grid-cols-2">
                        <?php $__currentLoopData = $section['fields']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fieldKey => $field): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="block <?php echo e($field['type'] === 'textarea' ? 'md:col-span-2' : ''); ?>">
                                <span class="mb-1.5 flex items-center justify-between text-sm font-semibold text-gray-800"><span><?php echo e($field['label']); ?></span><span class="text-xs font-normal text-gray-400"><?php echo e(strtoupper($locale)); ?> · max <?php echo e($field['max'] ?? 2000); ?></span></span>
                                <?php if($field['type'] === 'textarea'): ?>
                                    <textarea name="content[<?php echo e($sectionKey); ?>][<?php echo e($fieldKey); ?>][<?php echo e($locale); ?>]" rows="4" maxlength="<?php echo e($field['max'] ?? 2000); ?>" class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-green-600 focus:ring-green-600 <?php echo e($locale === 'ar' ? 'font-arabic text-right' : ''); ?>"><?php echo e(old("content.{$sectionKey}.{$fieldKey}.{$locale}", data_get($block->content, "{$fieldKey}.{$locale}"))); ?></textarea>
                                <?php else: ?>
                                    <input name="content[<?php echo e($sectionKey); ?>][<?php echo e($fieldKey); ?>][<?php echo e($locale); ?>]" value="<?php echo e(old("content.{$sectionKey}.{$fieldKey}.{$locale}", data_get($block->content, "{$fieldKey}.{$locale}"))); ?>" maxlength="<?php echo e($field['max'] ?? 255); ?>" class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-green-600 focus:ring-green-600 <?php echo e($locale === 'ar' ? 'font-arabic text-right' : ''); ?>">
                                <?php endif; ?>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="sticky bottom-4 z-20 flex items-center justify-between rounded-2xl border border-gray-200 bg-white/95 px-5 py-4 shadow-xl backdrop-blur">
        <p class="text-sm text-gray-500">Changes are revisioned and become public only when published.</p>
        <button class="rounded-xl bg-green-700 px-6 py-3 text-sm font-bold text-white hover:bg-green-800">Save page content</button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\projects\web\sofoodv2\sofoodtchadv2\resources\views/admin/website/edit.blade.php ENDPATH**/ ?>