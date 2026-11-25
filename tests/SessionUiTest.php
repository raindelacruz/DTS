<?php
return [
    'session view modernization preserves forms CSRF contexts inline behavior and verification fields' => function($root){
        exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/session_ui_fixture.php').' contracts',$output,$exit);
        test_assert_same(0,$exit);$result=json_decode(implode("\n",$output),true,512,JSON_THROW_ON_ERROR);
        test_assert_same(33,$result['cases']);test_assert_same([],$result['failures']);
    },
    'public verification reset link visibility and error handling retain their boundaries' => function($root){
        foreach(['boundaries','production']as$mode){
            $output=[];exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/session_ui_fixture.php').' '.$mode,$output,$exit);
            test_assert_same(0,$exit);$result=json_decode(implode("\n",$output),true,512,JSON_THROW_ON_ERROR);
            test_assert_same($mode==='production',$result['production']);test_assert_same($mode!=='production',$result['development_link']);
            test_assert_same(false,$result['public_private_fields']);test_assert_same(true,$result['authorized_details']);test_assert_same(true,$result['front_controller_prefix']);test_assert_same([],$result['unsafe']);
        }
    }
];
