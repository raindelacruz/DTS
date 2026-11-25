<?php $dtsModule = 'documents'; require_once APPROOT . '/views/layout/header.php'; ?>
<?php
$filters = $data['filters'] ?? [];
$documentListRoute = '/documents/incoming';
$documentStatusOptions = ['Draft','Released','Re-released','Received','Returned'];
$uiHeader = ['title'=>$data['title'],'description'=>'Review incoming documents and their current status.'];
require APPROOT . '/views/components/page_header.php';
?>
<div class="dts-document-module">
    <?php require APPROOT . '/views/documents/_filters.php'; ?>
    <?php require APPROOT . '/views/documents/_table.php'; ?>
</div>
<?php require_once APPROOT . '/views/layout/footer.php'; ?>
