<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/plugins/fontawesome-free/css/all.min.css')); ?>">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/dist/css/adminlte.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/admin/css/responsive.css')); ?>">
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root { --lg-transition: all .25s cubic-bezier(.4,0,.2,1); }
    html, body { height: 100%; }
    body.login-page {
      background: radial-gradient(1100px 560px at 50% -12%, #1e293b 0%, #0f172a 55%, #0b1120 100%) !important;
      min-height: 100vh;
      font-family: 'Inter', 'Source Sans Pro', sans-serif;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-box { width: 420px; max-width: 92vw; margin: 24px auto; padding: 0 16px; }
    .login-card {
      background: #ffffff;
      border-radius: 18px;
      border: 1px solid #e2e8f0;
      box-shadow: 0 24px 70px rgba(2, 6, 23, .38);
      overflow: hidden;
    }
    .lg-hero {
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
      padding: 26px 28px; color: #fff; text-align: center; position: relative; overflow: hidden;
    }
    .lg-hero::after {
      content: ''; position: absolute; top: -50px; right: -40px; width: 200px; height: 200px;
      background: radial-gradient(circle, rgba(16,185,129,.24) 0%, rgba(16,185,129,0) 70%); border-radius: 50%;
    }
    .login-logo { font-size: 1.7rem; font-weight: 800; letter-spacing: -.4px; }
    .login-logo b { color: #10b981; }
    .login-box-msg { color: #cbd5e1; font-size: .9rem; margin: 8px 0 0; }
    .lg-body { padding: 26px 28px 24px; }
    .lg-input {
      border-radius: 10px !important; border: 1px solid #cbd5e1 !important; height: 46px; font-size: .94rem;
      transition: var(--lg-transition); background: #fff;
    }
    .lg-input:focus { border-color: #10b981 !important; box-shadow: 0 0 0 3px rgba(16,185,129,.14) !important; }
    .input-group { border-radius: 10px; }
    .input-group .form-control { border-right: 0; }
    .input-group-append .input-group-text, .input-group-append button.input-group-text {
      border-radius: 0 10px 10px 0; border-left: 0; background: #f8fafc; color: #64748b;
      border: 1px solid #cbd5e1; cursor: pointer;
    }
    .input-group-append button.input-group-text:hover { color: #059669; background: #f1f5f9; }
    .lg-submit {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #fff; border: none;
      border-radius: 10px; padding: 11px; font-weight: 700; box-shadow: 0 4px 14px rgba(16,185,129,.3); transition: var(--lg-transition);
    }
    .lg-submit:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16,185,129,.42); }
    .lg-or { display: flex; align-items: center; gap: 12px; color: #94a3b8; margin: 14px 0; font-size: .82rem; }
    .lg-or::before, .lg-or::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; }
    .lg-reg { text-align: center; margin: 0; color: #64748b; font-size: .9rem; }
    .lg-reg a { color: #059669; font-weight: 700; text-decoration: none; }
    .lg-reg a:hover { text-decoration: underline; }
    .remember-row { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
    .alert { border-radius: 10px; }
    .icheck-primary > input:first-child + label::before { border-color: #cbd5e1; border-radius: 4px; }
    .icheck-primary > input:first-child:checked + label::before { background-color: #059669; border-color: #059669; }
    .icheck-primary > input:first-child:checked + label::after { border-color: #fff; }
  </style>
</head>
<body class="hold-transition login-page">

<div class="login-box">
    <div class="col-12 text-center mt-2 px-2">
    <?php if($message = Session::get('success')): ?>
        <div class="alert alert-success alert-block text-center">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong><?php echo e($message); ?></strong>
        </div>
    <?php endif; ?>

    <?php if(Session::has('error')): ?>
        <div class="alert alert-danger alert-block text-center">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong><?php echo e(Session::get('error')); ?></strong>
        </div>
    <?php endif; ?>
    </div>

    <div class="login-card">
      <div class="lg-hero">
        <div class="login-logo"><b>M</b>M<i>S</i></div>
        <p class="login-box-msg">Sign in to start your session</p>
      </div>

      <div class="lg-body">
        <form action="<?php echo e(route('loginCheck')); ?>" method="post">
            <?php echo csrf_field(); ?>
          <div class="input-group mb-3">
            <input type="email" class="form-control lg-input" name="email" placeholder="Enter Your Email" autocomplete="off" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-envelope"></span></div>
            </div>
          </div>

          <div class="input-group mb-3">
            <input type="password" class="form-control lg-input" name="password" id="password" placeholder="Enter Your Password" autocomplete="off" required>
            <div class="input-group-append">
              <button type="button" class="input-group-text" id="passwordToggle" title="Show/Hide Password" tabindex="-1" aria-label="Show password">
                <span class="fas fa-eye" id="passwordToggleIcon"></span>
              </button>
            </div>
          </div>

          <div class="remember-row mb-3">
            <div class="icheck-primary">
              <input type="checkbox" id="remember" name="remember" value="1">
              <label for="remember"> Remember Me </label>
            </div>
          </div>

          <button type="submit" class="btn lg-submit btn-block" name="submit">
            <i class="fas fa-sign-in-alt mr-1"></i> Log In
          </button>
        </form>

        <div class="lg-or"><span>OR</span></div>

        <p class="lg-reg">
          <a href="<?php echo e(route('user.register')); ?>" class="text-center">Register a new membership</a>
        </p>
      </div>
    </div>
</div>

<!-- jQuery -->
<script src="<?php echo e(asset('assets/admin/plugins/jquery/jquery.min.js')); ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?php echo e(asset('assets/admin/plugins/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<!-- AdminLTE App -->
<script src="<?php echo e(asset('assets/admin/dist/js/adminlte.min.js')); ?>"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('passwordToggle');
    var input = document.getElementById('password');
    var icon = document.getElementById('passwordToggleIcon');
    if (toggle && input) {
      toggle.addEventListener('click', function () {
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        if (icon) {
          icon.classList.toggle('fa-eye', !show);
          icon.classList.toggle('fa-eye-slash', show);
        }
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        toggle.setAttribute('title', show ? 'Hide Password' : 'Show Password');
      });
    }
  });
</script>

</body>
</html>
<?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/auth/login.blade.php ENDPATH**/ ?>