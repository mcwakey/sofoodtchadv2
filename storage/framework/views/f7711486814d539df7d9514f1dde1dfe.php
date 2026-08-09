<h1>Nouvelle demande de distribution</h1>
<p><strong>Entreprise :</strong> <?php echo e($distributorRequest->company_name); ?></p>
<p><strong>Contact :</strong> <?php echo e($distributorRequest->contact_name); ?></p>
<p><strong>E-mail :</strong> <?php echo e($distributorRequest->email); ?></p>
<p><strong>Téléphone :</strong> <?php echo e($distributorRequest->phone); ?></p>
<p><strong>Zone :</strong> <?php echo e($distributorRequest->city); ?>, <?php echo e($distributorRequest->country); ?></p>
<p><strong>Projet :</strong></p>
<p><?php echo nl2br(e($distributorRequest->message)); ?></p>
<?php /**PATH C:\dev\projects\web\sofoodv2\sofood\resources\views\mail\distributor-request.blade.php ENDPATH**/ ?>