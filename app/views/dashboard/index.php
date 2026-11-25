<?php $dtsModule = 'dashboard'; require_once APPROOT . '/views/layout/header.php'; ?>
<?php
$uiHeader = ['title'=>'Dashboard','description'=>'Document overview and quick access to your work.'];
require APPROOT . '/views/components/page_header.php';
?>
<div class="dts-dashboard">
    <div class="dts-metrics" aria-label="Document overview">
        <div class="dts-metric"><span>Total Documents</span><strong><?php echo (int) $data['total']; ?></strong></div>
        <div class="dts-metric"><span>Pending</span><strong><?php echo (int) $data['pending']; ?></strong></div>
        <div class="dts-metric"><span>Completed</span><strong><?php echo (int) $data['completed']; ?></strong></div>
        <div class="dts-metric"><span>Your Department</span><strong><?php echo (int) $data['department_docs']; ?></strong></div>
    </div>
    <section class="dts-section">
        <h2 class="dts-section-title">Document workspace</h2>
        <div class="d-flex flex-wrap gap-2"><a href="<?php echo URLROOT; ?>/documents" class="btn btn-primary">Documents</a><a href="<?php echo URLROOT; ?>/documents/create" class="btn btn-outline-secondary">Create Document</a></div>
    </section>
</div>
<?php require_once APPROOT . '/views/layout/footer.php'; ?>
