
<?php $__env->startSection('heading', 'Report Sheet'); ?>
<?php $__env->startSection('title', 'report'); ?>

<?php $__env->startSection('main-content'); ?>
<section class="content">
    <div class="container-fluid">
<div class="col-md-12">
<div class="card" id="printpanel">
    <div class="head text-center mb-4">
        <h3 class="text-info font-weight-bolder mt-4">Mess Management System</h3>
        <h4 class="text-success font-italic">Individual Meal Summary Sheet</h4>
        <h4 class="text-success font-weight-normal"><span class="text-dark">From: <?php echo e(date('M d, Y', strtotime($start_month))); ?></span>&nbsp;&nbsp;-&nbsp;&nbsp;<span class="text-dark">To: <?php echo e(date('M d, Y', strtotime($finish_month))); ?></span></h4>
       
        <div class="text-right">
        <a href="<?php echo e(route('user.report.downloadPdf',['one'=>$start_month,'two'=>$finish_month])); ?>" class="viewall bg-cyan"><i class="far fa-file-pdf"></i> Download pdf</a>
      </div>
       <hr>
      </div>
 

    <div class="row">
    <div class="col-12 col-md-3 offset-md-3">
        <div class="info-box bg-light">
          <div class="info-box-content">
            <span class="info-box-text text-center text-muted">Total Expanses</span>
          
            <span class="info-box-number text-center text-muted mb-0">Tk.<?php echo e($total_amount); ?></span>
       
          </div>
        </div>
      </div>
      <div class="col-12 col-md-3">
        <div class="info-box bg-light">
          <div class="info-box-content">
            <span class="info-box-text text-center text-muted">Total Meal Rate</span>
            <span class="info-box-number text-center text-muted mb-0">Tk <?php echo e(number_format($meal_rate ,2)); ?></span>
          </div>
        </div>
      </div>
    </div>


  <div class="card-body">
    <table id="all-category" class="table table-bordered table-hover">
        <thead class="text-dark">
            <tr class="text-center">
                <th>SL NO</th>
                <th>Total Meal</th>
                <th>Total Cost</th>
                <th>Payment</th>
                <th>Dues / Cashback</th>
            </tr>
            
        </thead>
        <tbody id="tbody">
                                
            
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <?php
              $meal = \DB::select("SELECT * FROM meals WHERE status = '1' and date BETWEEN ? and ? and members_id = ?", [$start_month, $finish_month, $total->mem_id]);
              $all_meal = 0.0;
              foreach($meal as $ml){
                  $all_meal += ($ml->total_meal_count !== null)
                      ? (float) $ml->total_meal_count
                      : ($ml->breakfast + $ml->lunch + $ml->dinner + ($ml->lunch_only_curry ?? 0) * 0.75 + ($ml->dinner_only_curry ?? 0) * 0.75);
              }
             ?>
             <tr class="text-center">
                 <td><?php echo e($loop->iteration); ?></td>                
                 <td><?php echo e(number_format((float) $all_meal, 1)); ?></td>
                 <td>Tk. <?php echo e(number_format(($all_meal * $meal_rate),2)); ?></td>
                 <td>Tk. <?php echo e($total->total_amount ? $total->total_amount : '0.00'); ?></td>
                 <td>Tk. <?php echo e(number_format(($total->total_amount -($all_meal * $meal_rate)),2)); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    </div>

</div>
</div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/userpanel/report/user_details.blade.php ENDPATH**/ ?>