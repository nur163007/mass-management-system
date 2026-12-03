<?php $__env->startSection('heading', 'My Profile'); ?>
<?php $__env->startSection('title', 'Profile | MMS'); ?>

<?php $__env->startSection('custom_css'); ?>
    <style>
        :root {
            --pr-radius: 16px;
            --pr-transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .pr-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 55%, #334155 100%);
            border-radius: var(--pr-radius);
            color: #ffffff;
            padding: 24px 28px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.22);
        }

        .pr-hero::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.24) 0%, rgba(16, 185, 129, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .pr-hero-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .pr-hero-sub {
            font-size: 0.88rem;
            color: #94a3b8;
            margin-bottom: 0;
        }

        .pr-panel {
            background: #ffffff;
            border-radius: var(--pr-radius);
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 24px;
            height: 100%;
        }

        .pr-panel-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pr-panel-title {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pr-avatar-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding-top: 6px;
        }

        .pr-avatar {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #e2e8f0;
            background: #f8fafc;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
        }

        .pr-avatar-fallback {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            border: 4px solid #e2e8f0;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.6rem;
            font-weight: 800;
        }

        .pr-name {
            font-size: 1.2rem;
            font-weight: 800;
            color: #0f172a;
            margin: 4px 0 0;
            text-align: center;
        }

        .pr-role-badge {
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .pr-photo-btn {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 0.84rem;
            cursor: pointer;
            transition: var(--pr-transition);
        }

        .pr-photo-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .pr-info-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 12px;
        }

        .pr-info-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 4px;
        }

        .pr-info-value {
            font-size: 0.98rem;
            font-weight: 700;
            color: #0f172a;
            word-break: break-word;
        }

        .pr-tab-nav {
            border-bottom: 1px solid #e2e8f0;
            padding: 0 24px;
            gap: 4px;
        }

        .pr-tab-nav .nav-link {
            border: none;
            border-radius: 10px 10px 0 0;
            font-weight: 600;
            color: #64748b;
            padding: 12px 18px;
            transition: var(--pr-transition);
        }

        .pr-tab-nav .nav-link.active {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .pr-tab-nav .nav-link:hover {
            color: #1d4ed8;
        }

        .pr-field {
            margin-bottom: 18px;
        }

        .pr-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
        }

        .pr-input {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            height: 44px;
            padding: 8px 14px;
            color: #0f172a;
            transition: var(--pr-transition);
        }

        .pr-input:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.14) !important;
            outline: none;
        }

        .pr-textarea {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 0.92rem;
            padding: 10px 14px;
            color: #0f172a;
        }

        .pr-submit-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            padding: 11px 24px;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            transition: var(--pr-transition);
        }

        .pr-submit-btn:hover {
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.42);
        }

        .pr-submit-btn-indigo {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .pr-submit-btn-indigo:hover {
            box-shadow: 0 6px 18px rgba(99, 102, 241, 0.42);
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>
    <?php
        $roleLabel = match ((int) ($profile->role_id ?? session('role'))) {
            1 => 'Super Admin',
            2 => 'Manager',
            default => 'User',
        };
        $initials = collect(explode(' ', trim($profile->full_name ?? 'User')))
            ->filter()
            ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
            ->take(2)
            ->implode('');
        $hasPhoto = !empty($profile->photo) && $profile->photo !== 'null';
    ?>

    <section class="content">
        <div class="container-fluid">

            <!-- Hero -->
            <div class="pr-hero">
                <h3 class="pr-hero-title">
                    <i class="fas fa-user-circle mr-2 text-success"></i> My Profile
                </h3>
                <p class="pr-hero-sub">Update your personal information, profile photo, and account password.</p>
            </div>

            <?php echo $__env->make('admin.includes.message', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="row">
                <!-- Left: Profile Card -->
                <div class="col-lg-4 col-12 mb-4">
                    <div class="pr-panel">
                        <div class="card-body p-4">
                            <form action="<?php echo e(route('admin.photo.change')); ?>" method="post" enctype="multipart/form-data" id="photoForm">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" id="photoId" name="photoId" value="<?php echo e($profile->id); ?>">

                                <div class="pr-avatar-wrap">
                                    <?php if($hasPhoto): ?>
                                        <img class="pr-avatar"
                                            src="<?php echo e(asset('uploads/members/profile/' . $profile->photo)); ?>"
                                            onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';"
                                            alt="Profile picture" id="previewImage">
                                        <div class="pr-avatar-fallback" id="avatarFallback" style="display:none;"><?php echo e($initials ?: 'U'); ?></div>
                                    <?php else: ?>
                                        <div class="pr-avatar-fallback" id="previewImageFallback"><?php echo e($initials ?: 'U'); ?></div>
                                        <img class="pr-avatar" src="" id="previewImage" alt="Profile picture" style="display:none;">
                                    <?php endif; ?>

                                    <h3 class="pr-name"><?php echo e($profile->full_name); ?></h3>
                                    <span class="pr-role-badge"><i class="fas fa-shield-alt"></i> <?php echo e($roleLabel); ?></span>

                                    <label class="pr-photo-btn" for="profileImage">
                                        <i class="fas fa-camera"></i> Change Photo
                                    </label>
                                    <input type="file" name="photo" id="profileImage" accept="image/*"
                                        onchange="displayImage(this)" style="display:none;">
                                </div>

                                <button type="submit" name="submit" class="pr-submit-btn pr-submit-btn-indigo w-100 mt-3">
                                    <i class="fas fa-save"></i> Update Photo
                                </button>
                            </form>

                            <hr class="my-4">

                            <div class="pr-info-item">
                                <div class="pr-info-label"><i class="fas fa-envelope"></i> Email</div>
                                <div class="pr-info-value"><?php echo e($profile->email); ?></div>
                            </div>
                            <div class="pr-info-item">
                                <div class="pr-info-label"><i class="fas fa-phone"></i> Phone</div>
                                <div class="pr-info-value">0<?php echo e($profile->phone_no); ?></div>
                            </div>
                            <div class="pr-info-item mb-0">
                                <div class="pr-info-label"><i class="fas fa-map-marker-alt"></i> Address</div>
                                <div class="pr-info-value"><?php echo e($profile->address ?: '—'); ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Tabs -->
                <div class="col-lg-8 col-12">
                    <div class="pr-panel">
                        <ul class="nav nav-pills pr-tab-nav" id="profileTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#profile" role="tab">
                                    <i class="fas fa-user-edit"></i> Profile Update
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#password" role="tab">
                                    <i class="fas fa-lock"></i> Password Update
                                </a>
                            </li>
                        </ul>

                        <div class="card-body p-4">
                            <div class="tab-content">
                                <!-- Profile Update -->
                                <div class="tab-pane fade show active" id="profile" role="tabpanel">
                                    <form action="<?php echo e(route('admin.update.profile')); ?>" method="post">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" id="memberId" name="memberId" value="<?php echo e($profile->id); ?>">

                                        <div class="pr-field">
                                            <label for="name" class="pr-label">Name</label>
                                            <input type="text" class="form-control pr-input" id="name" name="name" value="<?php echo e($profile->full_name); ?>" required>
                                        </div>
                                        <div class="pr-field">
                                            <label for="email" class="pr-label">Email</label>
                                            <input type="email" class="form-control pr-input" id="email" name="email" value="<?php echo e($profile->email); ?>" required>
                                        </div>
                                        <div class="pr-field">
                                            <label for="phone" class="pr-label">Phone</label>
                                            <input type="text" class="form-control pr-input" name="phone" id="phone" value="0<?php echo e($profile->phone_no); ?>">
                                        </div>
                                        <div class="pr-field">
                                            <label for="address" class="pr-label">Address</label>
                                            <textarea class="form-control pr-textarea" name="address" id="address" rows="3" placeholder="Enter your address"><?php echo e($profile->address); ?></textarea>
                                        </div>
                                        <button type="submit" class="pr-submit-btn" name="submit">
                                            <i class="fas fa-check-circle"></i> Update Profile
                                        </button>
                                    </form>
                                </div>

                                <!-- Password Update -->
                                <div class="tab-pane fade" id="password" role="tabpanel">
                                    <form action="<?php echo e(route('admin.change.password')); ?>" method="post">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" id="mid" name="mID" value="<?php echo e($profile->id); ?>">

                                        <div class="pr-field">
                                            <label for="old_pass" class="pr-label">Current Password</label>
                                            <input type="password" class="form-control pr-input" id="old_pass" name="old_pass" placeholder="Enter your current password" required>
                                        </div>
                                        <div class="pr-field">
                                            <label for="new_pass" class="pr-label">New Password</label>
                                            <input type="password" class="form-control pr-input" id="new_pass" name="new_pass" placeholder="Enter a new password" required>
                                        </div>
                                        <div class="pr-field">
                                            <label for="confirm_pass" class="pr-label">Confirm Password</label>
                                            <input type="password" class="form-control pr-input" id="confirm_pass" name="confirm_pass" placeholder="Enter confirm password" required>
                                        </div>
                                        <button type="submit" class="pr-submit-btn pr-submit-btn-indigo" name="submit">
                                            <i class="fas fa-key"></i> Change Password
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('custom_js'); ?>
    <script>
        function displayImage(e) {
            if (e.files && e.files[0]) {
                var reader = new FileReader();
                reader.onload = function(ev) {
                    var img = document.getElementById('previewImage');
                    img.src = ev.target.result;
                    img.style.display = 'block';
                    var fb = document.getElementById('avatarFallback');
                    var pf = document.getElementById('previewImageFallback');
                    if (fb) { fb.style.display = 'none'; }
                    if (pf) { pf.style.display = 'none'; }
                };
                reader.readAsDataURL(e.files[0]);
            }
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\hp\Herd\mass-management-system\resources\views/admin/profile/admin_profile.blade.php ENDPATH**/ ?>