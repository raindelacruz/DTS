<?php $dtsModule = 'administration'; require_once APPROOT . '/views/layout/header.php'; ?>

<?php
$user = $data['user'];
$fullName = trim(($user->firstname ?? '') . ' ' . ($user->lastname ?? ''));
$roleLabel = $data['roles'][$user->role] ?? ucfirst($user->role ?? 'User');
?>

<?php $uiHeader=['title'=>'User Details','description'=>'Account, access and security controls.','breadcrumbs'=>[['label'=>'User Management','url'=>URLROOT.'/users'],['label'=>$fullName]],'actions'=>[['label'=>'Access history','url'=>'#admin-access-history'],['label'=>'Back to Users','url'=>URLROOT.'/users']]]; require APPROOT.'/views/components/page_header.php'; ?>
<div class="dts-administration dts-admin-user">


<?php if (!empty($data['success'])): $uiFeedback=['type'=>'success','message'=>$data['success']]; require APPROOT.'/views/components/feedback.php'; endif; ?>
<?php if (!empty($data['error'])): $uiFeedback=['type'=>'error','message'=>$data['error']]; require APPROOT.'/views/components/feedback.php'; endif; ?>

<div class="row g-4 dts-admin-account-layout">
    <div class="col-lg-4">
        <div class="app-card p-4">
            <div class="text-muted small text-uppercase fw-semibold">Account</div>
            <div class="mt-3">
                <div class="fw-bold fs-5"><?php echo htmlspecialchars($fullName); ?></div>
                <div class="text-muted mt-1"><?php echo htmlspecialchars($user->email ?? '-'); ?></div>
            </div>
            <div class="border-top mt-4 pt-4">
                <div class="text-muted small">ID Number</div>
                <div class="fw-semibold"><?php echo htmlspecialchars($user->id_number ?? ''); ?></div>
            </div>
            <div class="mt-3">
                <div class="text-muted small">Department</div>
                <div class="fw-semibold"><?php echo htmlspecialchars($user->department_name ?? 'Unassigned'); ?></div>
            </div>
            <div class="mt-3">
                <div class="text-muted small">Role</div>
                <div class="fw-semibold"><?php echo htmlspecialchars($roleLabel); ?></div>
            </div>
            <div class="mt-3">
                <div class="text-muted small">Status</div>
                <?php $uiStatus=['label'=>ucfirst($user->status ?? 'inactive'),'tone'=>($user->status ?? '') === 'active' ? 'success' : 'neutral']; require APPROOT.'/views/components/status.php'; ?>
            </div>
        </div>
<?php if (!empty($user->mfa_enabled)): ?>
<div class="app-card p-4 mt-3 dts-admin-recovery">
    <h2 class="dts-section-title">MFA recovery</h2>
    <p class="text-muted">Reset only after verifying the user's identity through an approved offline process.</p>
    <form method="POST" action="<?php echo URLROOT; ?>/users/resetMfa/<?php echo (int) $user->id; ?>" onsubmit="return confirm('Reset MFA for this user?');">
        <?php echo csrfInput(); ?>
        <?php echo adminActionInputs('mfa_reset',(int)$user->id,true); ?>
        <button class="btn btn-outline-danger" type="submit">Reset MFA enrollment</button>
    </form>
</div>
<?php endif; ?>
    </div>

    <div class="col-lg-8" id="admin-account-controls">
        <div class="app-card p-4 p-lg-5">
            <h2 class="dts-section-title">Change Password</h2>
            <form action="<?php echo URLROOT; ?>/users/updateUserPassword/<?php echo (int) $user->id; ?>" method="POST">
                <?php echo adminActionInputs('password',(int)$user->id,true); ?>
                <?php echo csrfInput(); ?>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="user-new-password">New Password</label>
                        <input type="password" id="user-new-password" name="new_password" class="form-control" minlength="6" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="user-confirm-password">Confirm Password</label>
                        <input type="password" id="user-confirm-password" name="confirm_password" class="form-control" minlength="6" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4">Update Password</button>
            </form>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-md-6">
                <div class="app-card p-4 h-100">
                    <h2 class="dts-section-title">Change Role</h2>
                    <form action="<?php echo URLROOT; ?>/users/updateRole/<?php echo (int) $user->id; ?>" method="POST" onsubmit="return confirm('Change role for <?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>? Personal history remains attached to the user; manager access follows the selected role and office.');">
                        <?php echo csrfInput(); ?>
                        <label class="form-label fw-semibold" for="user-role">Role</label>
                        <?php echo adminActionInputs('role',(int)$user->id); ?>
                        <select id="user-role" name="role" class="form-select" required>
                            <?php foreach (($data['roles'] ?? []) as $roleValue => $roleName): ?>
                                <option value="<?php echo htmlspecialchars($roleValue); ?>" <?php echo (string) $user->role === (string) $roleValue ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($roleName); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label class="form-label fw-semibold mt-3" for="user-role-reason">Reason</label>
                        <textarea id="user-role-reason" name="reason" class="form-control" rows="2" placeholder="Optional audit note"></textarea>
                        <button type="submit" class="btn btn-outline-primary mt-3">Save Role</button>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="app-card p-4 h-100">
                    <h2 class="dts-section-title">Change Status</h2>
                    <form action="<?php echo URLROOT; ?>/users/updateStatus/<?php echo (int) $user->id; ?>" method="POST">
                        <?php if (!empty($data['registration_review'])): ?>
                            <p>Registration review: <?php echo htmlspecialchars(ucfirst($data['registration_review']['decision'])); ?>. Verify employee eligibility independently before activation. Selecting inactive rejects or suspends the account.</p>
                            <?php if (!empty($data['registration_review']['reason'])): ?><p>Last review note: <?php echo htmlspecialchars($data['registration_review']['reason']); ?></p><?php endif; ?>
                            <label for="registration_review_reason">Verification or rejection note</label>
                            <textarea id="registration_review_reason" name="reason" class="form-control" rows="2" minlength="10" maxlength="500" required placeholder="Record the verification reference or reason; omit passwords and invitation codes."></textarea>
                        <?php endif; ?>
                        <?php echo csrfInput(); ?>
                        <label class="form-label fw-semibold" for="user-status">Status</label>
                        <?php echo adminActionInputs('status',(int)$user->id); ?>
                        <select id="user-status" name="status" class="form-select" required>
                            <option value="active" <?php echo ($user->status ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($user->status ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                        <button type="submit" class="btn btn-outline-primary mt-3">Save Status</button>
                    </form>
                </div>
            </div>

            <div class="col-12">
                <div class="app-card p-4">
                    <h2 class="dts-section-title">Change Department</h2>
                    <form action="<?php echo URLROOT; ?>/users/updateDepartment/<?php echo (int) $user->id; ?>" method="POST" onsubmit="return confirm('Change office for <?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>? Personal history remains attached to the user; manager access follows the selected role and office.');">
                        <?php echo csrfInput(); ?>
                        <label class="form-label fw-semibold" for="user-department-id">Department</label>
                        <?php echo adminActionInputs('department',(int)$user->id); ?>
                        <select id="user-department-id" name="department_id" class="form-select" required>
                            <option value="">Select department</option>
                            <?php foreach (($data['departments'] ?? []) as $department): ?>
                                <?php $officeLevel = ucfirst((string) ($department['office_level'] ?? 'department')); ?>
                                <option value="<?php echo (int) $department['id']; ?>" <?php echo (int) ($user->department_id ?? 0) === (int) $department['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($department['division_name'] . ' (' . $officeLevel . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <label class="form-label fw-semibold mt-3" for="user-office-reason">Reason</label>
                        <textarea id="user-office-reason" name="reason" class="form-control" rows="2" placeholder="Optional audit note"></textarea>
                        <button type="submit" class="btn btn-outline-primary mt-3">Save Department</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="app-card p-4 mt-4" id="admin-access-history" tabindex="-1">
    <h2 class="dts-section-title">Role and Office Change History</h2>
    <?php if (empty($data['access_history'])): ?>
        <div class="text-muted">No role or office changes recorded yet.</div>
    <?php else: ?>
        <div class="table-responsive" tabindex="0" role="region" aria-label="Records; scroll to view all columns">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Role</th>
                        <th>Office</th>
                        <th>Changed By</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['access_history'] as $history): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($history->created_at ?? ''); ?></td>
                            <td><?php echo htmlspecialchars(($data['roles'][$history->old_role] ?? ucfirst((string) $history->old_role)) . ' to ' . ($data['roles'][$history->new_role] ?? ucfirst((string) $history->new_role))); ?></td>
                            <td><?php echo htmlspecialchars(($history->old_department_name ?? 'Unassigned') . ' to ' . ($history->new_department_name ?? 'Unassigned')); ?></td>
                            <td><?php echo htmlspecialchars($history->changed_by_name ?? 'System'); ?></td>
                            <td><?php echo htmlspecialchars($history->reason ?? ''); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

</div>
<?php require_once APPROOT . '/views/layout/footer.php'; ?>
