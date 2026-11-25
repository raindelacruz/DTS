<?php
// CLI-only presentation fixtures: no application boot, database, credentials or real challenges.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('APPROOT', dirname(__DIR__, 2).'/app');
define('URLROOT', 'http://localhost/DTS/public');
define('SITENAME', 'NFA Document Tracking System');
function csrfInput() { return '<input type="hidden" name="csrf_token" value="synthetic-admin-token">'; }
function renderServerPagination($meta) { if ($meta) echo '<nav aria-label="Pagination">Page 1 of 2 · <a href="?page=2">Next</a></nav>'; }
class AdminSecurity {
    public static $enabled=true;
    public static $calls=[];
    public static function enabled() { return self::$enabled; }
    public static function challenge(&$session,$action,$target,$now) {
        self::$calls[]=[$action,$target]; return 'synthetic-'.$action.'-'.$target;
    }
}
// Render the real helper with a synthetic challenge provider. Its markup is never duplicated here.
$helper=file_get_contents(dirname(APPROOT).'/helpers/auth_helper.php');
$start=strpos($helper,'function adminActionInputs('); $end=strpos($helper,'function requireLogin()',$start);
eval(substr($helper,$start,$end-$start));
function adminUiData($options=[]) {
    $_SESSION=['role'=>'admin','user_id'=>1,'department_id'=>1,'fullname'=>'Sample Administrator'];
    AdminSecurity::$enabled=$options['security'] ?? true; AdminSecurity::$calls=[];
    $department=['id'=>1,'parent_id'=>null,'office_level'=>'department','department_name'=>'Synthetic Department','division_name'=>'Synthetic Main Office','code'=>'TEST','email'=>'office@example.test','division_count'=>2];
    $division=['id'=>3,'parent_id'=>1,'office_level'=>'division','department_name'=>'Synthetic Department','division_name'=>'Synthetic Division A','code'=>'DIV-A','email'=>'division@example.test'];
    $second=$division; $second['id']=4; $second['division_name']='Synthetic Division B'; $second['code']='DIV-B';
    $unit=['id'=>5,'parent_id'=>3,'office_level'=>'unit','division_name'=>'Synthetic Unit A','code'=>'UNIT-A','email'=>'unit@example.test'];
    $unit2=$unit; $unit2['id']=6; $unit2['division_name']='Synthetic Unit B'; $unit2['code']='UNIT-B';
    $user=(object)['id'=>11,'id_number'=>'TEST-001','firstname'=>'Sample','lastname'=>'Employee','email'=>'employee@example.test','role'=>$options['role'] ?? 'manager','status'=>$options['status'] ?? 'active','department_id'=>3,'department_name'=>'Synthetic Division A','mfa_enabled'=>$options['mfa'] ?? true];
    $emptyForm=['values'=>[],'errors'=>[],'message'=>''];
    $data=['users'=>[$user],'user'=>$user,'departments'=>[$department,$division,$second,$unit],'roles'=>['admin'=>'System Admin','manager'=>'Manager','staff'=>'Staff','custodian'=>'Custodian'],'filters'=>['q'=>'Sample','department_id'=>3,'role'=>'manager'],'pagination'=>['page'=>1,'pages'=>2,'total'=>12],'success'=>'','error'=>'','access_history'=>[(object)['created_at'=>'2026-11-25 09:00:00','old_role'=>'staff','new_role'=>'manager','old_department_name'=>'Synthetic Main Office','new_department_name'=>'Synthetic Division A','changed_by_name'=>'Sample Administrator','reason'=>'Synthetic review note']],'registration_review'=>!empty($options['review'])?['decision'=>'pending','reason'=>'Synthetic verification note']:null,'department'=>$department,'department_form'=>['values'=>$department,'errors'=>[],'message'=>''],'divisions'=>[$division,$second],'division_form'=>$emptyForm,'units_by_division'=>[3=>[$unit,$unit2],4=>[]],'unit_forms'=>[3=>$emptyForm,4=>$emptyForm]];
    if(!empty($options['empty'])) { $data['users']=[]; $data['access_history']=[]; $data['divisions']=[]; $data['departments']=[]; $data['pagination']=null; }
    if(!empty($options['errors'])) {
        $key=$options['errors']; $state=['values'=>['division_name'=>'Restored synthetic office','department_name'=>'Restored Department','code'=>'RESTORE','email'=>'restored@example.test'],'errors'=>['code'=>'Enter a unique office code.'],'message'=>'Please correct the highlighted fields.'];
        if($key==='unit') $data['unit_forms'][3]=$state;
        elseif($key==='division') $data['division_form']=$state;
        else $data['department_form']=$state;
    }
    if(!empty($options['feedback'])) { $data['success']='Synthetic success'; $data['error']='Synthetic error'; }
    return $data;
}
function adminUiCases() {
    $cases=[];
    foreach(['users/index','departments/index','departments/create','departments/show'] as $view) foreach([false,true] as $empty) $cases[]=['view'=>$view,'options'=>['empty'=>$empty]];
    foreach(['admin','manager','staff','custodian'] as $role) foreach([false,true] as $security) foreach([false,true] as $mfa) foreach([false,true] as $review) foreach(['active','inactive'] as $status) $cases[]=['view'=>'users/show','options'=>compact('role','security','mfa','review','status')];
    foreach(['department','division','unit'] as $errors) $cases[]=['view'=>'departments/show','options'=>compact('errors')];
    $cases[]=['view'=>'departments/create','options'=>['errors'=>'department']];
    foreach(['users/index','users/show'] as $view) $cases[]=['view'=>$view,'options'=>['feedback'=>true]];
    return $cases;
}
function adminUiBody($view,$data,$before=false) {
    if($view==='departments/index') $data['departments']=array_values(array_filter($data['departments'],fn($office)=>$office['parent_id']===null));
    if($before) {
        exec('git -C '.escapeshellarg(dirname(APPROOT)).' show '.escapeshellarg('ab71afe:app/views/'.$view.'.php'),$lines,$exit);
        if($exit!==0) throw new RuntimeException('Phase 3 baseline is required for recording/before images.');
        $source=implode("\n",$lines)."\n";
    } else $source=file_get_contents(APPROOT.'/views/'.$view.'.php');
    $source=substr($source,strpos($source,'?>')+2);
    $source=str_replace("<?php require_once APPROOT . '/views/layout/footer.php'; ?>",'',$source);
    ob_start(); eval('?>'.$source); return ob_get_clean();
}
function adminUiContract($html) {
    $dom=new DOMDocument(); @$dom->loadHTML('<?xml encoding="UTF-8">'.$html); $xp=new DOMXPath($dom); $forms=[]; $unassociated=[];
    $allControls=$xp->query('//*[@name][self::input or self::select or self::textarea or self::button]');
    foreach($xp->query('//form') as $form) {
        $entry=[]; foreach(['id','action','method','enctype','onsubmit'] as $attr) $entry[$attr]=$form->getAttribute($attr);
        $entry['controls']=[];
        foreach($allControls as $control) {
            $owner=null;
            if($control->hasAttribute('form')) $owner=$control->getAttribute('form') === $form->getAttribute('id') && $form->hasAttribute('id');
            else { $parent=$control->parentNode; while($parent && $parent->nodeName!=='form') $parent=$parent->parentNode; $owner=$parent===$form; }
            if(!$owner) continue;
            $c=['tag'=>$control->tagName];
            foreach(['name','type','value','accept','maxlength','minlength','pattern','inputmode','autocomplete','form'] as $attr) $c[$attr]=$control->getAttribute($attr);
            foreach(['required','checked','disabled','multiple','readonly'] as $attr) $c[$attr]=$control->hasAttribute($attr);
            if($control->tagName==='textarea') $c['text']=$control->textContent;
            if($control->tagName==='select') foreach($control->getElementsByTagName('option') as $option) $c['options'][]=[$option->getAttribute('value'),$option->hasAttribute('selected')];
            $entry['controls'][]=$c;
        }
        $entry['buttons']=[]; foreach($xp->query('.//button[@type="submit"]',$form) as $button) $entry['buttons'][]=[$button->getAttribute('onclick'),trim($button->textContent),$button->hasAttribute('disabled')];
        $forms[]=$entry;
    }
    foreach($allControls as $control) if($control->hasAttribute('form') && !$xp->query('//form[@id="'.$control->getAttribute('form').'"]')->length) $unassociated[]=$control->getAttribute('name');
    $tables=[]; foreach($xp->query('//table//tbody/tr') as $row) { $cells=[]; foreach($row->getElementsByTagName('td') as $cell) $cells[]=trim($cell->textContent); $tables[]=$cells; }
    $links=[]; foreach($xp->query('//a[@href]') as $link) $links[]=$link->getAttribute('href');
    return ['forms'=>hash('sha256',json_encode($forms)),'tables'=>hash('sha256',json_encode($tables)),'links'=>array_values(array_unique($links)),'unassociated'=>$unassociated,'challenge_calls'=>AdminSecurity::$calls,'routes'=>array_column($forms,'action')];
}
function adminUiPage($view,$options=[],$before=false) {
    $data=adminUiData($options); $body=adminUiBody($view,$data,$before); $dtsModule=$before?null:'administration'; $_GET['url']=explode('/',$view)[0];
    $header=file_get_contents(APPROOT.'/views/layout/header.php'); $start=strpos($header,"    require_once APPROOT . '/models/Notification.php';"); $end=strpos($header,'    $currentUrl =',$start); $header=substr($header,0,$start).' $headerNotifications=[]; $headerUnreadCount=0; $pageFlashMessages=[];'.substr($header,$end);
    ob_start(); eval('?>'.$header); echo $body; require APPROOT.'/views/layout/footer.php'; $page=ob_get_clean();
    return preg_replace_callback('/<form\b[^>]*method="POST"[^>]*>/i',fn($m)=>preg_replace('/action="[^"]*"/','action="/captured.php"',$m[0]),$page);
}
set_error_handler(static function($severity,$message,$file,$line){if(error_reporting()&$severity) throw new ErrorException($message,0,$severity,$file,$line);});
$mode=$argv[1]??'contracts'; $goldenFile=__DIR__.'/../fixtures/admin-ui-contracts.json';
if($mode==='contracts' || $mode==='record-contracts') {
    $golden=$mode==='contracts'?json_decode(file_get_contents($goldenFile),true,512,JSON_THROW_ON_ERROR):[]; $failures=[]; $routes=[];
    foreach(adminUiCases() as $index=>$case) {
        $data=adminUiData($case['options']); $current=adminUiContract(adminUiBody($case['view'],$data,$mode==='record-contracts')); $key=$index.':'.$case['view']; $routes=array_merge($routes,$current['routes']);
        if($mode==='record-contracts') $golden[$key]=$current;
        elseif($current['forms']!==$golden[$key]['forms'] || $current['tables']!==$golden[$key]['tables'] || $current['challenge_calls']!==$golden[$key]['challenge_calls'] || array_diff($golden[$key]['links'],$current['links']) || $current['unassociated']) $failures[]=$key;
    }
    if($mode==='record-contracts') file_put_contents($goldenFile,json_encode($golden,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
    echo json_encode(['cases'=>count(adminUiCases()),'failures'=>$failures,'routes'=>array_values(array_unique($routes))]); exit;
}
if($mode==='presentation') {
    $unsafe=[]; foreach(['users/index','users/show','departments/index','departments/create','departments/show'] as $view) {
        $data=adminUiData(['feedback'=>true,'review'=>true,'errors'=>'department']); $hostile='<svg onload="alert(1)">';
        $data['user']->firstname=$hostile; $data['filters']['q']=$hostile; $data['success']=$hostile; $data['error']=$hostile; $data['access_history'][0]->reason=$hostile; $data['registration_review']['reason']=$hostile;
        $data['department']['department_name']=$hostile; $data['departments'][0]['department_name']=$hostile; $data['department_form']['values']['department_name']=$hostile; $data['department_form']['errors']['code']=$hostile; $data['divisions'][0]['division_name']=$hostile;
        if(str_contains(adminUiBody($view,$data),'<svg')) $unsafe[]=$view;
    }
    $data=adminUiData(); $userHtml=adminUiBody('users/show',$data);
    $dom=new DOMDocument(); @$dom->loadHTML($userHtml); $xp=new DOMXPath($dom);
    $protectedEnrollment=$xp->query('//form[@data-dts-form or @data-dts-unsaved]')->length;
    $data=adminUiData(); $officeHtml=adminUiBody('departments/show',$data);
    $officeDom=new DOMDocument(); @$officeDom->loadHTML($officeHtml); $officeXp=new DOMXPath($officeDom);
    echo json_encode(['unsafe'=>$unsafe,'protected_enrollment'=>$protectedEnrollment,'external_controls'=>$officeXp->query('//input[@form]')->length]); exit;
}
if(!is_dir($mode)) mkdir($mode,0777,true);
foreach(['users/index','users/show','departments/index','departments/create','departments/show'] as $view) foreach([false,true] as $before) file_put_contents($mode.'/'.str_replace('/','-',$view).($before?'-before':'').'.html',adminUiPage($view,[],$before));
foreach(['users-review'=>['users/show',['review'=>true]],'users-unprotected'=>['users/show',['security'=>false]],'department-errors'=>['departments/create',['errors'=>'department']],'unit-errors'=>['departments/show',['errors'=>'unit']],'departments-empty'=>['departments/show',['empty'=>true]]] as $name=>[$view,$options]) file_put_contents($mode.'/'.$name.'.html',adminUiPage($view,$options));
file_put_contents($mode.'/router.php','<?php if ($_SERVER["REQUEST_METHOD"] === "POST") { header("Content-Type: application/json"); echo json_encode(["post"=>$_POST]); return true; } return false;');
echo "Synthetic admin review pages written.\n";
