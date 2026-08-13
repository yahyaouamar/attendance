<?php $__env->startSection('title', 'Accueil'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Gestion des Présences à l'ESI</h1>
    <p>Bienvenue dans l'application de gestion des présences à l'ESI (École Supérieure d'Informatique).</p>
    <div class="home-button">
        <a href="/students" class="btn">Voir la liste d'étudiants</a>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/students/accueil.blade.php ENDPATH**/ ?>