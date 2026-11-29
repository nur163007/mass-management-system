

<?php $__env->startSection('heading', 'Food Advance'); ?>
<?php $__env->startSection('title', 'food-advance'); ?>

<?php $__env->startSection('main-content'); ?>
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="row">
                    <div class="card-header col-md-6 col-6">
                        <h3 class="font-weight-bolder">Food Advance List</h3>
                    </div>
                    <div class="card-header col-md-6 col-6 text-right">
                        <a href="<?php echo e(route('admin.foodAdvance.create')); ?>" class="viewall"><i class="fas fa-plus"></i> Add Food Advance</a>
                    </div>
                </div>

                <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <form method="GET" action="<?php echo e(route('admin.foodAdvance.index')); ?>" id="filterForm">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Filter by Month</label>
                                            <select name="month" class="form-control" onchange="document.getElementById('filterForm').submit()">
                                                <option value="">All Months</option>
                                                <?php $__currentLoopData = $months; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($month); ?>" <?php echo e($selectedMonth == $month ? 'selected' : ''); ?>>
                                                        <?php echo e($month); ?>

                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Filter by Member</label>
                                            <select name="member_id" class="form-control" onchange="document.getElementById('filterForm').submit()">
                                                <option value="">All Members</option>
                                                <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($member->id); ?>" <?php echo e($selectedMemberId == $member->id ? 'selected' : ''); ?>>
                                                        <?php echo e($member->full_name); ?>

                                                        <?php if($member->role_id == 2): ?>
                                                            (Manager)
                                                        <?php endif; ?>
                                                    </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <table id="all-category" class="table table-bordered table-hover">
                        <thead class="bg-olive">
                            <tr>
                                <th style="white-space: nowrap;">SL NO</th>
                                <th style="white-space: nowrap;">Member's Name</th>
                                <th style="white-space: nowrap;">Amount</th>
                                <th style="white-space: nowrap;">Date</th>
                                <th style="white-space: nowrap;">Month</th>
                                <th style="white-space: nowrap;">Status</th>
                                <th style="white-space: nowrap;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="tbody">
                            <?php $__currentLoopData = $advances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td style="white-space: nowrap;"><?php echo e($loop->iteration); ?></td>
                                    <td style="white-space: nowrap;"><?php echo e($item->full_name); ?></td>
                                    <td style="white-space: nowrap;">Tk. <?php echo e(number_format($item->amount, 2)); ?></td>
                                    <td style="white-space: nowrap;"><?php echo e($item->date); ?></td>
                                    <td style="white-space: nowrap;"><?php echo e($item->month); ?></td>
                                    <td style="white-space: nowrap;">
                                        <?php if($item->status == 1): ?>
                                            <span class="badge badge-success">Approved</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="width: 120px; white-space: nowrap;">
                                        <?php if($item->status == 0): ?>
                                            <button type="button" class="btn btn-success btn-xs approve-btn" data-id="<?php echo e($item->id); ?>" title="Approve" style="border-radius: 5px; padding: 5px 10px; font-weight: 600; box-shadow: 0 2px 4px rgba(0,0,0,0.2); cursor: pointer;">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                            <a href="<?php echo e(route('admin.foodAdvance.edit', $item->id)); ?>" class="btn btn-warning btn-xs" title="Edit" style="border-radius: 5px; padding: 5px 10px; margin-left: 5px;"> 
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?php echo e(route('admin.foodAdvance.view', $item->id)); ?>" class="btn btn-info btn-xs" title="View" style="border-radius: 5px; padding: 5px 10px; margin-left: 5px;"> 
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_js'); ?>
    <script>
        //  SweetAlert2 
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            icon: 'success',
            showConfirmbutton: false,
            timer: 3000
        });

        $(document).ready(function() {
            $("#all-category").DataTable();

            // Use event delegation on document ready
            $(document).on('click', '.approve-btn', function(e) {
                e.preventDefault();
                var id = $(this).attr('data-id');
                var btn = $(this);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to approve this food advance request?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, approve it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed || result.value === true) {
                        $.ajax({
                            url: "<?php echo e(url('admin/foodAdvance/approve')); ?>/" + id,
                            type: 'GET',
                            dataType: 'json',
                            success: function(response) {
                                if (response && response.message == 'Success') {
                                    Toast.fire({
                                        type: 'success',
                                        title: 'Food advance successfully approved.',
                                    });
                                    setTimeout(function() {
                                        window.location.reload();
                                    }, 1500);
                                } else {
                                    Toast.fire({
                                        type: 'error',
                                        title: (response && response.message) ? response.message : 'Something Error Found, Please try again.',
                                    });
                                }
                            },
                            error: function(xhr) {
                                Toast.fire({
                                    type: 'error',
                                    title: 'Something Error Found, Please try again.',
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/foodAdvance/index.blade.php ENDPATH**/ ?>