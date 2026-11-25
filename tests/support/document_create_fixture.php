<?php
// CLI-only synthetic fixture. Never connects to the application database.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = dirname(__DIR__, 2);
define('APPROOT', $root . '/app');
define('URLROOT', 'http://localhost/DTS/public');
define('SITENAME', 'NFA Document Tracking System');
define('MAX_ATTACHMENT_SIZE_MB', 25);
define('MAX_ATTACHMENT_SIZE_BYTES', 25 * 1024 * 1024);
function csrfInput() { return '<input type="hidden" name="csrf_token" value="synthetic-test-token">'; }
function fixtureData($role) {
    return [
        'departments' => [['id'=>1,'division_name'=>'AGSD'],['id'=>2,'division_name'=>'OCD'],['id'=>3,'division_name'=>'Regional Office with a very long department name for wrapping verification']],
        'childDepartments' => [['id'=>4,'division_name'=>'Internal Division']],
        'divisionManagers' => [['id'=>5,'firstname'=>'Sample','lastname'=>'Manager']],
        'divisionStaff' => [['id'=>6,'firstname'=>'Sample','lastname'=>'Staff']],
        'canSendToDivisionManagers' => $role === 'staff', 'isDivisionManager' => $role === 'manager',
        'selectedToDepartmentIds'=>[1], 'selectedCcDepartmentIds'=>[2], 'selectedDelegateDepartmentIds'=>[4],
        'selectedManagerIds'=>[5], 'selectedStaffIds'=>[6], 'selectedThruDepartmentId'=>3,
        'documentData'=>['title'=>'Fixture <script>alert("x")</script>','type'=>'Memo','particulars'=>'Synthetic fixture only.','reference_document_id'=>7],
        'referenceDocuments'=>[['id'=>7,'prefix'=>'TEST-2026-001','title'=>'Related document'],['id'=>8,'prefix'=>'TEST-2026-002','title'=>'Another document']],
        'nextPrefix'=>'CPMSD-ICTSD-2026-11-013', 'formAction'=>'#', 'submitLabel'=>'Create Document'
    ];
}
function renderForm($file, $data) { extract($data); ob_start(); require $file; return ob_get_clean(); }
if (($argv[1] ?? '') === 'payload') {
    foreach (['staff','manager','parent'] as $role) {
        foreach (['_form.php','_create_form.php'] as $file) {
            $html = renderForm(APPROOT . '/views/documents/' . $file, fixtureData($role));
            $dom = new DOMDocument(); @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
            $xpath = new DOMXPath($dom);
            $controls=[];
            foreach ($xpath->query('//*[@name]') as $node) {
                $entry=['tag'=>$node->tagName,'name'=>$node->getAttribute('name'),'type'=>$node->getAttribute('type'),'value'=>$node->getAttribute('value'),'checked'=>$node->hasAttribute('checked'),'required'=>$node->hasAttribute('required')];
                if ($node->tagName==='textarea') $entry['text']=$node->textContent;
                if ($node->tagName==='select') {
                    $entry['options']=[];
                    foreach ($node->getElementsByTagName('option') as $option) $entry['options'][]=[$option->getAttribute('value'),$option->hasAttribute('selected')];
                }
                $controls[]=$entry;
            }
            $payload[$role][$file]=$controls;
            if ($file==='_create_form.php' && $xpath->query('//script[not(@src)]')->length) throw new RuntimeException('Unescaped script in fixture');
        }
    }
    echo json_encode($payload, JSON_THROW_ON_ERROR); exit;
}
$out = $argv[1] ?? sys_get_temp_dir() . '/dts-ui-review';
if (!is_dir($out)) mkdir($out, 0777, true);
$_SESSION=['user_id'=>1,'fullname'=>'Sample User','role'=>'staff'];
$_GET['url']='documents/create';
foreach (['before','after','errors','manager','parent'] as $mode) {
    $enhancedDocumentCreate = $mode !== 'before';
    $header=file_get_contents($mode==='before' ? $out.'/baseline-header.php' : APPROOT.'/views/layout/header.php');
    $start=strpos($header, "    require_once APPROOT . '/models/Notification.php';");
    $end=strpos($header, '    $currentUrl =', $start);
    $header=substr($header,0,$start) . '    $headerNotifications = []; $headerUnreadCount = 0; $pageFlashMessages = [];' . "\n" . substr($header,$end);
    $data=fixtureData(in_array($mode,['manager','parent'])?$mode:'staff');
    $data['documentData']['title']=''; $data['documentData']['type']=''; $data['documentData']['particulars']=''; $data['documentData']['reference_document_id']='';
    $data['selectedToDepartmentIds']=[]; $data['selectedCcDepartmentIds']=[]; $data['selectedManagerIds']=[];
    $data['selectedThruDepartmentId']=0;
    if ($mode==='errors') { $data['errors']=['title'=>'Title is required.','to_department_ids'=>'Select at least one eligible recipient.']; $data['formMessage']='Please correct the highlighted fields.'; $data['selectedToDepartmentIds']=[1]; }
    ob_start(); eval('?>'.$header);
    echo '<div class="page-hero '.($enhancedDocumentCreate?'create-page-heading':'').'"><div><h1 class="section-title">Create Document</h1>'.($enhancedDocumentCreate?'<p>Register and route a new document.</p>':'').'</div></div>';
    echo '<div class="'.($enhancedDocumentCreate?'document-create':'app-card p-4 p-lg-5').'">';
    $formHtml = renderForm(APPROOT.'/views/documents/'.($enhancedDocumentCreate?'_create_form.php':'_form.php'),$data);
    // Prevent fixture-only submissions from navigating or writing operational records.
    echo str_replace('<form class="dts-create-form"', '<form onsubmit="event.preventDefault()" class="dts-create-form"', $formHtml);
    echo '</div>';
    require APPROOT.'/views/layout/footer.php';
    file_put_contents($out.'/'.$mode.'.html',ob_get_clean());
}
echo 'Synthetic review pages generated.';
