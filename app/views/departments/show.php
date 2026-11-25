<?php $dtsModule = 'administration'; require_once APPROOT . '/views/layout/header.php'; ?>
<?php
$department = $data['department'];
$edit = $data['department_form'];
$add = $data['division_form'];
$unitsByDivision = $data['units_by_division'] ?? [];
$unitForms = $data['unit_forms'] ?? [];
$fieldClass = function ($errors, $field) { return isset($errors[$field]) ? ' is-invalid' : ''; };
?>

<?php $uiHeader=['title'=>$department['department_name'],'description'=>'Department details, divisions and units.','breadcrumbs'=>[['label'=>'Department Management','url'=>URLROOT.'/departments'],['label'=>$department['department_name']]],'actions'=>[['label'=>'Divisions','url'=>'#admin-divisions'],['label'=>'Back to Departments','url'=>URLROOT.'/departments']]]; require APPROOT.'/views/components/page_header.php'; ?>
<div class="dts-administration dts-admin-offices">



<div class="dts-section">
    <h2 class="dts-section-title">Edit Department</h2>
    <form data-dts-form method="POST" action="<?php echo URLROOT; ?>/departments/update/<?php echo (int) $department['id']; ?>">
        <?php echo csrfInput(); $adminFeedbackForm=$edit; $adminFeedbackPrefix='department_'; require APPROOT.'/views/departments/_feedback.php'; ?>
        <div class="row g-3">
            <?php foreach ([
                'department_name' => 'Department', 'division_name' => 'Primary Office / Unit',
                'code' => 'Code', 'email' => 'Email'
            ] as $field => $label): ?>
                <div class="<?php echo in_array($field, ['department_name', 'division_name'], true) ? 'col-lg-6' : 'col-lg-3'; ?>">
                    <label class="form-label fw-semibold" for="department_<?php echo $field; ?>"><?php echo $label; ?></label>
                    <input id="department_<?php echo $field; ?>" name="<?php echo $field; ?>" type="<?php echo $field === 'email' ? 'email' : 'text'; ?>" class="form-control<?php echo $fieldClass($edit['errors'], $field); ?>" value="<?php echo htmlspecialchars($edit['values'][$field] ?? ''); ?>" required>
                    <?php if (isset($edit['errors'][$field])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($edit['errors'][$field]); ?></div><?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="btn btn-primary mt-3" type="submit">Save Department</button>
    </form>
</div>

<div class="dts-section">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="dts-section-title" id="admin-divisions">Divisions</h2>
        <span class="badge-soft"><?php echo count($data['divisions']); ?> division(s)</span>
    </div>
    <div class="table-responsive" tabindex="0" role="region" aria-label="Records; scroll to view all columns">
        <table class="table table-modern align-middle mb-0 dts-admin-office-table" data-client-pagination="true">
            <thead><tr><th>Division</th><th>Code</th><th>Email</th><th>Units</th><th class="text-end">Action</th></tr></thead>
            <tbody>
            <?php if ($data['divisions']): foreach ($data['divisions'] as $division): ?>
                <?php $divisionFormId = 'division_form_' . (int) $division['id']; ?>
                <tr>
                    <td><input class="form-control" form="<?php echo $divisionFormId; ?>" name="division_name" aria-label="Division name: <?php echo htmlspecialchars($division['division_name'], ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($division['division_name']); ?>" required></td>
                    <td><input class="form-control" form="<?php echo $divisionFormId; ?>" name="code" aria-label="Division code: <?php echo htmlspecialchars($division['division_name'], ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($division['code']); ?>" required></td>
                    <td><input class="form-control" form="<?php echo $divisionFormId; ?>" type="email" name="email" aria-label="Division email: <?php echo htmlspecialchars($division['division_name'], ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($division['email']); ?>" required></td>
                    <td><span class="badge-soft"><?php echo count($unitsByDivision[(int) $division['id']] ?? []); ?> unit(s)</span></td>
                    <td class="text-end">
                        <form data-dts-form id="<?php echo $divisionFormId; ?>" method="POST" action="<?php echo URLROOT; ?>/departments/updateDivision/<?php echo (int) $division['id']; ?>">
                            <?php echo csrfInput(); ?>
                            <input type="hidden" name="parent_id" value="<?php echo (int) $department['id']; ?>">
                            <button class="btn btn-sm btn-outline-primary" type="submit">Save</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No divisions have been added.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php foreach ($data['divisions'] as $division): ?>
    <?php
    $divisionId = (int) $division['id'];
    $unitAdd = $unitForms[$divisionId] ?? ['values' => [], 'errors' => [], 'message' => ''];
    $units = $unitsByDivision[$divisionId] ?? [];
    ?>
    <div class="dts-section">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="dts-section-title">Units</h2>
                <div class="fw-bold"><?php echo htmlspecialchars($division['division_name']); ?></div>
            </div>
            <span class="badge-soft"><?php echo count($units); ?> unit(s)</span>
        </div>



        <div class="table-responsive mb-3" tabindex="0" role="region" aria-label="Units; scroll to view all columns">
            <table class="table table-modern align-middle mb-0 dts-admin-office-table">
                <thead><tr><th>Unit</th><th>Code</th><th>Email</th><th>Release</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                    <?php if ($units): foreach ($units as $unit): ?>
                        <?php $unitFormId = 'unit_form_' . (int) $unit['id']; ?>
                        <tr>
                            <td><input class="form-control" form="<?php echo $unitFormId; ?>" name="division_name" aria-label="Unit name: <?php echo htmlspecialchars($unit['division_name'], ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($unit['division_name']); ?>" required></td>
                            <td><input class="form-control" form="<?php echo $unitFormId; ?>" name="code" aria-label="Unit code: <?php echo htmlspecialchars($unit['division_name'], ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($unit['code']); ?>" required></td>
                            <td><input class="form-control" form="<?php echo $unitFormId; ?>" type="email" name="email" aria-label="Unit email: <?php echo htmlspecialchars($unit['division_name'], ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($unit['email']); ?>" required></td>
                            <td><?php $uiStatus=['label'=>'Disabled','tone'=>'error']; require APPROOT.'/views/components/status.php'; ?></td>
                            <td class="text-end">
                                <form data-dts-form id="<?php echo $unitFormId; ?>" method="POST" action="<?php echo URLROOT; ?>/departments/updateUnit/<?php echo (int) $unit['id']; ?>">
                                    <?php echo csrfInput(); ?>
                                    <input type="hidden" name="division_id" value="<?php echo $divisionId; ?>">
                                    <button class="btn btn-sm btn-outline-primary" type="submit">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No units have been added.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <form data-dts-form method="POST" action="<?php echo URLROOT; ?>/departments/addUnit/<?php echo $divisionId; ?>">
            <?php echo csrfInput(); $adminFeedbackForm=$unitAdd; $adminFeedbackPrefix='new_unit_'.$divisionId.'_'; require APPROOT.'/views/departments/_feedback.php'; ?>
            <div class="row g-3 align-items-end">
                <?php foreach (['division_name' => 'Unit', 'code' => 'Code', 'email' => 'Email'] as $field => $label): ?>
                    <div class="<?php echo $field === 'division_name' ? 'col-lg-5' : ($field === 'code' ? 'col-lg-2' : 'col-lg-3'); ?>">
                        <label class="form-label fw-semibold" for="new_unit_<?php echo $divisionId . '_' . $field; ?>"><?php echo $label; ?></label>
                        <input id="new_unit_<?php echo $divisionId . '_' . $field; ?>" name="<?php echo $field; ?>" type="<?php echo $field === 'email' ? 'email' : 'text'; ?>" class="form-control<?php echo $fieldClass($unitAdd['errors'] ?? [], $field); ?>" value="<?php echo htmlspecialchars($unitAdd['values'][$field] ?? ''); ?>" required>
                        <?php if (isset($unitAdd['errors'][$field])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($unitAdd['errors'][$field]); ?></div><?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <div class="col-lg-2"><button class="btn btn-primary w-100" type="submit">Add Unit</button></div>
            </div>
        </form>
    </div>
<?php endforeach; ?>

<div class="dts-section">
    <h2 class="dts-section-title">Add Division</h2>
    <form data-dts-form method="POST" action="<?php echo URLROOT; ?>/departments/addDivision/<?php echo (int) $department['id']; ?>">
        <?php echo csrfInput(); $adminFeedbackForm=$add; $adminFeedbackPrefix='new_'; require APPROOT.'/views/departments/_feedback.php'; ?>
        <div class="row g-3 align-items-end">
            <?php foreach (['division_name' => 'Division', 'code' => 'Code', 'email' => 'Email'] as $field => $label): ?>
                <div class="<?php echo $field === 'division_name' ? 'col-lg-5' : ($field === 'code' ? 'col-lg-2' : 'col-lg-3'); ?>">
                    <label class="form-label fw-semibold" for="new_<?php echo $field; ?>"><?php echo $label; ?></label>
                    <input id="new_<?php echo $field; ?>" name="<?php echo $field; ?>" type="<?php echo $field === 'email' ? 'email' : 'text'; ?>" class="form-control<?php echo $fieldClass($add['errors'], $field); ?>" value="<?php echo htmlspecialchars($add['values'][$field] ?? ''); ?>" required>
                    <?php if (isset($add['errors'][$field])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($add['errors'][$field]); ?></div><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="col-lg-2"><button class="btn btn-primary w-100" type="submit">Add Division</button></div>
        </div>
    </form>
</div>

</div>
<?php require_once APPROOT . '/views/layout/footer.php'; ?>
