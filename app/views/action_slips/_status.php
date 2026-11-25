<?php
$tones=['Draft'=>'info','Released'=>'warning','Received'=>'info','Delegated'=>'info','For Action'=>'warning','Completed'=>'success','Returned'=>'error','Cancelled'=>'error'];
$uiStatus=['label'=>$status,'tone'=>$tones[$status] ?? 'neutral'];
require APPROOT.'/views/components/status.php';
