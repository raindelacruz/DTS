<?php
// CLI-only, synthetic data. Never boots the application or connects to a database.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('APPROOT', dirname(__DIR__, 2).'/app');
define('URLROOT', 'http://localhost/DTS/public');
define('SITENAME', 'NFA Document Tracking System');
define('MAX_ATTACHMENT_SIZE_BYTES', 25*1048576);
function csrfInput() { return '<input type="hidden" name="csrf_token" value="synthetic-slip-token">'; }
function renderServerPagination($meta) { if ($meta) echo '<nav aria-label="Pagination">Page 1 of 2 · <a href="?page=2">Next</a></nav>'; }
const SLIP_UI_ACTIONS = ['receive_department','cancel_draft','finalize_draft','route_department','delegate_division','receive_division','delegate_recipients','receive_unit','delegate_staff','start_staff','complete_staff','confirm_division','confirm_unit','confirm_unit_for_division','complete_unit','complete_division','complete_department','close','return'];
function slipUiData($role='manager', $scenario='none') {
    $_SESSION=['role'=>$role,'department_id'=>1,'user_id'=>11,'fullname'=>'Sample User'];
    $office=['id'=>1,'parent_id'=>null,'division_name'=>'Sample Department'];
    $region=['id'=>2,'parent_id'=>null,'division_name'=>'NFA Region 1 Office'];
    $division=['id'=>3,'parent_id'=>1,'division_name'=>'Sample Division'];
    $person=['id'=>7,'firstname'=>'Sample','middle_initial'=>'Q','lastname'=>'Person','department_name'=>'Sample Division','unit_name'=>'Sample Unit'];
    $slip=['id'=>101,'title'=>'Synthetic action slip for recipient and layout review','slip_number'=>'TEST-DAS-2026-001','status'=>'For Action','required_action'=>'For coordination','current_department_id'=>1,'receiving_department_id'=>1,'current_division_id'=>0,'current_unit_id'=>0,'current_unit_name'=>'','current_division_name'=>'','current_department_name'=>'Sample Department','assigned_staff_name'=>'Sample Q. Person','pending_action_by'=>'Sample Q. Person; Sample Unit Manager','date_received'=>'2026-11-25','deadline'=>'2026-11-26','urgent'=>1,'remarks'=>'Synthetic instructions for review.','attachment'=>'sample.pdf','parent_slip_id'=>99,'parent_slip_number'=>'TEST-DAS-2026-000'];
    $data=['slip'=>$slip,'slips'=>[$slip],'status_counts'=>['For Action'=>2,'Delegated'=>1,'Completed'=>4,'Returned'=>1],'can_create'=>true,'filters'=>['keyword'=>'synthetic','status'=>'For Action','department_id'=>2,'division_id'=>3,'assigned_staff_id'=>7],'statuses'=>['Draft','Released','Received','Delegated','For Action','Completed','Returned','Cancelled'],'departments'=>[$office,$region],'divisions'=>[$division],'child_divisions'=>[$division],'staff'=>[$person],'division_staff'=>[$person],'unit_managers'=>[$person],'action_options'=>['For coordination','For approval'],'next_slip_number'=>'TEST-DAS-2026-002','is_parent_department'=>true,'is_staff_draft'=>$role==='staff','values'=>['title'=>'Synthetic draft','date_received'=>'2026-11-25','urgent'=>1,'deadline'=>'2026-11-26','required_action'=>'For coordination','receiving_level'=>'Staff','assigned_staff_ids'=>[7],'remarks'=>'Synthetic instruction'],'errors'=>[],'actions'=>[],'events'=>[],'completed_staff_assignments'=>[['id'=>41,'staff_name'=>'Sample Q. Person'],['id'=>42,'staff_name'=>'Second Staff Member']],'completed_unit_assignments'=>[['id'=>51,'unit_name'=>'Sample Unit','assignee_name'=>'Sample Unit Manager'],['id'=>52,'unit_name'=>'Second Unit','assignee_name'=>'Second Unit Manager']],'staff_assignment'=>['assigned_by_name'=>'Sample Manager','reviewing_department_name'=>'Sample Division']];
    if (in_array($scenario, SLIP_UI_ACTIONS, true)) $data['actions'][$scenario]=true;
    if ($scenario==='division-draft') { $data['actions']['finalize_draft']=true; $data['slip']['current_division_id']=1; }
    if ($scenario==='unit-staff') $data['actions']=['delegate_staff'=>true,'delegate_staff_to_unit_staff'=>true];
    if ($scenario==='department-staff') $data['actions']=['delegate_staff'=>true,'delegate_staff_to_department_staff'=>true];
    if ($scenario==='parallel-review') $data['actions']=['confirm_division'=>true,'confirm_unit_for_division'=>true,'return'=>true,'return_staff_completion'=>true,'return_unit_completion'=>true];
    if ($scenario==='waiting') $data['division_delegated']=true;
    if ($scenario==='errors') $data['errors']=['title'=>'Enter a title.','attachment'=>'Choose a supported file.'];
    if ($scenario==='returned') { $data['slip']['status']='Returned'; $data['actions']['complete_staff']=true; }
    if ($scenario==='empty-return-staff' || $scenario==='empty-return-unit') { $data['actions']=['return'=>true, $scenario==='empty-return-staff'?'return_staff_completion':'return_unit_completion'=>true]; $data['completed_staff_assignments']=[]; $data['completed_unit_assignments']=[]; }
    for($i=0;$i<12;$i++) $data['events'][]=['id'=>201+$i,'action'=>$i===0?'Completed':'Received','actor_name'=>'Sample User','actor_department_name'=>'Sample Department','to_user_name'=>'Sample Q. Person','to_department_name'=>'Sample Division','attachment'=>$i===0?'output.pdf':'','new_status'=>'For Action','created_at'=>'2026-11-25 '.sprintf('%02d',23-$i).':00:00','remarks'=>'Synthetic history '.$i];
    return $data;
}
function slipUiBody($view, $data, $baseline=false) {
    if ($baseline) {
        // Review/record mode only. Normal contract tests use the committed golden file.
        exec('git -C '.escapeshellarg(dirname(APPROOT)).' show '.escapeshellarg('d78a713:app/views/action_slips/'.$view.'.php'),$lines,$exit);
        if ($exit !== 0) throw new RuntimeException('Phase 2 baseline is required for before screenshots.');
        $source=implode("\n",$lines)."\n";
    } else $source=file_get_contents(APPROOT.'/views/action_slips/'.$view.'.php');
    $source=substr($source,strpos($source,'?>')+2);
    $source=str_replace("<?php require_once APPROOT . '/views/layout/footer.php'; ?>",'',$source);
    ob_start(); eval('?>'.$source); return ob_get_clean();
}
function slipUiContract($html) {
    $dom=new DOMDocument(); @$dom->loadHTML('<?xml encoding="UTF-8">'.$html); $xp=new DOMXPath($dom); $forms=[];
    foreach($xp->query('//form') as $form) {
        $entry=[]; foreach(['action','method','enctype','onsubmit'] as $attr) $entry[$attr]=$form->getAttribute($attr);
        $entry['controls']=[];
        foreach($xp->query('.//*[@name]',$form) as $control) {
            $c=['tag'=>$control->tagName]; foreach(['name','type','value','accept','maxlength'] as $attr) $c[$attr]=$control->getAttribute($attr);
            foreach(['required','checked','disabled','multiple'] as $attr) $c[$attr]=$control->hasAttribute($attr);
            if($control->tagName==='textarea') $c['text']=$control->textContent;
            if($control->tagName==='select') foreach($control->getElementsByTagName('option') as $option) $c['options'][]=[$option->getAttribute('value'),$option->hasAttribute('selected'),$option->getAttribute('data-parent')];
            $entry['controls'][]=$c;
        }
        $entry['buttons']=[]; foreach($xp->query('.//button[@type="submit"]',$form) as $button) $entry['buttons'][]=[$button->getAttribute('onclick'),trim($button->textContent),$button->hasAttribute('disabled')];
        $forms[]=$entry;
    }
    $tables=[]; foreach($xp->query('//table//tbody/tr') as $row) { $cells=[]; foreach($row->getElementsByTagName('td') as $cell) $cells[]=trim($cell->textContent); $tables[]=$cells; }
    $links=[]; foreach($xp->query('//a[@href]') as $link) $links[]=$link->getAttribute('href');
    return ['forms'=>hash('sha256',json_encode($forms)),'tables'=>hash('sha256',json_encode($tables)),'routes'=>array_column($forms,'action'),'links'=>array_values(array_unique($links))];
}
function slipUiCases() {
    $cases=[]; foreach(['admin','manager','staff','custodian'] as $role) {
        $cases[]=[$role,'index','none']; $cases[]=[$role,'create','none']; $cases[]=[$role,'create','errors'];
        foreach(array_merge(['none'],SLIP_UI_ACTIONS,['division-draft','unit-staff','department-staff','parallel-review','waiting','returned','empty-return-staff','empty-return-unit']) as $state) $cases[]=[$role,'view',$state];
    }
    return $cases;
}
function slipUiPage($view,$data,$baseline=false) {
    $body=slipUiBody($view,$data,$baseline); $dtsModule=$baseline?null:'action-slips'; $_GET['url']='actionSlips';
    $header=file_get_contents(APPROOT.'/views/layout/header.php'); $start=strpos($header,"    require_once APPROOT . '/models/Notification.php';"); $end=strpos($header,'    $currentUrl =',$start); $header=substr($header,0,$start).' $headerNotifications=[]; $headerUnreadCount=0; $pageFlashMessages=[];'.substr($header,$end);
    ob_start(); eval('?>'.$header); echo $body; require APPROOT.'/views/layout/footer.php'; $page=ob_get_clean();
    // Keep action URLs for original script selectors, but capture every POST on loopback.
    $page=preg_replace_callback('/<form\b[^>]*method="POST"[^>]*>/i',function($m){$capture=str_contains($m[0],'/actionSlips/store')?'/actionSlips/store':'/captured.php'; return preg_replace('/action="[^"]*"/','action="'.$capture.'"',$m[0]);},$page);
    return $page;
}
set_error_handler(static function($severity,$message,$file,$line){ if(error_reporting()&$severity) throw new ErrorException($message,0,$severity,$file,$line); });
if (($argv[1] ?? '') === 'metrics') {
    $visibility=[];
    foreach (['admin','manager','staff','custodian',''] as $role) {
        $html=slipUiBody('index',slipUiData($role));
        $visibility[$role]=str_contains($html,'class="das-metrics"');
    }
    echo json_encode($visibility,JSON_THROW_ON_ERROR); exit;
}
$mode=$argv[1]??'contracts'; $goldenFile=__DIR__.'/../fixtures/action-slip-ui-contracts.json';
if($mode==='record-contracts' || $mode==='contracts') {
    $golden=$mode==='contracts'?json_decode(file_get_contents($goldenFile),true,512,JSON_THROW_ON_ERROR):[]; $failures=[]; $routes=[];
    foreach(slipUiCases() as [$role,$view,$state]) {
        $data=slipUiData($role,$state); $key="$role/$view/$state"; $contract=slipUiContract(slipUiBody($view,$data,$mode==='record-contracts'));
        $routes=array_merge($routes,array_filter($contract['routes'],fn($route)=>str_contains($route,'/actionSlips/')));
        if($mode==='record-contracts') $golden[$key]=$contract;
        elseif($contract['forms']!==$golden[$key]['forms'] || $contract['tables']!==$golden[$key]['tables'] || array_diff($golden[$key]['links'],$contract['links'])) $failures[]=$key;
    }
    if($mode==='record-contracts') file_put_contents($goldenFile,json_encode($golden,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");
    echo json_encode(['cases'=>count(slipUiCases()),'failures'=>$failures,'routes'=>array_values(array_unique($routes))]); exit;
}
if($mode==='presentation') {
    $unsafe=[]; foreach(['index','create','view'] as $view) {
        $data=slipUiData(); $hostile='<svg onload="alert(1)">'; $data['slip']['title']=$hostile; $data['slip']['pending_action_by']=$hostile; $data['slips']=[$data['slip']]; $data['values']['title']=$hostile; $data['filters']['keyword']=$hostile; $data['events'][0]['remarks']=$hostile;
        $html=slipUiBody($view,$data); if(str_contains($html,'<svg')) $unsafe[]=$view;
    }
    echo json_encode(['unsafe'=>$unsafe]); exit;
}
if(!is_dir($mode)) mkdir($mode,0777,true);
foreach(['index','create','view'] as $view) foreach([false,true] as $before) file_put_contents($mode.'/'.$view.($before?'-before':'').'.html',slipUiPage($view,slipUiData('manager',$view==='view'?'parallel-review':'none'),$before));
foreach(['staff-draft'=>['staff','create','none'],'create-errors'=>['staff','create','errors'],'delegate'=>['manager','view','delegate_recipients'],'finalize'=>['manager','view','division-draft'],'staff-complete'=>['staff','view','complete_staff'],'waiting'=>['manager','view','waiting']] as $name=>[$role,$view,$state]) file_put_contents($mode.'/'.$name.'.html',slipUiPage($view,slipUiData($role,$state)));
file_put_contents($mode.'/router.php','<?php if ($_SERVER["REQUEST_METHOD"] === "POST") { header("Content-Type: application/json"); echo json_encode(["post"=>$_POST,"files"=>array_keys($_FILES)]); return true; } return false;');
echo "Synthetic review pages written.\n";
