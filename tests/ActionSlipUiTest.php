<?php
return [
    'action slip presentation preserves forms targets filters history and links across roles and states' => function($root) {
        exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/action_slip_ui_fixture.php').' contracts',$output,$exit);
        test_assert_same(0,$exit); $result=json_decode(implode("\n",$output),true,512,JSON_THROW_ON_ERROR);
        test_assert_same(124,$result['cases']); test_assert_same([],$result['failures']);
        foreach(['confirmDivision','confirmUnit','returnSlip','completeStaff','delegateRecipients','finalizeDraft'] as $action) test_assert(in_array('http://localhost/DTS/public/actionSlips/'.$action.'/101',$result['routes'],true),'Missing action '.$action);
    },
    'action slip titles pending names restored values and history escape hostile content' => function($root) {
        exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/action_slip_ui_fixture.php').' presentation',$output,$exit);
        test_assert_same(0,$exit); test_assert_same([],json_decode(implode("\n",$output),true,512,JSON_THROW_ON_ERROR)['unsafe']);
    }
];
