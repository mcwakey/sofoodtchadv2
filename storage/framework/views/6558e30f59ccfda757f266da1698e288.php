<section class="section section-features">
    <?php if(!empty($content['heading'])): ?>
        <h2><?php echo e($content['heading']); ?></h2>
    <?php endif; ?>
    <ul class="features-list">
        <?php if(!empty($content['features'])): ?>
            <?php $__currentLoopData = explode("\n", $content['features']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(trim($feature)): ?>
                    <li><?php echo e(trim($feature)); ?></li>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </ul>
</section>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\pages\sections\features.blade.php ENDPATH**/ ?>