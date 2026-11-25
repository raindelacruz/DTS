<?php $dtsModule = 'action-slips'; require_once APPROOT . '/views/layout/header.php'; ?>

<?php
$values = $data['values'] ?? [];
$errors = $data['errors'] ?? [];
$isParentDepartment = !empty($data['is_parent_department']);
$isStaffDraft = !empty($data['is_staff_draft']);
$selectedStaffIds = array_map('intval', (array) ($values['assigned_staff_ids'] ?? []));
if (empty($selectedStaffIds) && !empty($values['assigned_staff_id'])) {
    $selectedStaffIds = [(int) $values['assigned_staff_id']];
}
?>

<?php
$uiHeader=['title'=>$isStaffDraft ? 'Draft Action Slip' : 'New Action Slip','description'=>$data['next_slip_number'] ?? '', 'breadcrumbs'=>[['label'=>'Department Action Slip','url'=>URLROOT.'/actionSlips'],['label'=>'Create']],'actions'=>[['label'=>'Back','url'=>URLROOT.'/actionSlips']]];
require APPROOT.'/views/components/page_header.php';
?>
<div class="das-create" data-das-upload-limit="<?php echo (int) MAX_ATTACHMENT_SIZE_BYTES; ?>">
    <form action="<?php echo URLROOT; ?>/actionSlips/store" data-dts-form method="POST" enctype="multipart/form-data" class="row g-3" data-dts-unsaved data-current-department="<?php echo (int) ($_SESSION['department_id'] ?? 0); ?>">
        <?php echo csrfInput(); ?>
        <?php if (!empty($errors) || !empty($data['message'])):
            $errorLinks=[];
            $visibleFields=$isStaffDraft ? ['title','date_received','attachment'] : ['title','date_received','deadline','required_action','receiving_level','receiving_department_id','receiving_division_id','attachment'];
            foreach($errors as $field=>$message) $errorLinks[]=['field'=>$field==='assigned_staff_id' && !$isStaffDraft ? 'staff_search' : (in_array($field,$visibleFields,true) ? $field : ''),'message'=>$message];
            $uiFeedback=['type'=>'error','title'=>$data['message'] ?? 'Please correct the highlighted fields.','errors'=>$errorLinks,'focus'=>true];
            require APPROOT.'/views/components/feedback.php';
        endif; ?>
        <div class="col-12"><section class="dts-section" aria-labelledby="das-information">
        <h2 class="dts-section-title" id="das-information"><span class="dts-step">01</span> Action slip information</h2>
        <p class="form-text">Fields marked * are required.</p><div class="row g-3">

        <div class="col-lg-6">
            <label class="form-label fw-semibold" for="action_slip_tracking_number">Tracking Number</label>
            <input id="action_slip_tracking_number" type="text" class="form-control" value="<?php echo htmlspecialchars($data['next_slip_number'] ?? ''); ?>" readonly>
        </div>
        <div class="col-lg-6">
            <label for="title" class="form-label fw-semibold">Title</label>
            <input type="text" id="title" name="title" class="form-control <?php echo isset($errors['title']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($values['title'] ?? ''); ?>" maxlength="255" required>
            <?php if (isset($errors['title'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['title']); ?></div><?php endif; ?>
        </div>
        <div class="col-lg-3 col-md-6">
            <label for="date_received" class="form-label fw-semibold">Date of Action Slip</label>
            <input type="date" id="date_received" name="date_received" class="form-control <?php echo isset($errors['date_received']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($values['date_received'] ?? date('Y-m-d')); ?>" required>
            <?php if (isset($errors['date_received'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['date_received']); ?></div><?php endif; ?>
        </div>
        <?php if (!$isStaffDraft): ?>
        <div class="col-lg-3 col-md-6 d-flex align-items-end">
            <div class="form-check mb-2">
                <input type="checkbox" id="urgent" name="urgent" value="1" class="form-check-input" <?php echo !empty($values['urgent']) ? 'checked' : ''; ?>>
                <label for="urgent" class="form-check-label fw-semibold">Urgent</label>
            </div>
        </div>
        <?php endif; ?>

        <?php if (!$isStaffDraft): ?>
        <div class="col-lg-4 col-md-6">
            <label for="deadline" class="form-label fw-semibold">Deadline</label>
            <input type="date" id="deadline" name="deadline" class="form-control <?php echo isset($errors['deadline']) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($values['deadline'] ?? ''); ?>">
            <?php if (isset($errors['deadline'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['deadline']); ?></div><?php endif; ?>
        </div>
        <div class="col-lg-4 col-md-6">
            <label for="required_action" class="form-label fw-semibold">Action</label>
            <select id="required_action" name="required_action" class="form-select <?php echo isset($errors['required_action']) ? 'is-invalid' : ''; ?>" required>
                <option value="">Select action</option>
                <?php foreach (($data['action_options'] ?? []) as $option): ?>
                    <option value="<?php echo htmlspecialchars($option); ?>" <?php echo (($values['required_action'] ?? '') === $option) ? 'selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['required_action'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['required_action']); ?></div><?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="col-lg-4">
            <label for="attachment" class="form-label fw-semibold">Attachment</label>
            <input type="file" id="attachment" name="attachment" class="form-control <?php echo isset($errors['attachment']) ? 'is-invalid' : ''; ?>" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx,.xls,.xlsx" <?php echo $isStaffDraft ? 'required' : ''; ?>>
            <?php if (isset($errors['attachment'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['attachment']); ?></div><?php endif; ?>
        </div>
        </div></section></div>
        <?php if (!$isStaffDraft): ?>
        <div class="col-12"><section class="dts-section" aria-labelledby="das-routing">
        <h2 class="dts-section-title" id="das-routing"><span class="dts-step">02</span> Routing and instructions</h2>
        <div class="row g-3">
        <div class="col-12">
            <label for="remarks" class="form-label fw-semibold">Instruction</label>
            <textarea id="remarks" name="remarks" rows="3" class="form-control"><?php echo htmlspecialchars($values['remarks'] ?? ''); ?></textarea>
        </div>



        <div class="col-lg-4 col-md-6">
            <label for="receiving_level" class="form-label fw-semibold">Release To</label>
            <select id="receiving_level" name="receiving_level" class="form-select <?php echo isset($errors['receiving_level']) ? 'is-invalid' : ''; ?>">
                <?php if (($_SESSION['role'] ?? '') === 'manager' && $isParentDepartment): ?>
                    <option value="Department" <?php echo (($values['receiving_level'] ?? 'Department') === 'Department') ? 'selected' : ''; ?>>Department</option>
                    <option value="Division" <?php echo (($values['receiving_level'] ?? '') === 'Division') ? 'selected' : ''; ?>>Division</option>
                    <option value="Staff" <?php echo (($values['receiving_level'] ?? '') === 'Staff') ? 'selected' : ''; ?>>Staff</option>
                <?php else: ?>
                    <option value="Staff" selected>Staff</option>
                <?php endif; ?>
            </select>
            <?php if (isset($errors['receiving_level'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['receiving_level']); ?></div><?php endif; ?>
        </div>

        <div class="col-lg-4 col-md-6" data-department-wrap>
            <label for="receiving_department_id" class="form-label fw-semibold">Target Department</label>
            <select id="receiving_department_id" name="receiving_department_id" class="form-select <?php echo isset($errors['receiving_department_id']) ? 'is-invalid' : ''; ?>">
                <option value="">Select department</option>
                <?php foreach (($data['departments'] ?? []) as $department): ?>
                    <?php if ((int) $department['id'] === (int) ($_SESSION['department_id'] ?? 0)) { continue; } ?>
                    <option value="<?php echo (int) $department['id']; ?>" <?php echo ((int) ($values['receiving_department_id'] ?? 0) === (int) $department['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($department['division_name']); ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['receiving_department_id'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['receiving_department_id']); ?></div><?php endif; ?>
        </div>

        <div class="col-lg-4 col-md-6" data-division-wrap>
            <label for="receiving_division_id" class="form-label fw-semibold">Target Division</label>
            <select id="receiving_division_id" name="receiving_division_id" class="form-select <?php echo isset($errors['receiving_division_id']) ? 'is-invalid' : ''; ?>">
                <option value="">Select division</option>
                <?php foreach (($data['divisions'] ?? []) as $division): ?>
                    <option value="<?php echo (int) $division['id']; ?>" data-parent="<?php echo (int) $division['parent_id']; ?>" <?php echo ((int) ($values['receiving_division_id'] ?? 0) === (int) $division['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($division['division_name']); ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['receiving_division_id'])): ?><div class="invalid-feedback"><?php echo htmlspecialchars($errors['receiving_division_id']); ?></div><?php endif; ?>
        </div>

        <div class="col-lg-4 col-md-6" data-staff-wrap>
            <label for="staff_search" class="form-label fw-semibold">Target Staff</label>
            <div class="staff-picker <?php echo isset($errors['assigned_staff_id']) ? 'is-invalid' : ''; ?>" data-staff-picker>
                <input type="search" id="staff_search" class="form-control staff-picker-search" placeholder="Search staff" autocomplete="off" data-staff-search>
                <div class="staff-picker-list" data-staff-list>
                    <?php foreach (($data['division_staff'] ?? []) as $staff): ?>
                        <?php
                            $name = trim(($staff['firstname'] ?? '') . ' ' . (!empty($staff['middle_initial']) ? $staff['middle_initial'] . '. ' : '') . ($staff['lastname'] ?? ''));
                            $departmentName = trim($staff['department_name'] ?? '');
                            $staffId = (int) $staff['id'];
                        ?>
                        <label class="staff-picker-option" data-staff-option data-staff-name="<?php echo htmlspecialchars(strtolower($name . ' ' . $departmentName)); ?>">
                            <input type="checkbox" name="assigned_staff_ids[]" value="<?php echo $staffId; ?>" class="form-check-input m-0" <?php echo in_array($staffId, $selectedStaffIds, true) ? 'checked' : ''; ?>>
                            <span><?php echo htmlspecialchars($name); ?></span>
                        </label>
                    <?php endforeach; ?>
                    <div class="staff-picker-empty" data-staff-empty>No staff found.</div>
                </div>
                <div class="staff-picker-count" data-staff-count></div>
            </div>
            <div class="invalid-feedback <?php echo isset($errors['assigned_staff_id']) ? 'd-block' : ''; ?>" data-staff-error><?php echo htmlspecialchars($errors['assigned_staff_id'] ?? 'Select at least one staff member.'); ?></div>
        </div>
        </div></section></div>
        <?php else: ?>
            <input type="hidden" name="receiving_level" value="Department">
            <input type="hidden" name="required_action" value="">
        <?php endif; ?>

        <div class="col-12 dts-form-actions">
            <a href="<?php echo URLROOT; ?>/actionSlips" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary"><?php echo $isStaffDraft ? 'Create Draft' : 'Create Action Slip'; ?></button>
        </div>
    </form>
</div>


<?php require_once APPROOT . '/views/layout/footer.php'; ?>
