<?php
    $email = setting('contact_email', 'contact@sofoodtchad.td');
    $phone = setting('contact_phone', '+235 66 29 32 20');
    $footerProducts = \App\Models\Product::active()->ordered()->take(3)->get();
?>
<footer class="sf-footer">
    <div class="sf-footer__inner">
        <div class="sf-footer__brand"><img src="<?php echo e(asset('assets/brand/sofood-logo-light.png')); ?>" alt="SoFood Tchad" width="174" height="40"><p><?php echo e(__('site.brand.tagline')); ?> <?php echo e(__('site.brand.description')); ?></p></div>
        <div class="sf-footer__links"><h4><?php echo e(__('site.footer.products')); ?></h4><?php $__currentLoopData = $footerProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('products.show', $product->slug)); ?>"><?php echo e(clean_public_title($product->name)); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
        <div class="sf-footer__links"><h4><?php echo e(__('site.footer.company')); ?></h4><a href="<?php echo e(route('about')); ?>"><?php echo e(__('site.nav.about')); ?></a><a href="<?php echo e(route('about')); ?>#savoir-faire"><?php echo e(__('site.nav.craft')); ?></a><a href="<?php echo e(route('export.index')); ?>"><?php echo e(__('site.nav.export')); ?></a><a href="<?php echo e(route('partners.index')); ?>"><?php echo e(__('site.nav.partners')); ?></a><a href="<?php echo e(route('blog.index')); ?>"><?php echo e(__('site.nav.blog')); ?></a></div>
        <div class="sf-footer__links"><h4><?php echo e(__('site.footer.contact')); ?></h4><a class="sf-footer__contact" href="mailto:<?php echo e($email); ?>"><?php echo e($email); ?></a><a class="sf-footer__contact" href="tel:<?php echo e(preg_replace('/\s+/', '', $phone)); ?>"><?php echo e($phone); ?></a><span><?php echo e(__('site.contact.address')); ?></span></div>
    </div>
    <div class="sf-footer__bottom"><span>© <?php echo e(now()->year); ?> SoFood Tchad. <?php echo e(__('site.footer.legal')); ?> &nbsp; <a href="<?php echo e(route('legal.privacy')); ?>"><?php echo e(__('site.footer.privacy')); ?></a> · <a href="<?php echo e(route('legal.terms')); ?>"><?php echo e(__('site.footer.terms')); ?></a></span><span><?php echo e(__('site.contact.address')); ?></span></div>
</footer>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofoodtchadv2\resources\views/components/footer.blade.php ENDPATH**/ ?>