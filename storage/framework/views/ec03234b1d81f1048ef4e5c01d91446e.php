<section class="section section-hero">
    <div class="hero-content">
        <h2><?php echo e($content['title'] ?? ''); ?></h2>
        <?php if(!empty($content['subtitle'])): ?>
            <p class="hero-subtitle"><?php echo e($content['subtitle']); ?></p>
        <?php endif; ?>
        <?php if(!empty($content['button_text']) && !empty($content['button_url'])): ?>
            <a href="<?php echo e($content['button_url']); ?>" class="btn btn-primary"><?php echo e($content['button_text']); ?></a>
        <?php endif; ?>
    </div>
</section>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\pages\sections\hero.blade.php ENDPATH**/ ?>