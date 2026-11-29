<?php
// CLI-only synthetic rendering and contract comparisons. No database/session/application boot.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('APPROOT', dirname(__DIR__,2).'/app');
define('URLROOT','http://localhost/DTS/public');
define('SITENAME','NFA Document Tracking System');
define('MAX_ATTACHMENT_SIZE_MB',25);define('MAX_ATTACHMENT_SIZE_BYTES',25*1048576);
function csrfInput(){return '<input type="hidden" name="csrf_token" value="synthetic-document-token">';}
function renderServerPagination($meta){if(empty($meta)||($meta['pages']??1)<=1)return;$query=$_GET;echo '<nav aria-label="Pagination" class="d-flex justify-content-between align-items-center mt-3"><span class="text-muted small">Page '.(int)$meta['page'].' of '.(int)$meta['pages'].' · '.(int)$meta['total'].' records</span><span class="d-flex gap-2">';foreach([['Previous',$meta['page']-1,$meta['page']>1],['Next',$meta['page']+1,$meta['page']<$meta['pages']]] as [$label,$target,$enabled]){$query['page']=$target;echo $enabled?'<a class="btn btn-sm btn-outline-secondary" href="?'.htmlspecialchars(http_build_query($query),ENT_QUOTES,'UTF-8').'">'.$label.'</a>':'<span class="btn btn-sm btn-outline-secondary disabled">'.$label.'</span>';}echo '</span></nav>';}
function documentUiData($role='staff',$scenario='released'){
    $_SESSION=['user_id'=>11,'department_id'=>1,'role'=>$role,'fullname'=>'Sample User'];
    $office=['id'=>1,'parent_id'=>null,'division_name'=>'Sample Department A'];
    $region=['id'=>2,'parent_id'=>null,'division_name'=>'NFA Region 1 Office'];
    $division=['id'=>3,'parent_id'=>1,'division_name'=>'Sample Division'];
    $person=['id'=>7,'firstname'=>'Sample','middle_initial'=>'Q','lastname'=>'Person','unit_name'=>'Sample Unit','department_name'=>'Sample Unit','division_name'=>'Sample Unit'];
    $document=['id'=>101,'prefix'=>'TEST-2026-001','title'=>'Synthetic document with a long title for layout and wrapping verification','type'=>'Memorandum','particulars'=>'Synthetic particulars for presentation review.','created_at'=>'2026-11-25 09:00:00','released_at'=>'2026-11-25 10:00:00','status'=>'Released','origin_department_id'=>1,'destination_department_id'=>2,'created_by'=>11,'attachment'=>'sample.pdf'];
    $data=['document'=>$document,'documentData'=>$document,'formAction'=>URLROOT.'/documents/update/101','cancelUrl'=>URLROOT.'/documents/show/101','submitLabel'=>'Save Document','showAttachmentHint'=>true,'nextPrefix'=>'','departments'=>[$office,$region,$division],'childDepartments'=>[$division],'divisionStaff'=>[$person],'divisionManagers'=>[$person],'unitManagers'=>[$person],'selectedToDepartmentIds'=>[2],'selectedCcDepartmentIds'=>[1],'selectedDelegateDepartmentIds'=>[3],'selectedManagerIds'=>[7],'selectedStaffIds'=>[7],'selectedThruDepartmentId'=>1,'isDivisionManager'=>$role==='manager','canSendToDivisionManagers'=>$role==='staff','referenceDocuments'=>[['id'=>102,'prefix'=>'TEST-2026-002','title'=>'Related synthetic document']],'errors'=>[],'formMessage'=>'','formValues'=>['department_ids'=>[2,3],'urgent'=>1,'action_type'=>'For coordination','deadline_date'=>'2026-11-26','instruction'=>'Synthetic forwarding instruction'],'routeRole'=>['route_type'=>'TO','is_cleared'=>0],'isManager'=>$role==='manager','isParentDepartment'=>true,'managerStaffHandled'=>false,'managerAcknowledged'=>false,'managerThruCleared'=>false,'managerCcNoted'=>false,'thruCleared'=>false,'hasDelegatedChild'=>false,'isDivisionManagerRouteForStaff'=>false,'internalAssignment'=>null,'unitAssignment'=>null,'openReturn'=>null,'referencedDocument'=>['id'=>102,'prefix'=>'TEST-2026-002','title'=>'Related synthetic document'],'recipientActionDetails'=>['context'=>'incoming','from_department_name'=>'Sample Office','to_department_name'=>'Sample Office B','urgent'=>'Yes','deadline'=>'2026-11-26','action'=>'For coordination','instruction'=>'Synthetic action instruction'],'returnIssueOptions'=>['Incorrect attachment','Missing page','Wrong file','Unreadable file'],'routing'=>['THRU'=>[['division_name'=>'Sample Department A','is_cleared'=>0,'status'=>'Released']],'TO'=>[['division_name'=>'NFA Region 1 Office','is_cleared'=>0,'status'=>'Released']],'CC'=>[],'DELEGATE'=>[]],'attachmentHistory'=>[['old_filename'=>'previous.pdf','new_filename'=>'sample.pdf','uploaded_by_name'=>'Sample User','uploaded_at'=>'2026-11-25 09:00:00','replacement_reason'=>'Synthetic correction','return_id'=>1,'return_reason'=>'Wrong file','is_active'=>1]],'logs'=>[]];
    foreach(['canReleaseOffice','canReturnDocument','canReplaceReturnedAttachment','canReReleaseReturnedDocument','canDelegateInternally','canDelegateToUnit','canManagerReturnDocument','canManagerCompleteDocument','canReceiveInternalAssignment','canCompleteInternalAssignment','canReturnInternalAssignment','canConfirmInternalAssignment','canReturnUnitAssignment','canConfirmUnitAssignment'] as $flag)$data[$flag]=false;
    for($i=0;$i<12;$i++)$data['logs'][]=['action'=>$i===0?'Internal Assignment Completed':'Received','user_name'=>'Sample User','department_name'=>'Sample Department','timestamp'=>'2026-11-25 '.sprintf('%02d',23-$i).':00:00','remarks'=>$i===0?"Synthetic remarks\nAttachment: output.pdf":'Synthetic remarks '.$i];
    if($scenario==='draft'){$data['document']['status']='Draft';$data['canReleaseOffice']=true;}
    if($scenario==='thru'){$data['routeRole']['route_type']='THRU';$data['managerAcknowledged']=true;}
    if($scenario==='cc'){$data['routeRole']['route_type']='CC';$data['managerAcknowledged']=true;}
    if($scenario==='manager-receive')$data['managerStaffHandled']=true;
    if($scenario==='correct'){$data['document']['status']='Returned';$data['canReplaceReturnedAttachment']=true;$data['canReReleaseReturnedDocument']=true;$data['openReturn']=['returned_by_name'=>'Sample User','returned_department_name'=>'Sample Office','returned_at'=>'2026-11-25 10:00:00','return_reason'=>'Correction','attachment_issue'=>'Wrong file','remarks'=>'Synthetic return'];}
    if($scenario==='return')$data['canReturnDocument']=true;
    if($scenario==='delegate'){$data['canDelegateInternally']=true;$data['canDelegateToUnit']=true;}
    if($scenario==='manager-action'){$data['canManagerReturnDocument']=true;$data['canManagerCompleteDocument']=true;}
    if($scenario==='staff-action'){$data['canReceiveInternalAssignment']=true;$data['canCompleteInternalAssignment']=true;}
    if($scenario==='review'){$data['canReturnInternalAssignment']=true;$data['canConfirmInternalAssignment']=true;$data['canReturnUnitAssignment']=true;$data['canConfirmUnitAssignment']=true;}
    if($scenario==='forward'){$data['managerAcknowledged']=true;$data['routeRole']['is_cleared']=1;}
    $data['documentData']=$data['document']+['reference_document_id'=>102];
    $data['data']=['title'=>'Incoming Documents','empty_message'=>'No incoming documents found.','documents'=>[$data['document']],'types'=>['Memorandum','Letter'],'filters'=>['keyword'=>'sample','status'=>'Released','type'=>'Memorandum','date_from'=>'2026-11-01','date_to'=>'2026-11-25'],'total_documents'=>13,'status_counts'=>['Released'=>3,'Re-released'=>2,'Draft'=>4,'Received'=>4],'pagination'=>['page'=>1,'pages'=>2,'total'=>13,'per_page'=>10],'total'=>24,'pending'=>6,'completed'=>12,'department_docs'=>8];
    return $data;
}
function documentUiBaseline(){
    $out=sys_get_temp_dir().'/dts-phase2-contract-baseline';if(!is_dir($out))mkdir($out,0777,true);
    foreach(['documents/_form.php','documents/create.php','documents/edit.php','documents/forward.php','documents/view.php','documents/index.php','documents/incoming.php','documents/outgoing.php','dashboard/index.php','layout/header.php','layout/footer.php'] as $view){$file=$out.'/'.$view;if(!is_dir(dirname($file)))mkdir(dirname($file),0777,true);exec('git -C '.escapeshellarg(dirname(APPROOT)).' show '.escapeshellarg('d80faa5:app/views/'.$view),$lines,$exit);if($exit!==0)throw new RuntimeException('Baseline unavailable');file_put_contents($file,implode("\n",$lines)."\n");$lines=[];}
    return $out;
}
function documentUiBody($view,$variables,$baseline=null){
    extract($variables);$source=file_get_contents(($baseline?:APPROOT.'/views').'/'.$view);
    $end=strpos($source,'?>');if($end!==false&&str_contains(substr($source,0,$end),'/views/layout/header.php'))$source=substr($source,$end+2);
    $source=str_replace("<?php require_once APPROOT . '/views/layout/footer.php'; ?>",'',$source);
    if($baseline){$fixturePartial=$baseline.'/documents/_form.php';$source=str_replace("require APPROOT . '/views/documents/_form.php';",'require $fixturePartial;',$source);}
    ob_start();eval('?>'.$source);return ob_get_clean();
}
function documentUiContract($html){
    $dom=new DOMDocument();@$dom->loadHTML('<?xml encoding="UTF-8">'.$html);$xp=new DOMXPath($dom);$forms=[];
    foreach($xp->query('//form') as $form){$entry=[];foreach(['action','method','enctype','onsubmit'] as $attr)$entry[$attr]=$form->getAttribute($attr);$entry['controls']=[];
        foreach($xp->query('.//*[@name]',$form) as $control){$c=[];foreach(['name','type','value','accept'] as $attr)$c[$attr]=$control->getAttribute($attr);$c['tag']=$control->tagName;$c['required']=$control->hasAttribute('required');$c['checked']=$control->hasAttribute('checked');if($control->tagName==='textarea')$c['text']=$control->textContent;if($control->tagName==='select'){foreach($control->getElementsByTagName('option') as $option)$c['options'][]=[$option->getAttribute('value'),$option->hasAttribute('selected')];}$entry['controls'][]=$c;}
        $entry['buttons']=[];foreach($xp->query('.//button[@type="submit"]',$form) as $button)$entry['buttons'][]=[$button->getAttribute('onclick'),trim($button->textContent),$button->hasAttribute('disabled')];$forms[]=$entry;}
    $links=[];foreach($xp->query('//a[@href]') as $link)$links[]=$link->getAttribute('href');
    $history=[];foreach($xp->query('//table[.//th[text()="Remarks"]]//tbody/tr') as $row){$cells=[];foreach($row->getElementsByTagName('td') as $cell)$cells[]=trim($cell->textContent);$history[]=$cells;}
    return ['forms'=>$forms,'links'=>array_values(array_unique($links)),'history'=>$history];
}
function documentUiPage($view,$variables,$baseline=null){
    $body=documentUiBody($view,$variables,$baseline);$enhancedDocumentCreate=$view==='documents/create.php';$dtsModule=$enhancedDocumentCreate?null:(str_starts_with($view,'dashboard/')?'dashboard':'documents');$dtsDocumentDetail=$view==='documents/view.php';$currentUrl=$view==='documents/view.php'?'documents/show/101':($view==='dashboard/index.php'?'dashboard':($view==='documents/index.php'?'documents':str_replace('.php','',$view)));
    $header=file_get_contents(($baseline?:APPROOT.'/views').'/layout/header.php');$start=strpos($header,"    require_once APPROOT . '/models/Notification.php';");$end=strpos($header,'    $currentUrl =',$start);$header=substr($header,0,$start).' $headerNotifications=[];$headerUnreadCount=0;$pageFlashMessages=[];' .substr($header,$end);$_GET['url']=$currentUrl;
    ob_start();eval('?>'.$header);echo $body;require ($baseline?:APPROOT.'/views').'/layout/footer.php';$page=ob_get_clean();
    // Browser fixtures capture mutations on loopback; no DTS controller receives a submission.
    return preg_replace_callback('/<form\b[^>]*\bmethod="POST"[^>]*>/i',static function($match){$tag=$match[0];return preg_match('/\baction="[^"]*"/',$tag)?preg_replace('/\baction="[^"]*"/','action="/submitted.php"',$tag):str_replace('<form','<form action="/submitted.php"',$tag);},$page);
}
set_error_handler(static function($severity,$message,$file,$line){if(error_reporting()&$severity)throw new ErrorException($message,0,$severity,$file,$line);});
if (($argv[1] ?? '') === 'metrics') {
    $visibility=[];
    foreach (['admin','manager','staff','custodian',''] as $role) {
        $html=documentUiBody('documents/index.php',documentUiData($role));
        $visibility[$role]=str_contains($html,'class="dts-metrics"');
    }
    echo json_encode($visibility,JSON_THROW_ON_ERROR); exit;
}
$baseline=in_array($argv[1] ?? '',['contracts','presentation'],true)?null:documentUiBaseline();
if(in_array($argv[1]??'', ['contracts','record-contracts'],true)){
    $record=($argv[1]??'')==='record-contracts';
    $expected=$record?['baseline_commit'=>'d80faa5','cases'=>[]]:json_decode(file_get_contents(dirname(__DIR__).'/fixtures/document-ui-contracts.json'),true,512,JSON_THROW_ON_ERROR);
    $cases=[];
    foreach(['admin','manager','staff','custodian'] as $role)foreach(['draft','released','thru','cc','manager-receive','correct','return','delegate','manager-action','staff-action','review','forward'] as $scenario)$cases[]=[$role.':'.$scenario,'documents/view.php',documentUiData($role,$scenario)];
    foreach(['staff','manager','custodian'] as $role)foreach(['documents/edit.php','documents/forward.php'] as $view)$cases[]=[$role.':'.$view,$view,documentUiData($role)];
    foreach(['documents/index.php','documents/incoming.php','documents/outgoing.php'] as $view)$cases[]=[$view,$view,documentUiData()];
    $failures=[];$actionUrls=[];
    foreach($cases as [$key,$view,$vars]){
        $_SESSION=['user_id'=>11,'department_id'=>1,'role'=>str_contains($key,':')?strtok($key,':'):'staff','fullname'=>'Sample User'];
        $_GET=$vars['data']['filters'];
        $contract=documentUiContract(documentUiBody($view,$vars,$record?$baseline:null));
        $signature=['forms'=>hash('sha256',json_encode($contract['forms'],JSON_THROW_ON_ERROR)),'history'=>hash('sha256',json_encode($contract['history'],JSON_THROW_ON_ERROR)),'links'=>$contract['links']];
        if($record)$expected['cases'][$key]=$signature;
        elseif(!isset($expected['cases'][$key])||$signature['forms']!==$expected['cases'][$key]['forms']||$signature['history']!==$expected['cases'][$key]['history']||array_diff($expected['cases'][$key]['links'],$signature['links']))$failures[]=$key;
        foreach($contract['forms'] as $form)$actionUrls[]=$form['action'];
    }
    if($record){file_put_contents($argv[2],json_encode($expected,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n");echo 'Recorded prior-version contracts.';}
    else echo json_encode(['cases'=>count($cases),'failures'=>$failures,'action_urls'=>array_values(array_unique($actionUrls))],JSON_THROW_ON_ERROR);
    exit;
}
if(($argv[1]??'')==='presentation'){
    $vars=documentUiData();$dashboard=documentUiBody('dashboard/index.php',$vars);$dom=new DOMDocument();@$dom->loadHTML($dashboard);$xp=new DOMXPath($dom);$values=[];foreach($xp->query('//*[contains(concat(" ",normalize-space(@class)," ")," dts-metric ")]/strong') as $value)$values[]=trim($value->textContent);
    $injection='<svg onload="alert(1)">unsafe</svg>';$vars['data']['documents'][0]['title']=$injection;$vars['data']['filters']['keyword']=$injection;$vars['document']['title']=$injection;$vars['document']['particulars']=$injection;$vars['documentData']['title']=$injection;$vars['documentData']['particulars']=$injection;$vars['formValues']['instruction']=$injection;$vars['logs'][0]['remarks']=$injection;
    $unsafe=[];$linked=true;foreach(['documents/index.php','documents/incoming.php','documents/outgoing.php','documents/view.php','documents/edit.php','documents/forward.php'] as $view){$html=documentUiBody($view,$vars);$dom=new DOMDocument();@$dom->loadHTML($html);$xp=new DOMXPath($dom);if($xp->query('//svg|//*[@onload]')->length)$unsafe[]=$view;if(in_array($view,['documents/index.php','documents/incoming.php','documents/outgoing.php'],true)&&$xp->query('//a[contains(@class,"dts-document-title")][contains(@href,"/documents/show/101")]')->length!==1)$linked=false;}
    echo json_encode(['dashboard_values'=>$values,'unsafe_views'=>$unsafe,'titles_linked'=>$linked],JSON_THROW_ON_ERROR);exit;
}
if(!empty($argv[1])){
    $out=$argv[1];if(!is_dir($out))mkdir($out,0777,true);
    foreach(['dashboard/index.php'=>'dashboard','documents/index.php'=>'documents','documents/incoming.php'=>'incoming','documents/outgoing.php'=>'outgoing','documents/create.php'=>'create','documents/edit.php'=>'edit','documents/forward.php'=>'forward','documents/view.php'=>'detail'] as $view=>$name){$vars=documentUiData($view==='documents/view.php'?'manager':'staff',$view==='documents/view.php'?'delegate':'released');if($name==='outgoing')$vars['data']['title']='Outgoing Documents';if($name==='create'){$vars['nextPrefix']='CPMSD-ICTSD-2026-11-013';$vars['submitLabel']='Create Document';$vars['showAttachmentHint']=false;$vars['formAction']=URLROOT.'/documents/store';}$_GET=$vars['data']['filters'];file_put_contents($out.'/'.$name.'.html',documentUiPage($view,$vars));file_put_contents($out.'/'.$name.'-before.html',documentUiPage($view,$vars,$baseline));}
    $vars=documentUiData('manager','correct');file_put_contents($out.'/correct.html',documentUiPage('documents/view.php',$vars));
    $vars=documentUiData('staff');$vars['errors']=['title'=>'Title is required.','manager_recipient_ids'=>'Choose an eligible manager.'];$vars['formMessage']='Please correct the highlighted fields.';$vars['documentData']['title']='';file_put_contents($out.'/edit-errors.html',documentUiPage('documents/edit.php',$vars));
    file_put_contents($out.'/submitted.php','<?php header("Content-Type: text/html; charset=utf-8"); echo "<h1>Synthetic submission captured</h1><pre>".htmlspecialchars(json_encode($_POST),ENT_QUOTES,"UTF-8")."</pre>";');
    echo 'Synthetic document review pages generated.';
}
