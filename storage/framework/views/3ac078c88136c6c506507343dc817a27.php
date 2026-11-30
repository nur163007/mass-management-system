<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Registration</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/plugins/fontawesome-free/css/all.min.css')); ?>">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/dist/css/adminlte.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/responsive.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/plugins/sweetalert2/sweetalert2.min.css')); ?>">
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root { --reg-transition: all .25s cubic-bezier(.4,0,.2,1); }
    body.mms-auth-page {
      background: radial-gradient(1200px 600px at 50% -10%, #1e293b 0%, #0f172a 55%, #0b1120 100%) !important;
      min-height: 100vh;
      font-family: 'Inter', 'Source Sans Pro', sans-serif;
    }
    .reg-wrapper { max-width: 880px; margin: 32px auto; padding: 0 16px; }
    .reg-card {
      background: #ffffff;
      border-radius: 18px;
      border: 1px solid #e2e8f0;
      box-shadow: 0 20px 60px rgba(2, 6, 23, .35);
      overflow: hidden;
    }
    .reg-hero {
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
      padding: 26px 28px;
      color: #fff;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .reg-hero::after {
      content: '';
      position: absolute; top: -50px; right: -40px; width: 200px; height: 200px;
      background: radial-gradient(circle, rgba(16,185,129,.24) 0%, rgba(16,185,129,0) 70%);
      border-radius: 50%; pointer-events: none;
    }
    .reg-logo { font-size: 1.6rem; font-weight: 800; letter-spacing: -.3px; }
    .reg-logo b { color: #10b981; }
    .reg-hero-title { font-size: 1.25rem; font-weight: 700; margin: 8px 0 0; }
    .reg-body { padding: 26px 28px 28px; }
    .reg-field { margin-bottom: 16px; }
    .reg-label { font-size: .82rem; font-weight: 700; color: #334155; margin-bottom: 6px; display: block; }
    .reg-label .text-muted { font-weight: 500; }
    .reg-input {
      border-radius: 10px !important;
      border: 1px solid #cbd5e1 !important;
      height: 44px; font-size: .93rem; color: #0f172a;
      padding: 8px 14px; transition: var(--reg-transition); background: #fff;
    }
    .reg-input:focus { border-color: #10b981 !important; box-shadow: 0 0 0 3px rgba(16,185,129,.14) !important; outline: none; }
    .reg-file {
      border-radius: 10px !important; border: 1px dashed #cbd5e1 !important;
      padding: 10px 12px; background: #f8fafc; width: 100%; color: #475569; font-size: .9rem;
    }
    .reg-submit {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: #fff; border: none; border-radius: 10px;
      padding: 12px 22px; font-weight: 700; font-size: .95rem; width: 100%;
      box-shadow: 0 4px 14px rgba(16,185,129,.3); transition: var(--reg-transition);
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    }
    .reg-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16,185,129,.42); color: #fff; }
    .reg-foot { text-align: center; margin-top: 14px; color: #64748b; font-size: .9rem; }
    .reg-foot a { color: #059669; font-weight: 700; text-decoration: none; }
    .reg-foot a:hover { text-decoration: underline; }
    .reg-or { display: flex; align-items: center; gap: 12px; color: #94a3b8; margin: 16px 0; font-size: .82rem; }
    .reg-or::before, .reg-or::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; }
    .reg-alert { border-radius: 10px; }
    .pw-wrap { position: relative; }
    .pw-wrap .reg-input { padding-right: 44px; }
    .pw-toggle {
      position: absolute; right: 6px; top: 50%; transform: translateY(-50%);
      background: transparent; border: none; color: #64748b; cursor: pointer; padding: 8px; line-height: 1;
    }
    .pw-toggle:hover { color: #059669; }
    @media (max-width: 575px){ .reg-body { padding: 20px 18px 22px; } .reg-wrapper { margin-top: 18px; } }
  </style>
</head>
<body class="bg-gradient-secondary mms-auth-page">

<section class="content">
  <div class="reg-wrapper">
    <div class="reg-card">
      <div class="reg-hero">
        <div class="reg-logo"><b>M</b>MS</div>
        <h3 class="reg-hero-title">Mess Management System</h3>
        <p class="mb-0" style="color:#cbd5e1;font-size:.88rem;margin-top:4px;">User Registration Form</p>
      </div>

      <div class="reg-body text-dark">
        <div class="col-12 text-center px-0 mb-2">
          <?php if($message = Session::get('success')): ?>
            <div class="alert alert-success reg-alert text-center">
              <button type="button" class="close" data-dismiss="alert">&times;</button>
              <strong><?php echo e($message); ?></strong>
            </div>
          <?php endif; ?>
          <?php if(Session::has('error')): ?>
            <div class="alert alert-danger reg-alert text-center">
              <button type="button" class="close" data-dismiss="alert">&times;</button>
              <strong><?php echo e(Session::get('error')); ?></strong>
            </div>
          <?php endif; ?>
        </div>

        <form method="POST" action="<?php echo e(route('register.user')); ?>" enctype="multipart/form-data" id="form" autocomplete="off">
          <?php echo csrf_field(); ?>
          <div class="row">
            <div class="form-group reg-field col-md-6 col-12">
              <label for="full_name" class="reg-label">Full Name</label>
              <input class="form-control reg-input" type="text" id="full_name" name="full_name" placeholder="Enter your full name" autocomplete="off">
              <?php if($errors->has('full_name')): ?><p class="text-danger small mb-0"><?php echo e($errors->first('full_name')); ?></p><?php endif; ?>
            </div>

            <div class="form-group reg-field col-md-6 col-12">
              <label for="phone_no" class="reg-label">Phone No</label>
              <input class="form-control reg-input" type="text" id="phone_no" name="phone_no" placeholder="Enter your phone number" autocomplete="off">
              <?php if($errors->has('phone_no')): ?><p class="text-danger small mb-0"><?php echo e($errors->first('phone_no')); ?></p><?php endif; ?>
            </div>

            <div class="form-group reg-field col-md-6 col-12">
              <label for="email" class="reg-label">Email</label>
              <input class="form-control reg-input" type="email" id="email" name="email" placeholder="Enter your email address" autocomplete="off">
              <?php if($errors->has('email')): ?><p class="text-danger small mb-0"><?php echo e($errors->first('email')); ?></p><?php endif; ?>
            </div>

            <div class="form-group reg-field col-md-6 col-12">
              <label for="password" class="reg-label">Password</label>
              <div class="pw-wrap">
                <input class="form-control reg-input" type="password" id="password" name="password" placeholder="Enter your password" autocomplete="new-password">
                <button type="button" class="pw-toggle" id="passwordToggle" title="Show/Hide Password" tabindex="-1" aria-label="Show password">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
              <?php if($errors->has('password')): ?><p class="text-danger small mb-0"><?php echo e($errors->first('password')); ?></p><?php endif; ?>
            </div>

            <div class="form-group reg-field col-12">
              <label for="address" class="reg-label">Permanent Address</label>
              <input class="form-control reg-input" type="text" id="address" name="address" placeholder="Enter your permanent address" autocomplete="off">
              <?php if($errors->has('address')): ?><p class="text-danger small mb-0"><?php echo e($errors->first('address')); ?></p><?php endif; ?>
            </div>

            <div class="form-group reg-field col-md-6 col-12">
              <label for="photo" class="reg-label">Photo <small class="text-muted">(Optional)</small></label>
              <input class="reg-file" type="file" id="photo" name="photo" accept="image/*">
              <?php if($errors->has('photo')): ?><p class="text-danger small mb-0"><?php echo e($errors->first('photo')); ?></p><?php endif; ?>
            </div>

            <div class="form-group reg-field col-md-6 col-12">
              <label for="nid_photo" class="reg-label">NID Photo <small class="text-muted">(Optional)</small></label>
              <input class="reg-file" type="file" id="nid_photo" name="nid_photo" accept="image/*">
              <?php if($errors->has('nid_photo')): ?><p class="text-danger small mb-0"><?php echo e($errors->first('nid_photo')); ?></p><?php endif; ?>
            </div>
          </div>

          <button class="reg-submit" type="submit" id="submit" name="submit">
            <i class="fas fa-user-plus"></i> Register
          </button>

          <div class="reg-or"><span>OR</span></div>

          <p class="reg-foot mb-0">
            Already have an account?
            <a href="<?php echo e(url('/')); ?>">LOGIN</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</section>

<script src="<?php echo e(asset('assets/admin/plugins/jquery/jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/admin/dist/js/adminlte.min.js')); ?>"></script>
<script src="<?php echo e(asset('assets/admin/plugins/sweetalert2/sweetalert2.min.js')); ?>"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('passwordToggle');
    var input = document.getElementById('password');
    if (toggle && input) {
      toggle.addEventListener('click', function () {
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        toggle.innerHTML = '<i class="fas ' + (show ? 'fa-eye-slash' : 'fa-eye') + '"></i>';
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      });
    }
  });
</script>

</body>
</html>
<?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/userpanel/register/registration.blade.php ENDPATH**/ ?>