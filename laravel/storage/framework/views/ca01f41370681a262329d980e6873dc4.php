<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('css/style.css')); ?>">
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <title><?php echo $__env->yieldContent('title'); ?></title>
</head>

<body>
    <?php echo $__env->yieldContent('content'); ?>
</body>

</html><?php /**PATH C:\Users\ibrah\OneDrive\Bureau\5emeAnneeReussiteSystemeInshAllah\prj\projetgroupe\prjg5_formation_initiale\attendance-app\resources\views/layout.blade.php ENDPATH**/ ?>