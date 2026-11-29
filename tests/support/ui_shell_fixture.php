<?php
// CLI-only, synthetic UI checks. Never starts a session or connects to a database.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('APPROOT', dirname(__DIR__, 2) . '/app');
define('URLROOT', 'http://localhost/DTS/public');
define('SITENAME', 'NFA Document Tracking System');
function csrfInput() { return '<input type="hidden" name="csrf_token" value="synthetic-ui-token">'; }
function uiFixtureShell($role, $route, $create = false, $headerFile = null, $content = '', $notifications = []) {
    $_SESSION = ['user_id'=>1,'fullname'=>'Sample User','role'=>$role];
    $_GET['url'] = $route;
    $enhancedDocumentCreate = $create;
    $header = file_get_contents($headerFile ?: APPROOT . '/views/layout/header.php');
    $start = strpos($header, "    require_once APPROOT . '/models/Notification.php';");
    $end = strpos($header, '    $currentUrl =', $start);
    if ($start === false || $end === false) throw new RuntimeException('Fixture notification boundary changed.');
    $header = substr($header, 0, $start) . '    $headerNotifications = ' . var_export($notifications,true) . '; $headerUnreadCount = count($headerNotifications); $pageFlashMessages = [];' . "\n" . substr($header, $end);
    ob_start(); eval('?>' . $header);
    echo $content;
    require APPROOT . '/views/layout/footer.php';
    return ob_get_clean();
}
function uiFixtureComponents() {
    ob_start();
    $uiHeader=['title'=>'Shared components','description'=>'Synthetic review only','breadcrumbs'=>[['label'=>'DTS','url'=>URLROOT.'/dashboard'],['label'=>'Components']]];
    require APPROOT.'/views/components/page_header.php';
    echo '<form data-dts-form id="component-form" action="#" method="POST">';
    echo csrfInput();
    $uiSection=['number'=>'01','title'=>'Form controls']; require APPROOT.'/views/components/section_header.php';
    echo '<section class="dts-section"><div class="row g-3"><div class="col-md-6"><label for="example-title" class="form-label">Title <span aria-hidden="true">*</span></label><input id="example-title" name="title" class="form-control" required></div><div class="col-md-6"><label for="named-action" class="form-label">Type</label><select id="named-action" name="type" class="form-select"><option>Memo</option></select></div></div></section>';
    $uiSelection=['id'=>'example-recipients','name'=>'recipient_ids[]','label'=>'Recipients','options'=>[['value'=>1,'label'=>'Sample Department A'],['value'=>2,'label'=>'NFA Region 1 Office'],['value'=>3,'label'=>'Sample Regional Office with a long name for keyboard and wrapping verification']],'selected'=>[1]];
    echo '<section class="dts-section">'; require APPROOT.'/views/components/selection.php'; echo '</section>';
    $uiUpload=['id'=>'example-attachment','name'=>'attachment','accept'=>'.pdf,.png','formats'=>'PDF, PNG','extensions'=>'pdf,png','max_bytes'=>25*1048576]; require APPROOT.'/views/components/upload.php';
    $uiActions=['submit_label'=>'Save example','cancel_url'=>URLROOT.'/dashboard']; require APPROOT.'/views/components/form_actions.php';
    echo '</form><div class="mt-3" role="status" id="fixture-submit-result"></div>';
    echo '<button type="button" class="btn btn-outline-secondary mt-3" data-bs-toggle="modal" data-bs-target="#example-modal">Open example dialog</button>';
    echo '<div class="modal fade" id="example-modal" tabindex="-1" aria-labelledby="example-modal-title" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h2 class="modal-title h5" id="example-modal-title">Example dialog</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body"><label for="modal-remarks">Remarks</label><input id="modal-remarks" class="form-control" autofocus></div><div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button></div></div></div></div>';
    // A simulated asynchronous page transition. Capture the real payload before canceling fixture navigation.
    echo '<script>document.getElementById("component-form").addEventListener("submit",function(event){if(event.defaultPrevented)return;document.getElementById("fixture-submit-result").textContent="Captured: "+JSON.stringify(Array.from(new FormData(this,event.submitter).entries()).map(function(pair){return[pair[0],pair[1] instanceof File?pair[1].name:pair[1]]}));event.preventDefault();});</script>';
    $uiFeedback=['type'=>'warning','message'=>'Synthetic warning; no operational record is changed.']; require APPROOT.'/views/components/feedback.php';
    echo '<div class="app-card p-3"><div class="table-responsive"><table class="table table-modern" data-client-pagination="true"><thead><tr><th>Document</th><th>Status</th></tr></thead><tbody>';
    for($i=1;$i<=12;$i++) { echo '<tr><td>Sample document '.$i.'</td><td>'; $uiStatus=['label'=>'Released','tone'=>'info']; require APPROOT.'/views/components/status.php'; echo '</td></tr>'; }
    echo '</tbody></table></div></div>';
    return ob_get_clean();
}
if (($argv[1] ?? '') === 'notifications') {
    $notifications=[];
    for($i=1;$i<=20;$i++) $notifications[]=['id'=>$i,'title'=>'Notification '.$i,'message'=>'An action slip was released to your division. Review its details and next steps.','created_at'=>'2026-11-29 10:00:00','is_read'=>0,'link'=>'/dashboard'];
    $content='<h1>Documents</h1>'.str_repeat('<p class="p-3">Synthetic page content for background scrolling checks.</p>',50);
    file_put_contents($argv[2],uiFixtureShell('staff','documents',false,null,$content,$notifications));
    exit;
}
if (($argv[1] ?? '') === 'status-tones') {
    ob_start();
    foreach(['documents','action_slips'] as $module) foreach(['Returned','Cancelled'] as $status) {
        $documentStatus=$status; require APPROOT.'/views/'.$module.'/_status.php';
    }
    echo json_encode(['html'=>ob_get_clean()]); exit;
}
if (($argv[1] ?? '') === 'inspect') {
    $out=[];
    foreach (['admin','manager','staff','custodian'] as $role) {
        foreach (['dashboard','documents','documents/outgoing','documents/incoming','documents/create','actionSlips','users/profile','departments','users'] as $route) {
            $html=uiFixtureShell($role,$route);
            $dom=new DOMDocument(); @$dom->loadHTML($html); $xp=new DOMXPath($dom);
            $links=[]; foreach($xp->query('//nav[@id="appNavigation"]/a') as $link) $links[]=['url'=>$link->getAttribute('href'),'name'=>$link->getAttribute('aria-label'),'current'=>$link->getAttribute('aria-current')];
            $forms=[]; foreach($xp->query('//form') as $form) $forms[]=['action'=>$form->getAttribute('action'),'method'=>$form->getAttribute('method'),'csrf'=>$xp->query('.//input[@name="csrf_token"]',$form)->length];
            $out[$role][$route]=['links'=>$links,'forms'=>$forms,'skip'=>$xp->query('//a[@href="#dts-content"]')->length];
        }
    }
    echo json_encode($out, JSON_THROW_ON_ERROR); exit;
}
if (($argv[1] ?? '') === 'components') {
    require_once APPROOT.'/views/components/ui.php';
    ob_start(); $uiHeader=['title'=>'<script>unsafe</script>','description'=>'"quoted"','actions'=>[['label'=>'<img src=x>','url'=>'javascript:alert(1)']]]; require APPROOT.'/views/components/page_header.php';
    $uiFeedback=['type'=>'error','title'=>'<svg onload=x>','errors'=>[['field'=>'title" onclick="x','message'=>'<script>unsafe</script>']]]; require APPROOT.'/views/components/feedback.php';
    $html=ob_get_clean();
    echo json_encode(['html'=>$html,'unsafe_url'=>dtsUiUrl('javascript:alert(1)'),'protocol_relative'=>dtsUiUrl('//outside.invalid'),'safe_url'=>dtsUiUrl(URLROOT.'/users'),'backslash_url'=>dtsUiUrl('/\\outside.invalid')],JSON_THROW_ON_ERROR); exit;
}
if (!empty($argv[1])) {
    $out=$argv[1]; if(!is_dir($out))mkdir($out,0777,true);
    file_put_contents($out.'/components.html',uiFixtureShell('admin','dashboard',false,null,uiFixtureComponents()));
    $content='<div class="page-hero"><h1 class="section-title">Dashboard</h1></div><div class="app-card p-4"><p>Synthetic shell baseline</p><a class="btn btn-primary" href="#">Existing primary action</a></div>';
    foreach (['admin','manager','staff','custodian'] as $role) file_put_contents($out.'/shell-'.$role.'.html',uiFixtureShell($role,'dashboard',false,null,$content));
    echo 'Synthetic shell pages generated.';
}
