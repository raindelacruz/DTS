<?php
// Present only the existing form-state errors; never change field validation or submitted values.
$adminFeedbackErrors=$adminFeedbackForm['errors'] ?? [];
if($adminFeedbackErrors || !empty($adminFeedbackForm['message'])) {
    $adminFeedbackLinks=[];
    foreach($adminFeedbackErrors as $field=>$message) $adminFeedbackLinks[]=['field'=>in_array($field,['department_name','division_name','code','email'],true) ? ($adminFeedbackPrefix ?? '').$field : '', 'message'=>$message];
    $uiFeedback=['type'=>'error','title'=>($adminFeedbackForm['message'] ?? '') ?: 'Please correct the highlighted fields.','errors'=>$adminFeedbackLinks,'focus'=>true];
    require APPROOT.'/views/components/feedback.php';
}
