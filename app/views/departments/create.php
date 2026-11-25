<?php $dtsModule = 'administration'; require_once APPROOT . '/views/layout/header.php'; ?>
<?php
$form = $data['department_form'];
$fieldClass = function ($field) use ($form) { return isset($form['errors'][$field]) ? ' is-invalid' : ''; };
?>

<?php $uiHeader=['title'=>'Add Department','description'=>'Create a department and its primary office or unit.','breadcrumbs'=>[['label'=>'Department Management','url'=>URLROOT.'/departments'],['label'=>'Add Department']],'actions'=>[['label'=>'Back to Departments','url'=>URLROOT.'/departments']]]; require APPROOT.'/views/components/page_header.php'; ?>
<div class="dts-administration dts-admin-offices">


<div class="dts-section dts-admin-create">
    <form data-dts-form data-dts-unsaved method="POST" action="<?php echo URLROOT; ?>/departments/store">
        <?php echo csrfInput(); $adminFeedbackForm=$form; $adminFeedbackPrefix=''; require APPROOT.'/views/departments/_feedback.php'; ?>
        <h2 class="dts-section-title"><span class="dts-admin-step">01</span> Department information</h2>
        <p class="form-text">All fields are required.</p>
        <div class="row g-3">
            <div class="col-lg-6">
                <label class="form-label fw-semibold" for="department_name">Department</label>
                <input id="department_name" name="department_name" type="text" maxlength="150" class="form-control<?php echo $fieldClass('department_name'); ?>" value="<?php echo htmlspecialchars($form['values']['department_name'] ?? ''); ?>" required autofocus>
                <?php if (isset($form['errors']['department_name'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($form['errors']['department_name']); ?></div><?php endif; ?>
            </div>
            <div class="col-lg-6">
                <label class="form-label fw-semibold" for="division_name">Primary Office / Unit</label>
                <input id="division_name" name="division_name" type="text" maxlength="150" class="form-control<?php echo $fieldClass('division_name'); ?>" value="<?php echo htmlspecialchars($form['values']['division_name'] ?? ''); ?>" required>
                <?php if (isset($form['errors']['division_name'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($form['errors']['division_name']); ?></div><?php endif; ?>
                <div class="form-text">This is the department's main receiving office. Divisions can be added afterward.</div>
            </div>
            <div class="col-lg-4">
                <label class="form-label fw-semibold" for="code">Code</label>
                <input id="code" name="code" type="text" maxlength="50" class="form-control text-uppercase<?php echo $fieldClass('code'); ?>" value="<?php echo htmlspecialchars($form['values']['code'] ?? ''); ?>" required>
                <?php if (isset($form['errors']['code'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($form['errors']['code']); ?></div><?php endif; ?>
            </div>
            <div class="col-lg-8">
                <label class="form-label fw-semibold" for="email">Email</label>
                <input id="email" name="email" type="email" maxlength="150" class="form-control<?php echo $fieldClass('email'); ?>" value="<?php echo htmlspecialchars($form['values']['email'] ?? ''); ?>" required>
                <?php if (isset($form['errors']['email'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($form['errors']['email']); ?></div><?php endif; ?>
            </div>
        </div>
        <div class="dts-form-actions">
            <button class="btn btn-primary" type="submit">Add Department</button>
            <a href="<?php echo URLROOT; ?>/departments" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

</div>
<?php require_once APPROOT . '/views/layout/footer.php'; ?>
