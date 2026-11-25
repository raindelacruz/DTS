<?php
// CLI-only synthetic session/authentication presentation. No application boot or account operations.
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
define('APPROOT',dirname(__DIR__,2).'/app');
define('URLROOT','http://localhost/DTS/public');
define('SITENAME','NFA Document Tracking System');
define('PASSWORD_MIN_LENGTH',12);
define('APP_ENV',($argv[1]??'')==='production'?'production':'development');
$sessionCsrfContexts=[];
function csrfInput($context=null){global $sessionCsrfContexts;$sessionCsrfContexts[]=$context??'default';return '<input type="hidden" name="csrf_token" value="synthetic-session-token">';}
function sessionUiData($state='normal'){
    global $sessionCsrfContexts;$sessionCsrfContexts=[];
    $_SESSION=['user_id'=>11,'department_id'=>1,'role'=>'staff','fullname'=>'Sample Employee'];
    if($state==='anonymous')$_SESSION=[];
    $data=['values'=>['id_number'=>'TEST-001','department_id'=>'1','firstname'=>'Sample','lastname'=>'Employee','email'=>'employee@example.test'],'errors'=>[],'error'=>'','success'=>'','message'=>'','invitation_required'=>$state==='invitation','departments'=>[['id'=>1,'division_name'=>'Synthetic Department','office_level'=>'department'],['id'=>2,'division_name'=>'NFA Region 1 Office','office_level'=>'department']],'user'=>(object)['firstname'=>'Sample','lastname'=>'Employee','id_number'=>'TEST-001','role'=>'staff','status'=>'active','department_name'=>'Synthetic Department','mfa_enabled'=>$state!=='mfa-off'],'password_message'=>'','password_errors'=>[]];
    $variables=['data'=>$data,'error'=>'','message'=>'','disabled'=>false,'developmentResetUrl'=>'','reset'=>true,'rememberDeviceDays'=>30,'qrCodeDataUri'=>'','secret'=>'JBSWY3DPEHPK3PXP','provisioningUri'=>'otpauth://totp/DTS:Synthetic?secret=JBSWY3DPEHPK3PXP&issuer=DTS','document'=>['prefix'=>'TEST-2026-001','title'=>'Synthetic verification record','type'=>'Memorandum','origin_division'=>'Synthetic Department','destination_division'=>'Private destination marker','created_at'=>'2026-11-25 09:00:00','released_at'=>'2026-11-25 10:00:00','status'=>'Released','particulars'=>'Private particulars marker'],'showFullDetails'=>$state==='authorized'];
    if(in_array($state,['errors','invitation-errors'],true)){$variables['data']['errors']=['id_number'=>'Enter your ID number.','password'=>'Check the password.','email'=>'Enter a valid email address.'];$variables['data']['message']='Please correct the highlighted fields.';$variables['data']['invitation_required']=$state==='invitation-errors';$variables['error']='Synthetic verification error.';}
    if($state==='profile-errors'){$variables['data']['errors']=['email'=>'Enter a valid email address.'];$variables['data']['message']='Check the profile fields.';}
    if($state==='password-errors'){$variables['data']['password_errors']=['current_password'=>'Check your current password.','new_password'=>'Use the required password length.'];$variables['data']['password_message']='Check the password fields.';}
    if($state==='feedback'){$variables['data']['success']='Synthetic success';$variables['data']['error']='Synthetic error';}
    if($state==='disabled'){$variables['disabled']=true;$variables['message']='Forgot password is temporarily disabled.';}
    if(in_array($state,['sent','development'],true)){$variables['message']='If the address belongs to an active account, password-reset instructions have been sent.';if($state==='development')$variables['developmentResetUrl']=URLROOT.'/auth/resetPassword/synthetic-token';}
    if(in_array($state,['invalid','expired','unavailable'],true)){$variables['reset']=false;$variables['error']=$state==='unavailable'?'Your password could not be reset right now. Please try again later or contact your system administrator.':'This password-reset link is invalid or expired.';$variables['document']=null;}
    if($state==='qr-image')$variables['qrCodeDataUri']='data:image/svg+xml;base64,'.base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160"><rect x="20" y="20" width="120" height="120" fill="#115e59"/></svg>');
    if($state==='long'){$variables['data']['user']->department_name=str_repeat('Synthetic office ',12);$variables['document']['title']=str_repeat('Synthetic document title ',12);}
    return $variables;
}
function sessionUiSource($view,$before=false){
    if($before){$path=$view==='errors/server'?'public/index.php':'app/views/'.$view.'.php';exec('git -C '.escapeshellarg(dirname(APPROOT)).' show '.escapeshellarg('5799570:'.$path),$lines,$exit);if($exit!==0)throw new RuntimeException('Phase 4 baseline is required for before/record mode.');$source=implode("\n",$lines)."\n";}
    else $source=file_get_contents(APPROOT.'/views/'.$view.'.php');
    if($view==='errors/server'&&$before){$start=strpos($source,'<!DOCTYPE html>');$end=strrpos($source,'<?php');$source=substr($source,$start,$end-$start);}
    return str_replace("\r\n","\n",$source);
}
function sessionUiBody($view,$variables,$before=false){
    extract($variables);$source=sessionUiSource($view,$before);
    if($view==='users/profile'){$source=substr($source,strpos($source,'?>')+2);$source=str_replace("<?php require_once APPROOT . '/views/layout/footer.php'; ?>",'',$source);}
    ob_start();eval('?>'.$source);return ob_get_clean();
}
function sessionUiPage($view,$state='normal',$before=false){
    $variables=sessionUiData($state);$body=sessionUiBody($view,$variables,$before);
    if($view==='users/profile'){$dtsModule=$before?null:'profile';$_GET['url']='users/profile';$header=file_get_contents(APPROOT.'/views/layout/header.php');$start=strpos($header,"    require_once APPROOT . '/models/Notification.php';");$end=strpos($header,'    $currentUrl =',$start);$header=substr($header,0,$start).' $headerNotifications=[]; $headerUnreadCount=0; $pageFlashMessages=[];'.substr($header,$end);ob_start();eval('?>'.$header);echo $body;require APPROOT.'/views/layout/footer.php';$body=ob_get_clean();}
    // Never send a fixture form to application controllers or issue real auth requests.
    return preg_replace_callback('/<form\b[^>]*method="post"[^>]*>/i',function($m){return preg_match('/action="[^"]*"/',$m[0])?preg_replace('/action="[^"]*"/','action="/captured.php"',$m[0]):str_replace('<form','<form action="/captured.php"',$m[0]);},$body);
}
function sessionUiCases(){
    $cases=[];foreach(['normal','errors','feedback'] as $state)$cases[]=['auth/login',$state];
    foreach(['normal','invitation','errors','invitation-errors'] as $state)$cases[]=['auth/register',$state];
    foreach(['normal','errors'] as $state)$cases[]=['auth/mfa',$state];
    foreach(['normal','qr-image','errors'] as $state)$cases[]=['auth/mfa_setup',$state];
    foreach(['normal','disabled','sent','development'] as $state)$cases[]=['auth/forgot_password',$state];
    foreach(['normal','errors','invalid','expired','unavailable'] as $state)$cases[]=['auth/reset_password',$state];
    foreach(['normal','mfa-off','profile-errors','password-errors','feedback','long'] as $state)$cases[]=['users/profile',$state];
    foreach(['normal','authorized','invalid','long'] as $state)$cases[]=['verification/verify',$state];
    foreach(['normal','anonymous'] as $state)$cases[]=['errors/server',$state];return $cases;
}
function sessionUiEvidence($html){
    global $sessionCsrfContexts;$evidence=sessionUiContract($html);$evidence['csrf_contexts']=$sessionCsrfContexts;
    $dom=new DOMDocument();@$dom->loadHTML('<?xml encoding="UTF-8">'.$html);$xp=new DOMXPath($dom);
    $details=[];foreach($xp->query('//*[contains(concat(" ",normalize-space(@class)," ")," detail-card ")]')as$card){$details[]=trim($card->textContent);}
    $evidence['verification']=$details;
    $scripts=[];foreach($xp->query('//script[not(@src)]')as$script)$scripts[]=trim($script->textContent);$evidence['inline_scripts']=hash('sha256',json_encode($scripts));
    $evidence['protected_enrollment']=$xp->query('//form[@data-dts-form or @data-dts-unsaved]')->length;
    return $evidence;
}
set_error_handler(static function($severity,$message,$file,$line){if(error_reporting()&$severity)throw new ErrorException($message,0,$severity,$file,$line);});
$mode=$argv[1]??'contracts';$goldenFile=__DIR__.'/../fixtures/session-ui-contracts.json';
if(in_array($mode,['contracts','record-contracts'],true)){
    $golden=$mode==='contracts'?json_decode(file_get_contents($goldenFile),true,512,JSON_THROW_ON_ERROR):[];$failures=[];$differences=[];
    foreach(sessionUiCases()as[$view,$state]){$key="$view/$state";$variables=sessionUiData($state);$current=sessionUiEvidence(sessionUiBody($view,$variables,$mode==='record-contracts'));
        if($mode==='record-contracts')$golden[$key]=$current;
        elseif($current['forms']!==$golden[$key]['forms']||$current['tables']!==$golden[$key]['tables']||$current['csrf_contexts']!==$golden[$key]['csrf_contexts']||$current['verification']!==$golden[$key]['verification']||$current['inline_scripts']!==$golden[$key]['inline_scripts']||array_diff($golden[$key]['links'],$current['links'])||$current['protected_enrollment']){$failures[]=$key;foreach(['forms','tables','csrf_contexts','verification','inline_scripts']as$part)if($current[$part]!==$golden[$key][$part])$differences[$key][]=$part;}
    }
    if($mode==='record-contracts'){exec('git -C '.escapeshellarg(dirname(APPROOT)).' show '.escapeshellarg('5799570:public/index.php'),$indexLines,$indexExit);if($indexExit!==0)throw new RuntimeException('Front controller baseline unavailable.');$golden['_front_controller_prefix']=hash('sha256',explode('    http_response_code(500);',implode("\n",$indexLines))[0]);file_put_contents($goldenFile,json_encode($golden,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n");}
    echo json_encode(['cases'=>count(sessionUiCases()),'failures'=>$failures,'differences'=>$differences]);exit;
}
if($mode==='boundaries'||$mode==='production'){
    $variables=sessionUiData('development');$forgot=sessionUiBody('auth/forgot_password',$variables);
    $variables=sessionUiData();$public=sessionUiBody('verification/verify',$variables);$variables=sessionUiData('authorized');$authorized=sessionUiBody('verification/verify',$variables);
    $golden=json_decode(file_get_contents($goldenFile),true,512,JSON_THROW_ON_ERROR);$current=explode('    http_response_code(500);',str_replace("\r\n","\n",file_get_contents(dirname(APPROOT).'/public/index.php')))[0];
    $unsafe=[];foreach(['auth/login','auth/register','users/profile','verification/verify']as$view){$variables=sessionUiData('errors');$hostile='<svg onload="alert(1)">';$variables['data']['values']['id_number']=$hostile;$variables['data']['errors']['email']=$hostile;$variables['data']['user']->firstname=$hostile;$variables['document']['title']=$hostile;if(str_contains(sessionUiBody($view,$variables),'<svg onload'))$unsafe[]=$view;}
    echo json_encode(['production'=>APP_ENV==='production','development_link'=>str_contains($forgot,'synthetic-token'),'public_private_fields'=>str_contains($public,'Private particulars marker')||str_contains($public,'Private destination marker'),'authorized_details'=>str_contains($authorized,'Private particulars marker')&&str_contains($authorized,'Private destination marker'),'front_controller_prefix'=>$golden['_front_controller_prefix']===hash('sha256',$current),'unsafe'=>$unsafe]);exit;
}
if(!is_dir($mode))mkdir($mode,0777,true);
foreach(['auth/login','auth/register','auth/mfa','auth/mfa_setup','auth/forgot_password','auth/reset_password','users/profile','verification/verify','errors/server']as$view)foreach([false,true]as$before)file_put_contents($mode.'/'.str_replace('/','-',$view).($before?'-before':'').'.html',sessionUiPage($view,'normal',$before));
foreach(['login-errors'=>['auth/login','errors'],'register-invitation'=>['auth/register','invitation'],'mfa-error'=>['auth/mfa','errors'],'reset-invalid'=>['auth/reset_password','invalid'],'forgot-disabled'=>['auth/forgot_password','disabled'],'forgot-sent'=>['auth/forgot_password','sent'],'profile-errors'=>['users/profile','profile-errors'],'password-errors'=>['users/profile','password-errors'],'verify-authorized'=>['verification/verify','authorized'],'verify-invalid'=>['verification/verify','invalid']]as$name=>[$view,$state])file_put_contents($mode.'/'.$name.'.html',sessionUiPage($view,$state));
file_put_contents($mode.'/router.php','<?php if ($_SERVER["REQUEST_METHOD"] === "POST") { header("Content-Type: application/json"); echo json_encode(["fields"=>array_keys($_POST)]); return true; } return false;');echo "Synthetic session review pages written.\n";

function sessionUiContract($html) {
    $dom=new DOMDocument(); @$dom->loadHTML('<?xml encoding="UTF-8">'.$html); $xp=new DOMXPath($dom); $forms=[]; $unassociated=[];
    $allControls=$xp->query('//*[self::input or self::select or self::textarea or self::button]');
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
    return ['forms'=>hash('sha256',json_encode($forms)),'tables'=>hash('sha256',json_encode($tables)),'links'=>array_values(array_unique($links)),'unassociated'=>$unassociated,'routes'=>array_column($forms,'action')];
}
