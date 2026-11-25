<?php
$documentData = $documentData ?? [];
$selectedThruDepartmentId = isset($selectedThruDepartmentId) ? (int) $selectedThruDepartmentId : 0;
$selectedToDepartmentIds = array_map('intval', $selectedToDepartmentIds ?? []);
$selectedCcDepartmentIds = array_map('intval', $selectedCcDepartmentIds ?? []);
$selectedDelegateDepartmentIds = array_map('intval', $selectedDelegateDepartmentIds ?? []);
$selectedManagerIds = array_map('intval', $selectedManagerIds ?? []);
$selectedStaffIds = array_map('intval', $selectedStaffIds ?? []);
$isDivisionManager = $isDivisionManager ?? false;
$isDivisionStaff = $isDivisionStaff ?? false;
$canSendToDivisionManagers = $canSendToDivisionManagers ?? false;
$submitLabel = $submitLabel ?? 'Save Document';
$formAction = $formAction ?? '';
$cancelUrl = $cancelUrl ?? (URLROOT . '/documents');
$showAttachmentHint = $showAttachmentHint ?? false;
$nextPrefix = $nextPrefix ?? '';
$errors = $errors ?? [];
$formMessage = $formMessage ?? '';
?>

<form class="dts-create-form" action="<?php echo htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8'); ?>" method="POST" enctype="multipart/form-data" data-max-file-bytes="<?php echo (int) MAX_ATTACHMENT_SIZE_BYTES; ?>">
    <?php echo csrfInput(); ?>
    <?php if ($formMessage !== ''): ?>
        <div class="alert alert-danger mb-4" role="alert" tabindex="-1"><?php echo htmlspecialchars($formMessage); ?></div>
    <?php endif; ?>
    <section class="dts-form-section" aria-labelledby="document-info-heading">
    <?php if ($nextPrefix !== ''): ?>
        <div class="row g-3 next-document-number">
            <div class="col-12">
                <label class="form-label fw-semibold" for="next_prefix">Next document number <span class="dts-optional"> · System generated</span></label>
                <input
                    type="text"
                    id="next_prefix"
                    class="form-control"
                    value="<?php echo htmlspecialchars($nextPrefix); ?>"
                    readonly
                    aria-describedby="next_prefix_help"
                >
                <div class="form-text" id="next_prefix_help">This is the next generated prefix for your department.</div>
            </div>
        </div>
    <?php endif; ?>
    <h2 id="document-info-heading"><span>01</span> Document information</h2>
    <p class="dts-required-note">Fields marked <span aria-hidden="true">*</span> are required.</p>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="title">Document title <span class="dts-required" aria-hidden="true">*</span></label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control <?php echo !empty($errors['title']) ? 'is-invalid' : ''; ?>"
                value="<?php echo htmlspecialchars($documentData['title'] ?? ''); ?>"
                required
            >
            <?php if (!empty($errors['title'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($errors['title']); ?></div><?php endif; ?>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="type">Type <span class="dts-required" aria-hidden="true">*</span></label>
            <input
                type="text"
                id="type"
                name="type"
                class="form-control <?php echo !empty($errors['type']) ? 'is-invalid' : ''; ?>"
                value="<?php echo htmlspecialchars($documentData['type'] ?? ''); ?>"
                required
            >
            <?php if (!empty($errors['type'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($errors['type']); ?></div><?php endif; ?>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="particulars">Particulars</label>
            <textarea
                id="particulars"
                name="particulars"
                rows="2"
                class="form-control <?php echo !empty($errors['particulars']) ? 'is-invalid' : ''; ?>"
                placeholder="Add the document particulars or short context."
            ><?php echo htmlspecialchars($documentData['particulars'] ?? ''); ?></textarea>
            <?php if (!empty($errors['particulars'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($errors['particulars']); ?></div><?php endif; ?>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="reference_document_id">Document reference <span class="dts-optional">(optional)</span></label>
            <select
                name="reference_document_id"
                id="reference_document_id"
                class="form-select <?php echo !empty($errors['reference_document_id']) ? 'is-invalid' : ''; ?>"
            >
                <option value="">None</option>
                <?php foreach (($referenceDocuments ?? []) as $referenceDocument): ?>
                    <?php $referenceDocumentId = (int) ($referenceDocument['id'] ?? 0); ?>
                    <option
                        value="<?php echo $referenceDocumentId; ?>"
                        <?php echo (int) ($documentData['reference_document_id'] ?? 0) === $referenceDocumentId ? 'selected' : ''; ?>
                    >
                        <?php echo htmlspecialchars(($referenceDocument['prefix'] ?? 'Document') . ' - ' . ($referenceDocument['title'] ?? 'Untitled')); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (!empty($errors['reference_document_id'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($errors['reference_document_id']); ?></div><?php endif; ?>
        </div>
    </div>
    </section>
    <section class="dts-form-section" aria-labelledby="routing-heading">
    <h2 id="routing-heading"><span>02</span> Routing and recipients</h2>
    <p class="dts-routing-note">Choose at least one TO department or an eligible internal recipient.</p>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label fw-semibold" for="thru_department_id">THRU Department</label>
            <select name="thru_department_id" id="thru_department_id" class="form-select">
                <option value="">None</option>
                <?php foreach ($departments as $dept): ?>
                    <option value="<?php echo $dept['id']; ?>" <?php echo $selectedThruDepartmentId === (int) $dept['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($dept['division_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="form-text">Choose one THRU department only when a clearance step is needed.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">TO Departments</label>
            <div class="route-search-wrap">
                <input
                    type="search"
                    class="form-control route-search-input"
                    placeholder="Search TO departments"
                    aria-label="Search TO departments"
                    data-route-search-target="to-department-list"
                >
            </div>
            <div class="route-checkbox-group" id="to-department-list" role="group" aria-label="TO Departments">
                <?php foreach ($departments as $dept): ?>
                    <?php $deptId = (int) $dept['id']; ?>
                    <label class="route-checkbox-item" for="to_department_<?php echo $deptId; ?>" data-route-label="<?php echo htmlspecialchars(strtolower($dept['division_name']), ENT_QUOTES, 'UTF-8'); ?>">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="to_department_<?php echo $deptId; ?>"
                            name="to_department_ids[]"
                            value="<?php echo $deptId; ?>"
                            <?php echo in_array($deptId, $selectedToDepartmentIds, true) ? 'checked' : ''; ?>
                        >
                        <span><?php echo htmlspecialchars($dept['division_name']); ?></span>
                    </label>
                <?php endforeach; ?>
                <div class="route-empty-state d-none" data-route-empty>No departments match your search.</div>
            </div>
            <?php if (!empty($errors['to_department_ids'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($errors['to_department_ids']); ?></div><?php endif; ?>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">CC Departments</label>
            <div class="route-search-wrap">
                <input
                    type="search"
                    class="form-control route-search-input"
                    placeholder="Search CC departments"
                    aria-label="Search CC departments"
                    data-route-search-target="cc-department-list"
                >
            </div>
            <div class="route-checkbox-group" id="cc-department-list" role="group" aria-label="CC Departments">
                <?php foreach ($departments as $dept): ?>
                    <?php $deptId = (int) $dept['id']; ?>
                    <label class="route-checkbox-item" for="cc_department_<?php echo $deptId; ?>" data-route-label="<?php echo htmlspecialchars(strtolower($dept['division_name']), ENT_QUOTES, 'UTF-8'); ?>">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="cc_department_<?php echo $deptId; ?>"
                            name="cc_department_ids[]"
                            value="<?php echo $deptId; ?>"
                            <?php echo in_array($deptId, $selectedCcDepartmentIds, true) ? 'checked' : ''; ?>
                        >
                        <span><?php echo htmlspecialchars($dept['division_name']); ?></span>
                    </label>
                <?php endforeach; ?>
                <div class="route-empty-state d-none" data-route-empty>No departments match your search.</div>
            </div>
        </div>
        <?php if ($canSendToDivisionManagers): ?>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Division Managers</label>
                <div class="route-search-wrap">
                    <input
                        type="search"
                        class="form-control route-search-input"
                        placeholder="Search division managers"
                        aria-label="Search division managers"
                        data-route-search-target="division-manager-list"
                    >
                </div>
                <div class="route-checkbox-group" id="division-manager-list" role="group" aria-label="Division Managers">
                    <?php if (!empty($divisionManagers)): ?>
                        <?php foreach ($divisionManagers as $manager): ?>
                            <?php
                                $managerId = (int) $manager['id'];
                                $managerName = trim(($manager['firstname'] ?? '') . ' ' . (!empty($manager['middle_initial']) ? $manager['middle_initial'] . '. ' : '') . ($manager['lastname'] ?? ''));
                            ?>
                            <label class="route-checkbox-item" for="manager_recipient_<?php echo $managerId; ?>" data-route-label="<?php echo htmlspecialchars(strtolower($managerName), ENT_QUOTES, 'UTF-8'); ?>">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="manager_recipient_<?php echo $managerId; ?>"
                                    name="manager_recipient_ids[]"
                                    value="<?php echo $managerId; ?>"
                                    <?php echo in_array($managerId, $selectedManagerIds, true) ? 'checked' : ''; ?>
                                >
                                <span><?php echo htmlspecialchars($managerName); ?></span>
                            </label>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-muted small">No active managers are assigned to your division.</div>
                    <?php endif; ?>
                    <div class="route-empty-state d-none" data-route-empty>No managers match your search.</div>
                </div>
                <div class="form-text">Select one or more managers in your division for release.</div>
                <?php if (!empty($errors['manager_recipient_ids'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($errors['manager_recipient_ids']); ?></div><?php endif; ?>
            </div>
        <?php elseif (!$isDivisionManager): ?>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Own Division</label>
                <div class="route-search-wrap">
                    <input
                        type="search"
                        class="form-control route-search-input"
                        placeholder="Search own divisions"
                        aria-label="Search own divisions"
                        data-route-search-target="delegate-department-list"
                    >
                </div>
                <div class="route-checkbox-group" id="delegate-department-list" role="group" aria-label="Own Division">
                    <?php if (!empty($childDepartments)): ?>
                        <?php foreach ($childDepartments as $dept): ?>
                            <?php $deptId = (int) $dept['id']; ?>
                            <label class="route-checkbox-item" for="delegate_department_<?php echo $deptId; ?>" data-route-label="<?php echo htmlspecialchars(strtolower($dept['division_name']), ENT_QUOTES, 'UTF-8'); ?>">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="delegate_department_<?php echo $deptId; ?>"
                                    name="delegate_department_ids[]"
                                    value="<?php echo $deptId; ?>"
                                    <?php echo in_array($deptId, $selectedDelegateDepartmentIds, true) ? 'checked' : ''; ?>
                                >
                                <span><?php echo htmlspecialchars($dept['division_name']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-muted small">No child divisions are assigned to your department.</div>
                    <?php endif; ?>
                    <div class="route-empty-state d-none" data-route-empty>No divisions match your search.</div>
                </div>
                <div class="form-text">Select only your department's own child division for internal routing.</div>
                <?php if (!empty($errors['delegate_department_ids'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($errors['delegate_department_ids']); ?></div><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Target Staff</label>
                <div class="route-search-wrap">
                    <input
                        type="search"
                        class="form-control route-search-input"
                        placeholder="Search staff"
                        aria-label="Search staff"
                        data-route-search-target="staff-recipient-list"
                    >
                </div>
                <div class="route-checkbox-group" id="staff-recipient-list" role="group" aria-label="Target Staff">
                    <?php if (!empty($divisionStaff)): ?>
                        <?php foreach ($divisionStaff as $staff): ?>
                            <?php
                                $staffId = (int) $staff['id'];
                                $staffName = trim(($staff['firstname'] ?? '') . ' ' . (!empty($staff['middle_initial']) ? $staff['middle_initial'] . '. ' : '') . ($staff['lastname'] ?? ''));
                            ?>
                            <label class="route-checkbox-item" for="assigned_staff_<?php echo $staffId; ?>" data-route-label="<?php echo htmlspecialchars(strtolower($staffName), ENT_QUOTES, 'UTF-8'); ?>">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="assigned_staff_<?php echo $staffId; ?>"
                                    name="assigned_staff_ids[]"
                                    value="<?php echo $staffId; ?>"
                                    <?php echo in_array($staffId, $selectedStaffIds, true) ? 'checked' : ''; ?>
                                >
                                <span><?php echo htmlspecialchars($staffName); ?></span>
                            </label>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-muted small">No active staff are assigned to your division.</div>
                    <?php endif; ?>
                    <div class="route-empty-state d-none" data-route-empty>No staff match your search.</div>
                </div>
                <div class="form-text">Select one or more staff members under your division.</div>
                <?php if (!empty($errors['assigned_staff_ids'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($errors['assigned_staff_ids']); ?></div><?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    </section>
    <section class="dts-form-section" aria-labelledby="attachment-heading">
    <h2 id="attachment-heading"><span>03</span> Attachment <span class="dts-optional">(optional)</span></h2>
    <div class="row g-3">
        <div class="col-12">
            <div class="dts-upload" data-upload-zone>
            <label class="form-label fw-semibold" for="attachment">Drag and drop a file, or browse</label>
            <input type="file" id="attachment" name="attachment" class="form-control <?php echo !empty($errors['attachment']) ? 'is-invalid' : ''; ?>" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,application/pdf,image/jpeg,image/png,image/gif,image/webp">
            <div class="dts-file-summary" aria-live="polite"></div>
            <button type="button" class="dts-text-button" data-remove-file hidden>Remove file</button>
            <div class="dts-file-error invalid-feedback" role="alert"></div>
            </div>
            <?php if ($showAttachmentHint): ?>
                <div class="form-text">Leave this blank to keep the current file attached.</div>
            <?php else: ?>
                <div class="form-text">Accepted formats: PDF, JPG, PNG, GIF, and WEBP. Maximum size: <?php echo (int) MAX_ATTACHMENT_SIZE_MB; ?> MB.</div>
            <?php endif; ?>
            <?php if (!empty($errors['attachment'])): ?><div class="invalid-feedback d-block"><?php echo htmlspecialchars($errors['attachment']); ?></div><?php endif; ?>
        </div>
    </div>
    </section>
    <div class="dts-action-bar">
        <span class="dts-submit-status" role="status" aria-live="polite"></span>
        <a href="<?php echo htmlspecialchars($cancelUrl, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-outline-secondary" data-cancel-document>Cancel</a>
        <button type="submit" class="btn btn-primary"><?php echo htmlspecialchars($submitLabel); ?></button>
    </div>
</form>

<script src="<?php echo URLROOT; ?>/assets/dts-create.js" defer></script>
