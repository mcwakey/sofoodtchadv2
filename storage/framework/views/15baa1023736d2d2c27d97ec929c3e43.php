<section class="section section-image">
    <figure>
        <img src="<?php echo e($content['image_url'] ?? ''); ?>" alt="<?php echo e($content['alt_text'] ?? ''); ?>">
        <?php if(!empty($content['caption'])): ?>
            <figcaption><?php echo e($content['caption']); ?></figcaption>
        <?php endif; ?>
    </figure>
</section>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\pages\sections\image.blade.php ENDPATH**/ ?>