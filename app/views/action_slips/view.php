<?php $dtsModule = 'action-slips'; require_once APPROOT . '/views/layout/header.php'; ?>

<?php
$slip = $data['slip'] ?? [];
$actions = $data['actions'] ?? [];
$releasedToLabel = $data['released_to_label'] ?? ($slip['current_unit_name'] ?: ($slip['current_division_name'] ?: ($slip['current_department_name'] ?? '-')));
$releasedToSubtext = $data['released_to_subtext'] ?? ($slip['assigned_staff_name'] ?? '');
$currentDepartmentIdForSlip = (int) (($slip['current_department_id'] ?? 0) ?: ($slip['receiving_department_id'] ?? 0));
$currentDivisionIdForSlip = (int) ($slip['current_division_id'] ?? 0);
$currentUnitIdForSlip = (int) ($slip['current_unit_id'] ?? 0);
$isDivisionDraftManager = !empty($actions['finalize_draft'])
    && (($_SESSION['role'] ?? '') === 'manager')
    && $currentDivisionIdForSlip > 0
    && (int) ($_SESSION['department_id'] ?? 0) === $currentDivisionIdForSlip;
$isDepartmentDraftManager = !empty($actions['finalize_draft'])
    && (($_SESSION['role'] ?? '') === 'manager')
    && $currentDivisionIdForSlip === 0
    && (int) ($_SESSION['department_id'] ?? 0) === $currentDepartmentIdForSlip;
$canDraftForwardToStaff = $isDivisionDraftManager || $isDepartmentDraftManager;

?>

<?php
$uiHeader=['title'=>$slip['title'] ?: ($slip['slip_number'] ?? 'Action Slip Details'),'description'=>$slip['slip_number'] ?? '', 'breadcrumbs'=>[['label'=>'Department Action Slip','url'=>URLROOT.'/actionSlips'],['label'=>$slip['slip_number'] ?? 'Details']],'actions'=>[['label'=>'Actions','url'=>'#das-actions'],['label'=>'Back to List','url'=>URLROOT.'/actionSlips']]];
require APPROOT.'/views/components/page_header.php';
?>
<div class="das-detail" data-das-upload-limit="<?php echo (int) MAX_ATTACHMENT_SIZE_BYTES; ?>">
            <?php if (!empty($slip['parent_slip_id']) && !empty($slip['parent_slip_number'])): ?>
                <span class="mx-1">-</span>
                <span>Child assignment of </span>
                <a href="<?php echo URLROOT; ?>/actionSlips/show/<?php echo (int) $slip['parent_slip_id']; ?>"><?php echo htmlspecialchars($slip['parent_slip_number']); ?></a>
            <?php endif; ?>
<div class="row g-4 mb-4 action-slip-main-row">
    <div class="col-lg-8">
        <div class="app-card p-4 h-100 action-slip-info-card">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-4 action-slip-info-head">
                <div>
                    <div class="text-muted small text-uppercase fw-semibold">Action</div>
                    <div class="fs-4 fw-bold"><?php echo htmlspecialchars($slip['required_action'] ?? ''); ?></div>
                </div>
                <?php $status=$slip['status'] ?? ''; require APPROOT.'/views/action_slips/_status.php'; ?>
            </div>
            <div class="row g-3 action-slip-detail-grid">
                <div class="col-12 action-slip-detail-item action-slip-detail-wide"><div class="action-slip-detail-tile"><div class="text-muted small text-uppercase fw-semibold">Pending Action By</div><div class="fw-bold mt-2 text-break"><?php echo htmlspecialchars($slip['pending_action_by'] ?? 'Responsible person unavailable', ENT_QUOTES, 'UTF-8'); ?></div></div></div>
                <div class="col-md-6 action-slip-detail-item action-slip-detail-wide"><div class="h-100 action-slip-detail-tile"><div class="text-muted small text-uppercase fw-semibold">Title</div><div class="fw-bold mt-2"><?php echo htmlspecialchars($slip['title'] ?: ($slip['slip_number'] ?? '')); ?></div></div></div>
                <div class="col-md-3 action-slip-detail-item"><div class="h-100 action-slip-detail-tile"><div class="text-muted small text-uppercase fw-semibold">Tracking Number</div><div class="fw-bold mt-2"><?php echo htmlspecialchars($slip['slip_number'] ?? ''); ?></div></div></div>
                <div class="col-md-3 action-slip-detail-item"><div class="h-100 action-slip-detail-tile"><div class="text-muted small text-uppercase fw-semibold">Date of Action Slip</div><div class="fw-bold mt-2"><?php echo !empty($slip['date_received']) ? htmlspecialchars(date('M d, Y', strtotime($slip['date_received']))) : '-'; ?></div></div></div>
                <?php if (!empty($slip['parent_slip_id']) && !empty($slip['parent_slip_number'])): ?>
                    <div class="col-md-3 action-slip-detail-item">
                        <div class="h-100 action-slip-detail-tile">
                            <div class="text-muted small text-uppercase fw-semibold">Original Slip</div>
                            <div class="fw-bold mt-2"><a href="<?php echo URLROOT; ?>/actionSlips/show/<?php echo (int) $slip['parent_slip_id']; ?>"><?php echo htmlspecialchars($slip['parent_slip_number']); ?></a></div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="col-md-3 action-slip-detail-item"><div class="h-100 action-slip-detail-tile"><div class="text-muted small text-uppercase fw-semibold">Deadline</div><div class="fw-bold mt-2"><?php echo !empty($slip['deadline']) ? htmlspecialchars(date('M d, Y', strtotime($slip['deadline']))) : '-'; ?></div></div></div>
                <div class="col-md-3 action-slip-detail-item"><div class="h-100 action-slip-detail-tile"><div class="text-muted small text-uppercase fw-semibold">Urgent</div><div class="fw-bold mt-2"><?php echo !empty($slip['urgent']) ? 'Yes' : 'No'; ?></div></div></div>
                <div class="col-md-6 action-slip-detail-item action-slip-detail-wide"><div class="h-100 action-slip-detail-tile"><div class="text-muted small text-uppercase fw-semibold">Released To</div><div class="fw-bold mt-2"><?php echo htmlspecialchars($releasedToLabel); ?><?php echo !empty($releasedToSubtext) ? '<div class="small text-muted mt-1">' . htmlspecialchars($releasedToSubtext) . '</div>' : ''; ?></div></div></div>
                <?php if (!empty($slip['remarks'])): ?>
                    <div class="col-12 action-slip-detail-item action-slip-detail-wide">
                        <div class="action-slip-detail-tile">
                            <div class="text-muted small text-uppercase fw-semibold">Instruction</div>
                            <div class="mt-2"><?php echo nl2br(htmlspecialchars($slip['remarks'])); ?></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($slip['attachment'])): ?>
                <div class="mt-4 pt-3 border-top action-slip-attachment-row">
                    <a href="<?php echo URLROOT; ?>/actionSlips/attachment/<?php echo (int) $slip['id']; ?>" target="_blank" class="btn btn-outline-primary">View Attachment</a>
                </div>
            <?php endif; ?>
        </div>
<div class="app-card p-4 mb-4 action-slip-history-card">
    <h2 class="dts-section-title">Action History</h2>
    <?php if (!empty($data['events'])): ?>
        <div class="table-responsive" tabindex="0" role="region" aria-label="Action history; scroll to view all columns">
            <table class="table table-modern align-middle mb-0" data-client-pagination="true">
                <thead><tr><th>Action</th><th>Actor</th><th>Target</th><th>Status</th><th>Date</th><th>Remarks</th></tr></thead>
                <tbody>
                    <?php foreach ($data['events'] as $event): ?>
                        <tr>
                            <td class="fw-semibold"><?php echo htmlspecialchars($event['action']); ?></td>
                            <td><?php echo htmlspecialchars($event['actor_name']); ?><div class="small text-muted"><?php echo htmlspecialchars($event['actor_department_name']); ?></div></td>
                            <td>
                                <?php echo htmlspecialchars($event['to_user_name'] ?: ($event['to_department_name'] ?: '-')); ?>
                                <?php if (!empty($event['attachment'])): ?>
                                    <div><a href="<?php echo URLROOT; ?>/actionSlips/eventAttachment/<?php echo (int) $event['id']; ?>" target="_blank" class="small">Attachment</a></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($event['new_status'] ?: '-'); ?></td>
                            <td><?php echo htmlspecialchars(date('M d, Y h:i A', strtotime($event['created_at']))); ?></td>
                            <td class="text-muted"><?php echo nl2br(htmlspecialchars($event['remarks'] ?: '-')); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-muted">No action history recorded.</div>
    <?php endif; ?>
</div>
    </div>
    <aside class="col-lg-4 action-slip-actions-col" id="das-actions" aria-labelledby="das-actions-title" tabindex="-1">
        <div class="app-card p-4 h-100 action-slip-actions-card">
            <h2 class="dts-section-title" id="das-actions-title">Actions</h2>
            <div class="d-grid gap-2">
                <?php if (!empty($actions['receive_department'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/receiveDepartment/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST">
                        <?php echo csrfInput(); ?>
                        <button type="submit" class="btn btn-primary w-100">Receive</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['cancel_draft'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/cancelDraft/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST">
                        <?php echo csrfInput(); ?>
                        <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Cancel this draft action slip? This action cannot be undone.');">Cancel Draft</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['finalize_draft'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/finalizeDraft/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" class="app-card p-3" data-das-tone="info" data-draft-finalize-form>
                        <?php echo csrfInput(); ?>
                        <div class="fw-bold mb-2">Finalize Draft</div>
                        <label for="draft_date_received" class="form-label small fw-semibold">Date of Action Slip</label>
                        <input type="date" id="draft_date_received" name="date_received" class="form-control mb-2" value="<?php echo htmlspecialchars($slip['date_received'] ?? ''); ?>" required>
                        <label for="draft_title" class="form-label small fw-semibold">Title</label>
                        <input type="text" id="draft_title" name="title" class="form-control mb-2" value="<?php echo htmlspecialchars($slip['title'] ?: ($slip['slip_number'] ?? '')); ?>" maxlength="255" required>
                        <div class="form-check mb-2">
                            <input type="checkbox" id="draft_urgent" name="urgent" value="1" class="form-check-input" <?php echo !empty($slip['urgent']) ? 'checked' : ''; ?>>
                            <label for="draft_urgent" class="form-check-label fw-semibold">Urgent</label>
                        </div>
                        <label for="draft_required_action" class="form-label small fw-semibold">Action</label>
                        <select id="draft_required_action" name="required_action" class="form-select mb-2" required>
                            <option value="">Select action</option>
                            <?php foreach (($data['action_options'] ?? []) as $option): ?>
                                <option value="<?php echo htmlspecialchars($option); ?>" <?php echo (($slip['required_action'] ?? '') === $option) ? 'selected' : ''; ?>><?php echo htmlspecialchars($option); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="draft_deadline" class="form-label small fw-semibold">Deadline</label>
                        <input type="date" id="draft_deadline" name="deadline" class="form-control mb-2" value="<?php echo htmlspecialchars($slip['deadline'] ?? ''); ?>">
                        <label for="draft_receiving_level" class="form-label small fw-semibold">Forward To</label>
                        <select id="draft_receiving_level" name="receiving_level" class="form-select mb-2" data-draft-level>
                            <?php if ($isDivisionDraftManager): ?>
                                <option value="Staff">Staff</option>
                            <?php else: ?>
                                <option value="Department">Department</option>
                                <option value="Division">Division</option>
                                <option value="Staff">Staff</option>
                            <?php endif; ?>
                        </select>
                        <?php if ($isDivisionDraftManager): ?>
                            <input type="hidden" name="receiving_department_id" value="<?php echo (int) ($slip['current_department_id'] ?? $slip['receiving_department_id'] ?? 0); ?>">
                            <input type="hidden" name="receiving_division_id" value="<?php echo (int) ($_SESSION['department_id'] ?? 0); ?>">
                        <?php endif; ?>
                        <div data-draft-department-wrap>
                            <label id="draft_receiving_department_label" class="form-label small fw-semibold">Target Department</label>
                            <div class="route-multiselect mb-2" data-draft-department-multiselect>
                                <button
                                    type="button"
                                    class="form-select route-multiselect-toggle text-start"
                                    aria-labelledby="draft_receiving_department_label"
                                    aria-expanded="false"
                                    data-route-multiselect-toggle
                                >
                                    <span data-route-multiselect-summary>Select department</span>
                                </button>
                                <div class="route-multiselect-menu d-none" data-route-multiselect-menu>
                                    <input
                                        type="search"
                                        class="form-control route-search-input mb-2"
                                        placeholder="Search departments"
                                        aria-label="Search departments"
                                        data-route-multiselect-search
                                    >
                                    <div class="route-checkbox-group route-multiselect-options" role="group" aria-labelledby="draft_receiving_department_label">
                                        <?php foreach (($data['departments'] ?? []) as $department): ?>
                                            <?php if ((int) $department['id'] === (int) ($_SESSION['department_id'] ?? 0)) { continue; } ?>
                                            <?php $departmentId = (int) $department['id']; ?>
                                            <label class="route-checkbox-item" for="draft_receiving_department_<?php echo $departmentId; ?>" data-route-label="<?php echo htmlspecialchars(strtolower($department['division_name']), ENT_QUOTES, 'UTF-8'); ?>">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    id="draft_receiving_department_<?php echo $departmentId; ?>"
                                                    name="receiving_department_ids[]"
                                                    value="<?php echo $departmentId; ?>"
                                                >
                                                <span><?php echo htmlspecialchars($department['division_name']); ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                        <div class="route-empty-state d-none" data-route-empty>No departments match your search.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div data-draft-division-wrap>
                            <label id="draft_receiving_division_label" class="form-label small fw-semibold">Target Division</label>
                            <div class="route-multiselect mb-2" data-draft-division-multiselect>
                                <button
                                    type="button"
                                    class="form-select route-multiselect-toggle text-start"
                                    aria-labelledby="draft_receiving_division_label"
                                    aria-expanded="false"
                                    data-route-multiselect-toggle
                                >
                                    <span data-route-multiselect-summary>Select division</span>
                                </button>
                                <div class="route-multiselect-menu d-none" data-route-multiselect-menu>
                                    <input
                                        type="search"
                                        class="form-control route-search-input mb-2"
                                        placeholder="Search divisions"
                                        aria-label="Search divisions"
                                        data-route-multiselect-search
                                    >
                                    <div class="route-checkbox-group route-multiselect-options" role="group" aria-labelledby="draft_receiving_division_label">
                                        <?php foreach (($data['child_divisions'] ?? []) as $division): ?>
                                            <?php $divisionId = (int) $division['id']; ?>
                                            <label class="route-checkbox-item" for="draft_receiving_division_<?php echo $divisionId; ?>" data-route-label="<?php echo htmlspecialchars(strtolower($division['division_name']), ENT_QUOTES, 'UTF-8'); ?>">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    id="draft_receiving_division_<?php echo $divisionId; ?>"
                                                    name="receiving_division_ids[]"
                                                    value="<?php echo $divisionId; ?>"
                                                >
                                                <span><?php echo htmlspecialchars($division['division_name']); ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                        <div class="route-empty-state d-none" data-route-empty>No divisions match your search.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php if ($canDraftForwardToStaff): ?>
                            <div data-draft-staff-wrap>
                                <label id="draft_assigned_staff_label" class="form-label small fw-semibold">Target Staff</label>
                                <div class="route-multiselect mb-2" data-draft-staff-multiselect>
                                    <button
                                        type="button"
                                        class="form-select route-multiselect-toggle text-start"
                                        aria-labelledby="draft_assigned_staff_label"
                                        aria-expanded="false"
                                        data-route-multiselect-toggle
                                    >
                                        <span data-route-multiselect-summary>Select staff</span>
                                    </button>
                                    <div class="route-multiselect-menu d-none" data-route-multiselect-menu>
                                        <input
                                            type="search"
                                            class="form-control route-search-input mb-2"
                                            placeholder="Search staff"
                                            aria-label="Search staff"
                                            data-route-multiselect-search
                                        >
                                        <div class="route-checkbox-group route-multiselect-options" role="group" aria-labelledby="draft_assigned_staff_label">
                                            <?php foreach (($data['division_staff'] ?? []) as $staff): ?>
                                                <?php $staffId = (int) $staff['id']; ?>
                                                <?php $staffName = trim(($staff['firstname'] ?? '') . ' ' . (!empty($staff['middle_initial']) ? $staff['middle_initial'] . '. ' : '') . ($staff['lastname'] ?? '')); ?>
                                                <label class="route-checkbox-item" for="draft_assigned_staff_<?php echo $staffId; ?>" data-route-label="<?php echo htmlspecialchars(strtolower($staffName), ENT_QUOTES, 'UTF-8'); ?>">
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        id="draft_assigned_staff_<?php echo $staffId; ?>"
                                                        name="assigned_staff_ids[]"
                                                        value="<?php echo $staffId; ?>"
                                                    >
                                                    <span><?php echo htmlspecialchars($staffName); ?></span>
                                                </label>
                                            <?php endforeach; ?>
                                            <div class="route-empty-state d-none" data-route-empty>No staff match your search.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <label for="draft_remarks" class="form-label small fw-semibold">Instruction</label>
                        <textarea id="draft_remarks" name="remarks" class="form-control mb-2" rows="3" placeholder="Instructions or remarks"><?php echo htmlspecialchars($slip['remarks'] ?? ''); ?></textarea>
                        <button type="submit" class="btn btn-primary w-100">Create and Forward</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['route_department'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/routeDepartment/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" class="app-card p-3" data-das-tone="info">
                        <?php echo csrfInput(); ?>
                        <div class="fw-bold mb-2">Release to Department</div>
                        <select name="target_department_id" class="form-select mb-2" required>
                            <option value="">Select department</option>
                            <?php foreach (($data['departments'] ?? []) as $department): ?>
                                <?php if ((int) $department['id'] === (int) ($slip['current_department_id'] ?? 0)) { continue; } ?>
                                <option value="<?php echo (int) $department['id']; ?>"><?php echo htmlspecialchars($department['division_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <textarea name="remarks" class="form-control mb-2" rows="3" placeholder="Instructions or remarks"></textarea>
                        <button type="submit" class="btn btn-outline-dark w-100">Release to Department</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['delegate_division'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/delegateDivision/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" class="app-card p-3" data-das-tone="info">
                        <?php echo csrfInput(); ?>
                        <div class="fw-bold mb-2">Delegate to Division</div>
                        <select name="division_id" class="form-select mb-2" required>
                            <option value="">Select division</option>
                            <?php foreach (($data['child_divisions'] ?? []) as $division): ?>
                                <option value="<?php echo (int) $division['id']; ?>"><?php echo htmlspecialchars($division['division_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <textarea name="remarks" class="form-control mb-2" rows="3" placeholder="Instructions or remarks"></textarea>
                        <button type="submit" class="btn btn-primary w-100">Delegate to Division</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['receive_division'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/receiveDivision/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST">
                        <?php echo csrfInput(); ?>
                        <button type="submit" class="btn btn-primary w-100">Receive</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['delegate_recipients'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/delegateRecipients/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" class="app-card p-3" data-das-tone="info" data-unit-delegate-form>
                        <?php echo csrfInput(); ?>
                        <div class="fw-bold mb-2">Delegate to Unit Heads and Individuals</div>
                        <p class="small text-muted">Select all intended recipients before delegating. Further delegation will be unavailable while their work is being handled.</p>
                        <label id="delegate_unit_label" class="visually-hidden">Select unit manager</label>
                        <div class="route-multiselect mb-2" data-delegate-unit-multiselect>
                            <button
                                type="button"
                                class="form-select route-multiselect-toggle text-start"
                                aria-labelledby="delegate_unit_label"
                                aria-expanded="false"
                                data-route-multiselect-toggle
                            >
                                <span data-route-multiselect-summary>Select unit manager</span>
                            </button>
                            <div class="route-multiselect-menu d-none" data-route-multiselect-menu>
                                <input
                                    type="search"
                                    class="form-control route-search-input mb-2"
                                    placeholder="Search unit managers"
                                    aria-label="Search unit managers"
                                    data-route-multiselect-search
                                >
                                <div class="route-checkbox-group route-multiselect-options" role="group" aria-labelledby="delegate_unit_label">
                                    <?php foreach (($data['unit_managers'] ?? []) as $manager): ?>
                                        <?php $managerId = (int) $manager['id']; ?>
                                        <?php $managerName = trim(($manager['firstname'] ?? '') . ' ' . (!empty($manager['middle_initial']) ? $manager['middle_initial'] . '. ' : '') . ($manager['lastname'] ?? '')); ?>
                                        <?php $unitName = trim((string) ($manager['unit_name'] ?? 'Unit')); ?>
                                        <label class="route-checkbox-item" for="delegate_unit_<?php echo $managerId; ?>" data-route-label="<?php echo htmlspecialchars(strtolower($unitName . ' ' . $managerName), ENT_QUOTES, 'UTF-8'); ?>">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                id="delegate_unit_<?php echo $managerId; ?>"
                                                name="unit_manager_ids[]"
                                                value="<?php echo $managerId; ?>"
                                            >
                                            <span><?php echo htmlspecialchars($unitName . ' - ' . $managerName); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                    <div class="route-empty-state d-none" data-route-empty>No unit managers match your search.</div>
                                </div>
                            </div>
                            <div class="invalid-feedback" data-route-required-error>Select at least one unit head or division staff member.</div>
                        </div>
                        <fieldset class="mb-2">
                            <legend class="fs-6">Individuals in this division</legend>
                            <?php foreach (($data['division_staff'] ?? []) as $staff): ?>
                                <label class="d-block mb-1">
                                    <input type="checkbox" class="form-check-input me-1" name="staff_ids[]" value="<?php echo (int) $staff['id']; ?>">
                                    <?php echo htmlspecialchars(trim($staff['firstname'] . ' ' . $staff['lastname'])); ?>
                                    <span class="small text-muted">— <?php echo htmlspecialchars($staff['personnel_office_name'] ?? ''); ?></span>
                                </label>
                            <?php endforeach; ?>
                        </fieldset>
                        <textarea name="remarks" class="form-control mb-2" rows="3" placeholder="Instructions or remarks"></textarea>
                        <button type="submit" class="btn btn-primary w-100">Delegate to Selected Recipients</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['receive_unit'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/receiveUnit/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST">
                        <?php echo csrfInput(); ?>
                        <button type="submit" class="btn btn-primary w-100">Receive</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['delegate_staff']) && empty($actions['delegate_staff_to_division_staff'])): ?>
                    <?php
                        $delegateStaffLabel = 'Further Delegate to Staff';
                        if (!empty($actions['delegate_staff_to_department_staff'])) {
                            $delegateStaffLabel = 'Release to Department Staff';
                        } elseif (!empty($actions['delegate_staff_to_division_staff'])) {
                            $delegateStaffLabel = 'Further Delegate to Division Staff';
                        } elseif (!empty($actions['delegate_staff_to_unit_staff'])) {
                            $delegateStaffLabel = 'Further Delegate to Unit Staff';
                        }
                    ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/delegateStaff/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" class="app-card p-3" data-das-tone="info" data-staff-delegate-form>
                        <?php echo csrfInput(); ?>
                        <div class="fw-bold mb-2"><?php echo htmlspecialchars($delegateStaffLabel); ?></div>
                        <?php if (!empty($actions['delegate_staff_to_unit_staff'])): ?>
                            <p class="small text-muted">Staff already assigned this action slip directly or through another office are excluded. Their existing task is reviewed by the manager who assigned it.</p>
                        <?php endif; ?>
                        <label id="delegate_staff_label" class="visually-hidden">Select staff</label>
                        <div class="route-multiselect mb-2" data-delegate-staff-multiselect data-route-required>
                            <button
                                type="button"
                                class="form-select route-multiselect-toggle text-start"
                                aria-labelledby="delegate_staff_label"
                                aria-expanded="false"
                                data-route-multiselect-toggle
                            >
                                <span data-route-multiselect-summary>Select staff</span>
                            </button>
                            <div class="route-multiselect-menu d-none" data-route-multiselect-menu>
                                <input
                                    type="search"
                                    class="form-control route-search-input mb-2"
                                    placeholder="Search staff"
                                    aria-label="Search staff"
                                    data-route-multiselect-search
                                >
                                <div class="route-checkbox-group route-multiselect-options" role="group" aria-labelledby="delegate_staff_label">
                                    <?php foreach (($data['division_staff'] ?? []) as $staff): ?>
                                        <?php $staffId = (int) $staff['id']; ?>
                                        <?php $staffName = trim(($staff['firstname'] ?? '') . ' ' . (!empty($staff['middle_initial']) ? $staff['middle_initial'] . '. ' : '') . ($staff['lastname'] ?? '')); ?>
                                        <label class="route-checkbox-item" for="delegate_staff_<?php echo $staffId; ?>" data-route-label="<?php echo htmlspecialchars(strtolower($staffName), ENT_QUOTES, 'UTF-8'); ?>">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                id="delegate_staff_<?php echo $staffId; ?>"
                                                name="staff_ids[]"
                                                value="<?php echo $staffId; ?>"
                                            >
                                            <span><?php echo htmlspecialchars($staffName); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                    <div class="route-empty-state d-none" data-route-empty>No staff match your search.</div>
                                </div>
                            </div>
                            <div class="invalid-feedback" data-route-required-error>Select at least one staff member.</div>
                        </div>
                        <textarea name="remarks" class="form-control mb-2" rows="3" placeholder="Instructions or remarks"></textarea>
                        <button type="submit" class="btn btn-outline-dark w-100"><?php echo htmlspecialchars($delegateStaffLabel); ?></button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['start_staff'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/startStaff/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST">
                        <?php echo csrfInput(); ?>
                        <button type="submit" class="btn btn-warning w-100">Receive</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['complete_staff'])): ?>
                    <?php if (!empty($data['staff_assignment'])): ?>
                        <div class="small text-muted">
                            Assigned by <?php echo htmlspecialchars($data['staff_assignment']['assigned_by_name'] ?? ''); ?>.
                            Submit completion to <?php echo htmlspecialchars($data['staff_assignment']['reviewing_department_name'] ?? 'your assigning office'); ?>.
                        </div>
                    <?php endif; ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/completeStaff/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" enctype="multipart/form-data" class="app-card p-3" data-das-tone="success">
                        <?php echo csrfInput(); ?>
                        <?php $isReturnedToStaff = ($slip['status'] ?? '') === 'Returned'; ?>
                        <div class="fw-bold mb-2"><?php echo $isReturnedToStaff ? 'Resubmit Completed Task' : 'Mark as Completed'; ?></div>
                        <label class="d-block mb-2">Completion file (optional)<input type="file" name="completion_attachment" class="form-control mt-1" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx,.xls,.xlsx"></label>
                        <textarea name="remarks" class="form-control mb-2" rows="3" placeholder="<?php echo $isReturnedToStaff ? 'Revision remarks' : 'Completion remarks'; ?>"></textarea>
                        <button type="submit" class="btn btn-success w-100"><?php echo $isReturnedToStaff ? 'Resubmit' : 'Mark as Completed'; ?></button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['confirm_division'])): ?>
                    <?php foreach (($data['completed_staff_assignments'] ?? []) as $completedStaff): ?>
                    <?php $completedStaffName = trim((string) ($completedStaff['staff_name'] ?? 'Staff')); ?>
                    <div class="app-card p-3">
                    <div class="fw-bold mb-2">Staff Completion: <?php echo htmlspecialchars($completedStaffName); ?></div>
                    <form action="<?php echo URLROOT; ?>/actionSlips/confirmDivision/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" enctype="multipart/form-data">
                        <?php echo csrfInput(); ?>
                        <input type="hidden" name="assignment_id" value="<?php echo (int) $completedStaff['id']; ?>">
                        <input type="hidden" name="completion_type" value="staff">
                        <label class="d-block mb-2">Completion file (optional)<input type="file" name="completion_attachment" class="form-control mt-1" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx,.xls,.xlsx"></label>
                        <button type="submit" class="btn btn-success w-100">Confirm Completion for <?php echo htmlspecialchars($completedStaffName); ?></button>
                    </form>
                    <form action="<?php echo URLROOT; ?>/actionSlips/returnSlip/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" class="mt-2">
                        <?php echo csrfInput(); ?>
                        <input type="hidden" name="assignment_id" value="<?php echo (int) $completedStaff['id']; ?>">
                        <input type="hidden" name="completion_type" value="staff">
                        <select name="return_reason" class="form-select mb-2" required>
                            <option value="">Select reason</option>
                            <option value="Did not pass standards">Did not pass standards</option>
                            <option value="Change of instruction">Change of instruction</option>
                            <option value="Other">Other</option>
                        </select>
                        <textarea name="remarks" class="form-control mb-2" placeholder="Reason and revised instruction" required></textarea>
                        <button type="submit" class="btn btn-outline-danger w-100">Return to <?php echo htmlspecialchars($completedStaffName); ?></button>
                    </form>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($actions['confirm_unit']) && !empty($data['completed_staff_assignments'])): ?>
                    <?php foreach ($data['completed_staff_assignments'] as $completedStaff): ?>
                        <?php $completedStaffName = trim((string) ($completedStaff['staff_name'] ?? 'Staff')); ?>
                        <div class="app-card p-3" data-das-tone="success">
                            <div class="fw-bold mb-2">Staff Completion</div>
                            <div class="small text-muted mb-2">For <?php echo htmlspecialchars($completedStaffName); ?></div>
                            <form action="<?php echo URLROOT; ?>/actionSlips/confirmUnit/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" enctype="multipart/form-data" class="mb-2">
                                <?php echo csrfInput(); ?>
                                <label class="d-block mb-2">Completion file (optional)<input type="file" name="completion_attachment" class="form-control mt-1" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx,.xls,.xlsx"></label>
                                <input type="hidden" name="assignment_id" value="<?php echo (int) $completedStaff['id']; ?>">
                                <button type="submit" class="btn btn-success w-100">Confirm Completion for <?php echo htmlspecialchars($completedStaffName); ?></button>
                            </form>
                            <form action="<?php echo URLROOT; ?>/actionSlips/returnSlip/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST">
                                <?php echo csrfInput(); ?>
                                <input type="hidden" name="assignment_id" value="<?php echo (int) $completedStaff['id']; ?>">
                                <select name="return_reason" class="form-select mb-2" required>
                                    <option value="">Select reason</option>
                                    <option value="Did not pass standards">Did not pass standards</option>
                                    <option value="Change of instruction">Change of instruction</option>
                                    <option value="Other">Other</option>
                                </select>
                                <textarea name="remarks" class="form-control mb-2" rows="3" placeholder="Reason and revised instruction for <?php echo htmlspecialchars($completedStaffName); ?>" required></textarea>
                                <button type="submit" class="btn btn-outline-danger w-100">Return to <?php echo htmlspecialchars($completedStaffName); ?></button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($actions['confirm_unit_for_division']) && !empty($data['completed_unit_assignments'])): ?>
                    <?php foreach ($data['completed_unit_assignments'] as $completedUnit): ?>
                        <?php $completedUnitName = trim((string) ($completedUnit['unit_name'] ?? 'Unit')); ?>
                        <?php $completedUnitAssignee = trim((string) ($completedUnit['assignee_name'] ?? '')); ?>
                        <div class="app-card p-3" data-das-tone="success">
                            <div class="fw-bold mb-2">Unit Completion</div>
                            <div class="small text-muted mb-2">
                                For <?php echo htmlspecialchars($completedUnitName); ?>
                                <?php if ($completedUnitAssignee !== ''): ?>
                                    <div>Submitted by <?php echo htmlspecialchars($completedUnitAssignee); ?></div>
                                <?php endif; ?>
                            </div>
                            <form action="<?php echo URLROOT; ?>/actionSlips/confirmDivision/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" enctype="multipart/form-data" class="mb-2">
                                <?php echo csrfInput(); ?>
                                <input type="hidden" name="completion_type" value="unit">
                                <label class="d-block mb-2">Completion file (optional)<input type="file" name="completion_attachment" class="form-control mt-1" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx,.xls,.xlsx"></label>
                                <input type="hidden" name="assignment_id" value="<?php echo (int) $completedUnit['id']; ?>">
                                <button type="submit" class="btn btn-success w-100">Confirm Completion for <?php echo htmlspecialchars($completedUnitName); ?></button>
                            </form>
                            <form action="<?php echo URLROOT; ?>/actionSlips/returnSlip/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST">
                                <?php echo csrfInput(); ?>
                                <input type="hidden" name="assignment_id" value="<?php echo (int) $completedUnit['id']; ?>">
                                <input type="hidden" name="completion_type" value="unit">
                                <select name="return_reason" class="form-select mb-2" required>
                                    <option value="">Select reason</option>
                                    <option value="Did not pass standards">Did not pass standards</option>
                                    <option value="Change of instruction">Change of instruction</option>
                                    <option value="Other">Other</option>
                                </select>
                                <textarea name="remarks" class="form-control mb-2" rows="3" placeholder="Reason and revised instruction for <?php echo htmlspecialchars($completedUnitName); ?>" required></textarea>
                                <button type="submit" class="btn btn-outline-danger w-100">Return to <?php echo htmlspecialchars($completedUnitName); ?></button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!empty($actions['complete_unit'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/completeUnit/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" enctype="multipart/form-data" class="app-card p-3" data-das-tone="success">
                        <?php echo csrfInput(); ?>
                        <label class="d-block mb-2">Completion file (optional)<input type="file" name="completion_attachment" class="form-control mt-1" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx,.xls,.xlsx"></label>
                        <textarea name="remarks" class="form-control mb-2" rows="3" placeholder="Completion remarks"></textarea>
                        <button type="submit" class="btn btn-success w-100">Mark Unit Task Completed</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['complete_division'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/completeDivision/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" enctype="multipart/form-data" class="app-card p-3" data-das-tone="success">
                        <?php echo csrfInput(); ?>
                        <label class="d-block mb-2">Completion file (optional)<input type="file" name="completion_attachment" class="form-control mt-1" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx,.xls,.xlsx"></label>
                        <textarea name="remarks" class="form-control mb-2" rows="3" placeholder="Completion remarks"></textarea>
                        <button type="submit" class="btn btn-success w-100">Mark as Completed</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['complete_department'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/completeDepartment/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" enctype="multipart/form-data" class="app-card p-3" data-das-tone="success">
                        <?php echo csrfInput(); ?>
                        <label class="d-block mb-2">Completion file (optional)<input type="file" name="completion_attachment" class="form-control mt-1" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx,.xls,.xlsx"></label>
                        <textarea name="remarks" class="form-control mb-2" rows="3" placeholder="Completion remarks"></textarea>
                        <button type="submit" class="btn btn-success w-100">Mark as Completed</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['close'])): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/close/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST">
                        <?php echo csrfInput(); ?>
                        <button type="submit" class="btn btn-dark w-100">Close Slip</button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($actions['return']) && (empty($actions['return_staff_completion']) || empty($data['completed_staff_assignments'])) && (empty($actions['return_unit_completion']) || empty($data['completed_unit_assignments']))): ?>
                    <form action="<?php echo URLROOT; ?>/actionSlips/returnSlip/<?php echo (int) $slip['id']; ?>" data-dts-form method="POST" class="app-card p-3" data-das-tone="warning">
                        <?php echo csrfInput(); ?>
                        <div class="fw-bold mb-2"><?php echo !empty($actions['return_staff_completion']) ? 'Return to Staff' : (!empty($actions['return_unit_completion']) ? 'Return to Unit' : 'Return'); ?></div>
                        <?php if (!empty($actions['return_staff_completion']) || !empty($actions['return_unit_completion'])): ?>
                            <select name="return_reason" class="form-select mb-2" required>
                                <option value="">Select reason</option>
                                <option value="Did not pass standards">Did not pass standards</option>
                                <option value="Change of instruction">Change of instruction</option>
                                <option value="Other">Other</option>
                            </select>
                        <?php endif; ?>
                        <textarea name="remarks" class="form-control mb-2" rows="3" placeholder="Reason and revised instruction" required></textarea>
                        <button type="submit" class="btn btn-outline-danger w-100"><?php echo !empty($actions['return_staff_completion']) ? 'Return to Staff' : (!empty($actions['return_unit_completion']) ? 'Return to Unit' : 'Return'); ?></button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($data['division_delegated']) && empty($actions['confirm_division']) && empty($actions['confirm_unit_for_division'])): ?>
                    <div class="text-muted small">Delegation has been submitted. Awaiting recipient completion; review actions will appear when completed work is ready.</div>
                <?php elseif (empty(array_filter($actions))): ?>
                    <div class="text-muted small">No action is available for your role at this status.</div>
                <?php endif; ?>
            </div>
        </div>
    </aside>
</div>



</div>
<?php require_once APPROOT . '/views/layout/footer.php'; ?>
