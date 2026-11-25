<?php
require_once APPROOT . '/views/components/ui.php';
$documentStatus = $documentStatus ?? '';
$documentStatusTones = ['Draft'=>'neutral','Released'=>'warning','Re-released'=>'info','Received'=>'success','Completed'=>'success','Returned'=>'error','Cancelled'=>'error'];
$uiStatus = ['label'=>$documentStatus,'tone'=>$documentStatusTones[$documentStatus] ?? 'neutral'];
require APPROOT . '/views/components/status.php';
?>
