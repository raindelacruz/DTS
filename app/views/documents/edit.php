<?php $dtsModule = 'documents'; require_once APPROOT . '/views/layout/header.php'; ?>
<?php
$uiHeader=['title'=>'Edit Document','description'=>'Update the draft information, routing and attachment.','breadcrumbs'=>[['label'=>'Documents','url'=>URLROOT.'/documents'],['label'=>'Edit Document']]];
require APPROOT . '/views/components/page_header.php';
?>
<div class="dts-document-module"><?php require APPROOT . '/views/documents/_form.php'; ?></div>
<?php require_once APPROOT . '/views/layout/footer.php'; ?>
