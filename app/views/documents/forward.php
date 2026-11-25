<?php $dtsModule = 'documents'; require_once APPROOT . '/views/layout/header.php'; ?>
<?php
$otherDepartments = [];
$divisionDepartments = [];

foreach ($departments as $dept) {
    if (is_null($dept['parent_id'])) {
        $otherDepartments[] = $dept;
    } else {
        $divisionDepartments[] = $dept;
    }
}

$sortDivisionFirst = function ($a, $b) {
    $aName = (string) ($a['division_name'] ?? '');
    $bName = (string) ($b['division_name'] ?? '');
    $aIsDivision = stripos($aName, 'division') !== false ? 0 : 1;
    $bIsDivision = stripos($bName, 'division') !== false ? 0 : 1;

    if ($aIsDivision !== $bIsDivision) {
        return $aIsDivision <=> $bIsDivision;
    }

    return strcasecmp($aName, $bName);
};

usort($otherDepartments, $sortDivisionFirst);
usort($divisionDepartments, $sortDivisionFirst);
?>

<?php
$uiHeader=['title'=>'Forward Document','description'=>'Choose recipients and provide the existing action instructions.','breadcrumbs'=>[['label'=>'Documents','url'=>URLROOT.'/documents'],['label'=>'Forward Document']]];
require APPROOT . '/views/components/page_header.php';
$errors=$errors ?? [];$formValues=$formValues ?? [];
?>
<div class="dts-document-module">
<form method="POST" data-dts-form data-dts-unsaved>
    <?php echo csrfInput(); ?>
    <?php if(!empty($formMessage) || !empty($errors)):
        $links=[];foreach($errors as $key=>$message)$links[]=['field'=>$key==='department_ids'?'forward-department-list-trigger':$key,'message'=>$message];
        $uiFeedback=['type'=>'error','title'=>$formMessage ?: 'Please correct the highlighted fields.','errors'=>$links,'focus'=>true];require APPROOT.'/views/components/feedback.php';
    endif; ?>
    <div class="dts-document-form-columns">
        <section class="dts-section" aria-labelledby="forward-recipient-heading">
            <?php $uiSection=['id'=>'forward-recipient-heading','number'=>'01','title'=>'Recipients'];require APPROOT.'/views/components/section_header.php';
            $options=[];foreach($divisionDepartments as $dept)$options[]=['value'=>(int)$dept['id'],'label'=>$dept['division_name'],'group'=>'Your Division'];foreach($otherDepartments as $dept)$options[]=['value'=>(int)$dept['id'],'label'=>$dept['division_name'],'group'=>'Other Departments'];
            $uiSelection=['id'=>'forward-department-list','name'=>'department_ids[]','label'=>'Forward To','options'=>$options,'selected'=>$formValues['department_ids'] ?? [],'error'=>$errors['department_ids'] ?? ''];require APPROOT.'/views/components/selection.php'; ?>
            <div class="form-text">Select one or more division/departments for this action slip.</div>
        </section>
        <section class="dts-section" aria-labelledby="forward-action-heading">
            <?php $uiSection=['id'=>'forward-action-heading','number'=>'02','title'=>'Action instructions'];require APPROOT.'/views/components/section_header.php'; ?>
            <div class="form-check mb-3"><input type="checkbox" class="form-check-input" id="urgent" name="urgent" value="1"<?php echo !empty($formValues['urgent'])?' checked':''; ?>><label class="form-check-label" for="urgent">Urgent</label></div>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="action_type">Action Type <span class="dts-field-required" aria-hidden="true">*</span></label><select id="action_type" name="action_type" class="form-select<?php echo !empty($errors['action_type'])?' is-invalid':''; ?>" required><option value="">Select action</option><?php foreach(['For initial/signature','For meeting attendance','For coordination','For review/comments','For reference/filing','For appropriate action'] as $action): ?><option value="<?php echo dtsUiEscape($action); ?>"<?php echo ($formValues['action_type'] ?? '')===$action?' selected':''; ?>><?php echo dtsUiEscape($action); ?></option><?php endforeach; ?></select><?php if(!empty($errors['action_type'])): ?><div class="invalid-feedback d-block"><?php echo dtsUiEscape($errors['action_type']); ?></div><?php endif; ?></div>
                <div class="col-md-6"><label class="form-label" for="deadline_date">Deadline Date <span class="dts-field-required" aria-hidden="true">*</span></label><input type="date" id="deadline_date" name="deadline_date" class="form-control<?php echo !empty($errors['deadline_date'])?' is-invalid':''; ?>" value="<?php echo dtsUiEscape($formValues['deadline_date'] ?? ''); ?>" required><?php if(!empty($errors['deadline_date'])): ?><div class="invalid-feedback d-block"><?php echo dtsUiEscape($errors['deadline_date']); ?></div><?php endif; ?></div>
                <div class="col-12"><label class="form-label" for="instruction">Instruction <span class="dts-field-required" aria-hidden="true">*</span></label><textarea id="instruction" name="instruction" rows="3" data-dts-autogrow class="form-control<?php echo !empty($errors['instruction'])?' is-invalid':''; ?>" required><?php echo dtsUiEscape($formValues['instruction'] ?? ''); ?></textarea><?php if(!empty($errors['instruction'])): ?><div class="invalid-feedback d-block"><?php echo dtsUiEscape($errors['instruction']); ?></div><?php endif; ?></div>
            </div>
        </section>
    </div>
    <?php $uiActions=['submit_label'=>'Forward Document for Action','cancel_url'=>URLROOT.'/documents/show/'.(int)$document['id']];require APPROOT.'/views/components/form_actions.php'; ?>
</form>
</div>
<?php require_once APPROOT . '/views/layout/footer.php'; ?>
