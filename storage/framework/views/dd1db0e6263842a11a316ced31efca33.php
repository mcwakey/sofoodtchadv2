<section class="section section-text">
    <?php if(!empty($content['heading'])): ?>
        <h2><?php echo e($content['heading']); ?></h2>
    <?php endif; ?>
    <div class="text-content">
        <?php echo nl2br(e($content['body'] ?? '')); ?>

    </div>
</section>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\pages\sections\text.blade.php ENDPATH**/ ?>