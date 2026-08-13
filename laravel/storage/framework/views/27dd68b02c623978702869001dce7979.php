<?php $__env->startSection('title', 'Liste des étudiants'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Liste des étudiants</h1>
    <table>
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Présence</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($student->id); ?></td>
                    <td><?php echo e($student->last_name); ?></td>
                    <td><?php echo e($student->first_name); ?></td>
                    <td>
                        <input type="checkbox">
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ibrah\OneDrive\Bureau\5emeAnneeReussiteSystemeInshAllah\prj\projetgroupe\prjg5_formation_initiale\attendance-app\resources\views/students/index.blade.php ENDPATH**/ ?>