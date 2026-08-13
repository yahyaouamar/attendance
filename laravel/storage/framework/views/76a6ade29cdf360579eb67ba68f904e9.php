<?php $__env->startSection('title', 'Liste des étudiants'); ?>

<?php $__env->startSection('content'); ?>
    <h1>Liste des étudiants</h1>
    <table>
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($student->id); ?></td>
                    <td><?php echo e($student->last_name); ?></td>
                    <td><?php echo e($student->first_name); ?></td>
                    <td>
                        <form method="post" action="<?php echo e(route('deleteStudent')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" name="id" value="<?php echo e($student->id); ?>" class="btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <div class="home-button">
        <a href="/create" class="btn">Ajouter un étudiant</a>
    </div>

    <div class="home-button">
        <a href="/present" class="btn">Prendre les présences</a>
    </div>

    <div class="home-button">
        <a href="/presence" class="btn">voir les scéance</a>
    </div>

    
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/students/index.blade.php ENDPATH**/ ?>