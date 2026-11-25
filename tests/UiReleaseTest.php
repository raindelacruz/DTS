<?php
return [
    'document and action slip rejection statuses use the shared error tone with visible labels' => function($root) {
        exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/ui_shell_fixture.php').' status-tones',$output,$exit);
        test_assert_same(0,$exit); $state=json_decode(implode("\n",$output),true,512,JSON_THROW_ON_ERROR);
        $dom=new DOMDocument(); @$dom->loadHTML($state['html']); $xp=new DOMXPath($dom);
        test_assert_same(4,$xp->query('//span[contains(@class,"dts-status-error")]')->length);
        $labels=[];foreach($xp->query('//span')as$span)$labels[]=trim($span->textContent);
        test_assert_same(['Returned','Cancelled','Returned','Cancelled'],$labels);
    }
];
