<?php
return [
    'administrative presentation preserves protected forms and office row associations' => function($root) {
        exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/admin_ui_fixture.php').' contracts',$output,$exit);
        test_assert_same(0,$exit); $result=json_decode(implode("\n",$output),true,512,JSON_THROW_ON_ERROR);
        test_assert_same(78,$result['cases']); test_assert_same([],$result['failures']);
        foreach(['/users/updateUserPassword/11','/users/updateRole/11','/users/updateStatus/11','/users/updateDepartment/11','/users/resetMfa/11','/departments/updateDivision/3','/departments/updateUnit/6','/departments/addUnit/4'] as $route) test_assert(in_array('http://localhost/DTS/public'.$route,$result['routes'],true),'Missing route '.$route);
    },
    'administrative views escape restored data and keep protected forms outside generic form snapshots' => function($root) {
        exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/admin_ui_fixture.php').' presentation',$output,$exit);
        test_assert_same(0,$exit); $result=json_decode(implode("\n",$output),true,512,JSON_THROW_ON_ERROR);
        test_assert_same([],$result['unsafe']); test_assert_same(0,$result['protected_enrollment']); test_assert_same(12,$result['external_controls']);
    }
];
