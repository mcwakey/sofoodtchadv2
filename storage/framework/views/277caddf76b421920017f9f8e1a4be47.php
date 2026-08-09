<?php echo '<'.'?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php $__currentLoopData = $urls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <url>
        <loc><?php echo e($entry['loc']); ?></loc>
        <?php $__currentLoopData = ['fr', 'en', 'ar']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <xhtml:link rel="alternate" hreflang="<?php echo e($locale); ?>" href="<?php echo e($entry['loc']); ?><?php echo e(str_contains($entry['loc'], '?') ? '&amp;' : '?'); ?>lang=<?php echo e($locale); ?>" />
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if($entry['updated']): ?><lastmod><?php echo e($entry['updated']->toAtomString()); ?></lastmod><?php endif; ?>
    </url>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</urlset>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\sitemap.blade.php ENDPATH**/ ?>