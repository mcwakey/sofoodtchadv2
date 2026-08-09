<section class="section section-cta">
    <div class="cta-content">
        <h2><?php echo e($content['title'] ?? ''); ?></h2>
        <?php if(!empty($content['description'])): ?>
            <p><?php echo e($content['description']); ?></p>
        <?php endif; ?>
        <?php if(!empty($content['button_text']) && !empty($content['button_url'])): ?>
            <a href="<?php echo e($content['button_url']); ?>" class="btn btn-cta"><?php echo e($content['button_text']); ?></a>
        <?php endif; ?>
    </div>
</section>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\pages\sections\cta.blade.php ENDPATH**/ ?>