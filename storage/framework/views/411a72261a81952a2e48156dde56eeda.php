<h1>Nouveau message du site SoFood Tchad</h1>
<p><strong>Nom :</strong> <?php echo e($contactMessage->name); ?></p>
<p><strong>E-mail :</strong> <?php echo e($contactMessage->email); ?></p>
<p><strong>Téléphone :</strong> <?php echo e($contactMessage->phone ?: '—'); ?></p>
<p><strong>Entreprise :</strong> <?php echo e($contactMessage->company_name ?: '—'); ?></p>
<p><strong>Sujet :</strong> <?php echo e($contactMessage->subject); ?></p>
<p><strong>Message :</strong></p>
<p><?php echo nl2br(e($contactMessage->message)); ?></p>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\mail\contact-message.blade.php ENDPATH**/ ?>