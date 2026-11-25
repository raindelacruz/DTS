<?php
return [
    'shared shell preserves role navigation active routes POST logout and CSRF' => function ($root) {
        exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/ui_shell_fixture.php').' inspect',$output,$exit);
        test_assert_same(0,$exit,'Shell fixture failed');
        $roles=json_decode(implode("\n",$output),true,512,JSON_THROW_ON_ERROR);
        foreach($roles as $role=>$routes)foreach($routes as $route=>$state){
            test_assert_same($role==='admin'?9:7,count($state['links']),$role.' navigation count');
            $links=array_column($state['links'],'url');
            test_assert_same($role==='admin',in_array('http://localhost/DTS/public/users',$links,true));
            test_assert_same($role==='admin',in_array('http://localhost/DTS/public/departments',$links,true));
            $active=array_values(array_filter($state['links'],fn($link)=>$link['current']==='page'));
            $visible=!in_array($route,['users','departments'],true)||$role==='admin';
            test_assert_same($visible?1:0,count($active),'Active route '.$role.' '.$route);
            if($visible)test_assert_same('http://localhost/DTS/public/'.$route,$active[0]['url']);
            foreach($state['forms'] as $form){test_assert_same('POST',$form['method']);test_assert_same(1,$form['csrf']);test_assert_same('http://localhost/DTS/public/auth/logout',$form['action']);}
            test_assert_same(1,$state['skip']);
        }
    },
    'shared presentation escapes labels errors and rejects unsafe action URLs' => function ($root) {
        exec(escapeshellarg(PHP_BINARY).' '.escapeshellarg($root.'/tests/support/ui_shell_fixture.php').' components',$output,$exit);
        test_assert_same(0,$exit);$state=json_decode(implode("\n",$output),true,512,JSON_THROW_ON_ERROR);
        foreach(['unsafe_url','protocol_relative','backslash_url'] as $key)test_assert_same('#',$state[$key]);
        test_assert_same('http://localhost/DTS/public/users',$state['safe_url']);
        $dom=new DOMDocument();@$dom->loadHTML($state['html']);$xp=new DOMXPath($dom);
        test_assert_same(0,$xp->query('//script|//img|//svg|//*[@onclick]')->length);
        test_assert(str_contains($state['html'],'&lt;script&gt;unsafe&lt;/script&gt;'));
        test_assert_same(1,$xp->query('//*[@role="alert"]')->length);
    }
];
