<?php $dtsModule='profile'; require_once APPROOT . '/views/layout/header.php'; ?>

<?php $uiHeader=['title'=>'My Profile','description'=>'Account details and password.']; require APPROOT.'/views/components/page_header.php'; ?>
<div class="dts-profile">
<?php if (!empty($data['success'])): ?><div class="alert alert-success app-card border-0 mb-4"><?php echo htmlspecialchars($data['success']); ?></div><?php endif; ?>
<?php if (!empty($data['error'])): ?><div class="alert alert-danger app-card border-0 mb-4"><?php echo htmlspecialchars($data['error']); ?></div><?php endif; ?>
<?php if (!empty($data['message'])): ?><div class="alert alert-danger app-card border-0 mb-4"><?php echo htmlspecialchars($data['message']); ?></div><?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="app-card p-4">
            <h2 class="dts-section-title">Account Summary</h2>
            <div class="mt-3">
                <div class="fw-bold fs-5"><?php echo htmlspecialchars(trim(($data['user']->firstname ?? '') . ' ' . ($data['user']->lastname ?? ''))); ?></div>
                <div class="text-muted mt-1">ID Number: <?php echo htmlspecialchars($data['user']->id_number ?? ''); ?></div>
                <div class="text-muted">Role: <?php echo htmlspecialchars(ucfirst($data['user']->role ?? 'user')); ?></div>
                <div class="text-muted">Status: <?php echo htmlspecialchars(ucfirst($data['user']->status ?? 'inactive')); ?></div>
                <div class="text-muted">MFA: <?php echo !empty($data['user']->mfa_enabled) ? 'Enabled' : 'Not enabled'; ?></div>
            </div>
            <?php if (empty($data['user']->mfa_enabled)): ?>
                <div class="mt-4">
                    <a href="<?php echo URLROOT; ?>/auth/mfaSetup" class="btn btn-outline-primary w-100">Enable MFA</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="app-card p-4 p-lg-5">
            <h2 class="dts-section-title">Profile details</h2>
            <form action="<?php echo URLROOT; ?>/users/updateProfile" method="POST">
                <?php echo csrfInput(); ?>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="profile-department_name">Department</label>
                        <input type="text" class="form-control" id="profile-department_name" value="<?php echo htmlspecialchars($data['user']->department_name ?? ''); ?>" disabled>
                        <div class="form-text">Contact an administrator to request a department transfer.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="profile-email">Email Address</label>
                        <input type="email" id="profile-email" name="email" class="form-control <?php echo !empty($data['errors']['email']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($data['values']['email'] ?? ''); ?>" required>
                        <?php if (!empty($data['errors']['email'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($data['errors']['email']); ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="profile-firstname">First Name</label>
                        <input type="text" class="form-control" id="profile-firstname" value="<?php echo htmlspecialchars($data['user']->firstname ?? ''); ?>" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="profile-lastname">Last Name</label>
                        <input type="text" class="form-control" id="profile-lastname" value="<?php echo htmlspecialchars($data['user']->lastname ?? ''); ?>" disabled>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-3 mt-4 pt-2">
                    <button type="submit" class="btn btn-primary">Save Profile</button>
                    <a href="<?php echo URLROOT; ?>/dashboard" class="btn btn-outline-secondary">Back to Dashboard</a>
                </div>
            </form>
        </div>

        <div class="app-card p-4 p-lg-5 mt-4">
            <form action="<?php echo URLROOT; ?>/users/updatePassword" method="POST">
                <?php echo csrfInput(); ?>
                <h2 class="dts-section-title">Change Password</h2>
                <?php if (!empty($data['password_message'])): ?><div class="alert alert-danger border-0 mb-4"><?php echo htmlspecialchars($data['password_message']); ?></div><?php endif; ?>
                <div class="row g-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="profile-current-password">Current Password</label>
                        <input type="password" id="profile-current-password" name="current_password" class="form-control <?php echo !empty($data['password_errors']['current_password']) ? 'is-invalid' : ''; ?>" required>
                        <?php if (!empty($data['password_errors']['current_password'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($data['password_errors']['current_password']); ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="profile-new-password">New Password</label>
                        <input type="password" id="profile-new-password" name="new_password" class="form-control <?php echo !empty($data['password_errors']['new_password']) ? 'is-invalid' : ''; ?>" minlength="<?php echo PASSWORD_MIN_LENGTH; ?>" required>
                        <?php if (!empty($data['password_errors']['new_password'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($data['password_errors']['new_password']); ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" for="profile-confirm-password">Confirm Password</label>
                        <input type="password" id="profile-confirm-password" name="confirm_password" class="form-control <?php echo !empty($data['password_errors']['confirm_password']) ? 'is-invalid' : ''; ?>" minlength="<?php echo PASSWORD_MIN_LENGTH; ?>" required>
                        <?php if (!empty($data['password_errors']['confirm_password'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($data['password_errors']['confirm_password']); ?></div><?php endif; ?>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-3 mt-4 pt-2">
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

</div>
<?php require_once APPROOT . '/views/layout/footer.php'; ?>
