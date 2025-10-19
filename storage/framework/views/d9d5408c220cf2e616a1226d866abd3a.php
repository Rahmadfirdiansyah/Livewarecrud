<?php $__env->startSection('title'); ?>
Data Posts - Belajar Livewire 3 di SantriKoding.com
<?php $__env->stopSection(); ?>

<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-12">

            <!-- flash message -->
            <!--[if BLOCK]><![endif]--><?php if(session()->has('message')): ?>
            <div class="alert alert-success">
                <?php echo e(session('message')); ?>

            </div>
            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            <!-- end flash message -->

            <a href="/create" wire:navigate class="btn btn-md btn-success rounded shadow-sm border-0 mb-3">ADD NEW POST</a>
            <div class="card border-0 rounded shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th scope="col">Image</th>
                                <th scope="col">Title</th>
                                <th scope="col">Content</th>
                                <th scope="col" style="width: 15%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center">
                                    <img src="<?php echo e(asset('/storage/posts/'.$post->image)); ?>" class="rounded" style="width: 150px">
                                </td>
                                <td><?php echo e($post->title); ?></td>
                                <td><?php echo $post->content; ?></td>
                                <td class="text-center">
                                    <a href="/edit/<?php echo e($post->id); ?>" wire:navigate class="btn btn-sm btn-primary">EDIT</a>
                                    <button wire:click="destroy(<?php echo e($post->id); ?>)" class="btn btn-sm btn-danger">DELETE</button>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="alert alert-danger">
                                Data Post belum Tersedia.
                            </div>
                            <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                        </tbody>
                    </table>
                    <?php echo e($posts->links('vendor.pagination.bootstrap-5')); ?>

                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\laragon\www\liveware\resources\views/livewire/posts/index.blade.php ENDPATH**/ ?>