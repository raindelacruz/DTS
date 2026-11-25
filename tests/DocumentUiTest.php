<?php
return [
    'document modernization preserves prior form action and payload contracts across roles and states' => function($root){
        exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/document_ui_fixture.php').' contracts',$output,$exit);
        test_assert_same(0,$exit,'Document fixture failed');$result=json_decode(implode("\n",$output),true,512,JSON_THROW_ON_ERROR);
        test_assert_same(57,$result['cases']);test_assert_same([],$result['failures']);
        foreach(['release','cancel','receive','clearThru','noteCc','delegateToStaff','delegateToUnit','uploadCorrectedAttachment','reRelease','managerReceive','managerReturnDocument','managerCompleteDocument','receiveInternalAssignment','completeInternalAssignment','confirmInternalAssignment','returnInternalAssignment','confirmUnitAssignment','returnUnitAssignment'] as $action)test_assert(in_array('http://localhost/DTS/public/documents/'.$action.'/101',$result['action_urls'],true),'Missing action case '.$action);
    },
    'document titles filter values and details remain escaped and dashboard counts are unchanged' => function($root){
        exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/document_ui_fixture.php').' presentation',$output,$exit);
        test_assert_same(0,$exit);$result=json_decode(implode("\n",$output),true,512,JSON_THROW_ON_ERROR);
        test_assert_same(['24','6','12','8'],$result['dashboard_values']);test_assert_same([],$result['unsafe_views']);test_assert_same(true,$result['titles_linked']);
    }
];
