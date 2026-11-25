<?php
return [
    'create view preserves every role-specific named control and restored selection' => function ($root) {
        $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($root . '/tests/support/document_create_fixture.php') . ' payload';
        exec($command, $output, $exit);
        test_assert_same(0, $exit, 'Fixture renderer failed');
        $payload = json_decode(implode("\n", $output), true, 512, JSON_THROW_ON_ERROR);
        foreach (['staff', 'manager', 'parent'] as $role) {
            test_assert_same($payload[$role]['_form.php'], $payload[$role]['_create_form.php'], 'Form controls changed for ' . $role);
            $names = array_column($payload[$role]['_create_form.php'], 'name');
            test_assert(in_array('csrf_token', $names, true));
            test_assert(in_array('attachment', $names, true));
            test_assert(in_array('reference_document_id', $names, true));
            test_assert(in_array($role === 'staff' ? 'manager_recipient_ids[]' : ($role === 'manager' ? 'assigned_staff_ids[]' : 'delegate_department_ids[]'), $names, true));
        }
    }
];
