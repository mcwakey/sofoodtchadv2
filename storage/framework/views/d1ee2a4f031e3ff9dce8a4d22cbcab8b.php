<header class="admin-header">
    <div class="header-brand">
        <a href="<?php echo e(route('admin.dashboard')); ?>">
            <?php echo e(config('app.name', 'Sofoodtchad')); ?> Admin
        </a>
    </div>

    <nav class="header-nav">
        <?php if(auth()->guard()->check()): ?>
            <span class="user-name"><?php echo e(auth()->user()->name); ?></span>
            <form action="<?php echo e(route('admin.logout')); ?>" method="POST" class="logout-form">
                <?php echo csrf_field(); ?>
                <button type="submit">Logout</button>
            </form>
        <?php endif; ?>
    </nav>
</header>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\admin\partials\header.blade.php ENDPATH**/ ?>