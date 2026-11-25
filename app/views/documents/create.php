<?php $enhancedDocumentCreate = true; require_once APPROOT . '/views/layout/header.php'; ?>

<div class="page-hero create-page-heading">
    <div><h1 class="section-title">Create Document</h1><p>Register and route a new document.</p></div>
</div>

<div class="document-create">
    <?php
    $formAction = $formAction ?? (URLROOT . '/documents/store');
    $documentData = $documentData ?? ['title' => '', 'type' => ''];
    $selectedThruDepartmentId = $selectedThruDepartmentId ?? 0;
    $selectedToDepartmentIds = $selectedToDepartmentIds ?? [];
    $selectedCcDepartmentIds = $selectedCcDepartmentIds ?? [];
    $submitLabel = $submitLabel ?? 'Create Document';
    $cancelUrl = $cancelUrl ?? (URLROOT . '/documents');
    $showAttachmentHint = $showAttachmentHint ?? false;
    $nextPrefix = $nextPrefix ?? '';
    require APPROOT . '/views/documents/_create_form.php';
    ?>
</div>

<?php require_once APPROOT . '/views/layout/footer.php'; ?>
