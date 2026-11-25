<?php
require_once APPROOT . '/views/components/ui.php';
$documentData = $documentData ?? [];
$selectedThruDepartmentId = (int) ($selectedThruDepartmentId ?? 0);
$isDivisionManager = $isDivisionManager ?? false;
$canSendToDivisionManagers = $canSendToDivisionManagers ?? false;
$errors = $errors ?? [];
$formMessage = $formMessage ?? '';
$nextPrefix = $nextPrefix ?? '';
$cancelUrl = $cancelUrl ?? (URLROOT . '/documents');
$fieldAttributes = static function ($field) use ($errors) {
    return !empty($errors[$field]) ? ' aria-invalid="true" aria-describedby="' . dtsUiEscape($field) . '-error"' : '';
};
$fieldError = static function ($field) use ($errors) {
    if (!empty($errors[$field])) echo '<div class="invalid-feedback d-block" id="' . dtsUiEscape($field) . '-error">' . dtsUiEscape($errors[$field]) . '</div>';
};
$recipientField = static function ($id, $name, $label, $options, $selected, $errorKey) use ($errors) {
    $uiSelection = ['id'=>$id,'name'=>$name,'label'=>$label,'options'=>$options,'selected'=>array_map('intval',$selected),'error'=>$errors[$errorKey] ?? ''];
    require APPROOT . '/views/components/selection.php';
};
$departmentOptions = array_map(static fn($dept)=>['value'=>(int)$dept['id'],'label'=>$dept['division_name']], $departments);
?>
<form action="<?php echo dtsUiUrl($formAction ?? ''); ?>" method="POST" enctype="multipart/form-data" data-dts-form data-dts-unsaved class="dts-edit-form">
    <?php echo csrfInput(); ?>
    <?php if (!empty($errors) || $formMessage !== ''):
        $fieldMap=['to_department_ids'=>'to-department-list-trigger','cc_department_ids'=>'cc-department-list-trigger','delegate_department_ids'=>'delegate-department-list-trigger','manager_recipient_ids'=>'division-manager-list-trigger','assigned_staff_ids'=>'staff-recipient-list-trigger'];
        $errorLinks=[]; foreach($errors as $field=>$message)$errorLinks[]=['field'=>$fieldMap[$field] ?? $field,'message'=>$message];
        $uiFeedback=['type'=>'error','title'=>$formMessage ?: 'Please correct the highlighted fields.','errors'=>$errorLinks,'focus'=>true]; require APPROOT . '/views/components/feedback.php';
    endif; ?>
    <div class="dts-document-form-columns">
        <section class="dts-section" aria-labelledby="edit-info-heading">
            <?php if ($nextPrefix !== ''): ?><div class="dts-generated-number"><label for="next_prefix">Next Prefix</label><input id="next_prefix" class="form-control" value="<?php echo dtsUiEscape($nextPrefix); ?>" readonly aria-describedby="next_prefix_help"><div id="next_prefix_help" class="form-text">This is the next generated prefix for your department.</div></div><?php endif; ?>
            <?php $uiSection=['id'=>'edit-info-heading','number'=>'01','title'=>'Document information']; require APPROOT . '/views/components/section_header.php'; ?>
            <p class="dts-required-note">Fields marked * are required.</p>
            <div class="row g-3">
                <div class="col-md-7"><label for="title" class="form-label">Document title <span class="dts-field-required" aria-hidden="true">*</span></label><input id="title" name="title" type="text" class="form-control<?php echo !empty($errors['title'])?' is-invalid':''; ?>" value="<?php echo dtsUiEscape($documentData['title'] ?? ''); ?>" required<?php echo $fieldAttributes('title'); ?>><?php $fieldError('title'); ?></div>
                <div class="col-md-5"><label for="type" class="form-label">Type <span class="dts-field-required" aria-hidden="true">*</span></label><input id="type" name="type" type="text" class="form-control<?php echo !empty($errors['type'])?' is-invalid':''; ?>" value="<?php echo dtsUiEscape($documentData['type'] ?? ''); ?>" required<?php echo $fieldAttributes('type'); ?>><?php $fieldError('type'); ?></div>
                <div class="col-12"><label for="particulars" class="form-label">Particulars <span class="dts-field-optional">(optional)</span></label><textarea id="particulars" name="particulars" rows="2" data-dts-autogrow class="form-control<?php echo !empty($errors['particulars'])?' is-invalid':''; ?>"<?php echo $fieldAttributes('particulars'); ?>><?php echo dtsUiEscape($documentData['particulars'] ?? ''); ?></textarea><?php $fieldError('particulars'); ?></div>
                <div class="col-12" data-dts-reference><label for="reference_document_id" class="form-label">Document reference <span class="dts-field-optional">(optional)</span></label><select id="reference_document_id" name="reference_document_id" class="form-select<?php echo !empty($errors['reference_document_id'])?' is-invalid':''; ?>"<?php echo $fieldAttributes('reference_document_id'); ?>><option value="">None</option><?php foreach (($referenceDocuments ?? []) as $referenceDocument): ?><option value="<?php echo (int)$referenceDocument['id']; ?>"<?php echo (int)($documentData['reference_document_id'] ?? 0)===(int)$referenceDocument['id']?' selected':''; ?>><?php echo dtsUiEscape(($referenceDocument['prefix'] ?? 'Document').' - '.($referenceDocument['title'] ?? 'Untitled')); ?></option><?php endforeach; ?></select><?php $fieldError('reference_document_id'); ?></div>
            </div>
        </section>
        <section class="dts-section" aria-labelledby="edit-routing-heading">
            <?php $uiSection=['id'=>'edit-routing-heading','number'=>'02','title'=>'Routing and recipients']; require APPROOT . '/views/components/section_header.php'; ?>
            <p class="dts-required-note">Choose at least one TO department or an eligible internal recipient.</p>
            <div class="row g-3">
                <div class="col-12"><label for="thru_department_id" class="form-label">THRU Department</label><select name="thru_department_id" id="thru_department_id" class="form-select"><option value="">None</option><?php foreach($departments as $dept): ?><option value="<?php echo (int)$dept['id']; ?>"<?php echo $selectedThruDepartmentId===(int)$dept['id']?' selected':''; ?>><?php echo dtsUiEscape($dept['division_name']); ?></option><?php endforeach; ?></select><div class="form-text">Choose one department when a clearance step is needed.</div></div>
                <div class="col-md-6"><?php $recipientField('to-department-list','to_department_ids[]','TO Departments',$departmentOptions,$selectedToDepartmentIds ?? [],'to_department_ids'); ?></div>
                <div class="col-md-6"><?php $recipientField('cc-department-list','cc_department_ids[]','CC Departments',$departmentOptions,$selectedCcDepartmentIds ?? [],'cc_department_ids'); ?></div>
                <div class="col-12">
                    <?php if($canSendToDivisionManagers):
                        $managerOptions=[];foreach(($divisionManagers ?? []) as $manager){$name=trim(($manager['firstname'] ?? '').' '.(!empty($manager['middle_initial'])?$manager['middle_initial'].'. ':'').($manager['lastname'] ?? ''));$managerOptions[]=['value'=>(int)$manager['id'],'label'=>$name];}
                        $recipientField('division-manager-list','manager_recipient_ids[]','Division Managers',$managerOptions,$selectedManagerIds ?? [],'manager_recipient_ids');
                    elseif(!$isDivisionManager):
                        $options=array_map(static fn($dept)=>['value'=>(int)$dept['id'],'label'=>$dept['division_name']],$childDepartments ?? []);
                        $recipientField('delegate-department-list','delegate_department_ids[]','Own Division',$options,$selectedDelegateDepartmentIds ?? [],'delegate_department_ids');
                    else:
                        $staffOptions=[];foreach(($divisionStaff ?? []) as $staff){$name=trim(($staff['firstname'] ?? '').' '.(!empty($staff['middle_initial'])?$staff['middle_initial'].'. ':'').($staff['lastname'] ?? ''));$staffOptions[]=['value'=>(int)$staff['id'],'label'=>$name];}
                        $recipientField('staff-recipient-list','assigned_staff_ids[]','Target Staff',$staffOptions,$selectedStaffIds ?? [],'assigned_staff_ids');
                    endif; ?>
                </div>
            </div>
        </section>
    </div>
    <section class="dts-section" aria-labelledby="edit-attachment-heading">
        <?php $uiSection=['id'=>'edit-attachment-heading','number'=>'03','title'=>'Attachment']; require APPROOT . '/views/components/section_header.php'; ?>
        <?php $uiUpload=['id'=>'attachment','name'=>'attachment','label'=>'Attachment','accept'=>'.pdf,.jpg,.jpeg,.png,.gif,.webp,application/pdf,image/jpeg,image/png,image/gif,image/webp','formats'=>'PDF, JPG, PNG, GIF, WEBP','extensions'=>'pdf,jpg,jpeg,png,gif,webp','max_bytes'=>MAX_ATTACHMENT_SIZE_BYTES,'hint'=>!empty($showAttachmentHint)?'Leave this blank to keep the current file attached.':'','error'=>$errors['attachment'] ?? '']; require APPROOT . '/views/components/upload.php'; ?>
    </section>
    <?php $uiActions=['submit_label'=>$submitLabel ?? 'Save Document','cancel_url'=>$cancelUrl]; require APPROOT . '/views/components/form_actions.php'; ?>
</form>
