<?php
return [
    'document and action slip summary cards appear only for the manager role' => function($root) {
        foreach (['document_ui_fixture.php', 'action_slip_ui_fixture.php'] as $fixture) {
            $output=[];
            exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/'.$fixture).' metrics', $output, $exit);
            test_assert_same(0, $exit);
            test_assert_same(['admin'=>false, 'manager'=>true, 'staff'=>false, 'custodian'=>false, ''=>false], json_decode(implode("\n", $output), true, 512, JSON_THROW_ON_ERROR), $fixture);
        }
    }
];
