

<?php $__env->startSection('heading', 'Food Advance Details'); ?>
<?php $__env->startSection('title', 'view-food-advance'); ?>

<?php $__env->startSection('main-content'); ?>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="row">
                    <div class="card-header col-md-6 col-6">
                        <h3 class="font-weight-bolder">Food Advance Details</h3>
                    </div>
                    <div class="card-header col-md-6 col-6 text-right">
                        <a href="<?php echo e(route('admin.foodAdvance.index')); ?>" class="viewall"><i class="fas fa-list"></i> Food Advance List</a>
                    </div>
                </div>

                <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 40%; background-color: #f4f4f4;">Member's Name</th>
                                    <td><?php echo e($advance->full_name); ?></td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f4f4f4;">Amount</th>
                                    <td>Tk. <?php echo e(number_format($advance->amount, 2)); ?></td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f4f4f4;">Date</th>
                                    <td><?php echo e($advance->date); ?></td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f4f4f4;">Month</th>
                                    <td><?php echo e($advance->month); ?></td>
                                </tr>
                                <tr>
                                    <th style="background-color: #f4f4f4;">Status</th>
                                    <td>
                                        <?php if($advance->status == 1): ?>
                                            <span class="badge badge-success">Approved</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php if($advance->notes): ?>
                                <tr>
                                    <th style="background-color: #f4f4f4;">Notes</th>
                                    <td><?php echo e($advance->notes); ?></td>
                                </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/foodAdvance/view.blade.php ENDPATH**/ ?>