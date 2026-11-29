<?php $dtsModule = 'documents'; require_once APPROOT . '/views/layout/header.php'; ?>
<?php
$filters = $data['filters'] ?? [];
$documentListRoute = '/documents';
$documentStatusOptions = ['Draft','Released','Re-released','Received','Returned','Cancelled'];
$uiHeader = ['title'=>'Documents','description'=>'Find documents, review their status, and open the full record.','actions'=>[['label'=>'Create New Document','url'=>URLROOT.'/documents/create','primary'=>true]]];
require APPROOT . '/views/components/page_header.php';
?>
<div class="dts-document-module">
    <?php if (($_SESSION['role'] ?? '') === 'manager'): ?>
    <div class="dts-metrics" aria-label="Document summary">
        <div class="dts-metric"><span>Visible Documents</span><strong><?php echo (int) ($data['total_documents'] ?? 0); ?></strong></div>
        <div class="dts-metric"><span>Released</span><strong><?php echo (int) (($data['status_counts']['Released'] ?? 0) + ($data['status_counts']['Re-released'] ?? 0)); ?></strong></div>
        <div class="dts-metric"><span>Draft</span><strong><?php echo (int) ($data['status_counts']['Draft'] ?? 0); ?></strong></div>
        <div class="dts-metric"><span>Received</span><strong><?php echo (int) ($data['status_counts']['Received'] ?? 0); ?></strong></div>
    </div>
    <?php endif; ?>
    <?php require APPROOT . '/views/documents/_filters.php'; ?>
    <?php require APPROOT . '/views/documents/_table.php'; ?>
</div>
<?php require_once APPROOT . '/views/layout/footer.php'; ?>
