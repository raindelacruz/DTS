<?php
$tones=['Draft'=>'info','Released'=>'warning','Received'=>'info','Delegated'=>'info','For Action'=>'warning','Completed'=>'success','Returned'=>'danger','Cancelled'=>'danger'];
$uiStatus=['label'=>$status,'tone'=>$tones[$status] ?? 'neutral'];
require APPROOT.'/views/components/status.php';
