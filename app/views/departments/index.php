<?php $dtsModule = 'administration'; require_once APPROOT . '/views/layout/header.php'; ?>

<?php $uiHeader=['title'=>'Department Management','description'=>'Manage departments and their divisions.','actions'=>[['label'=>'Add Department','url'=>URLROOT.'/departments/create','primary'=>true]]]; require APPROOT.'/views/components/page_header.php'; ?>
<div class="dts-administration dts-admin-offices">
<div class="dts-section dts-admin-table-card">
    <div class="table-responsive" tabindex="0" role="region" aria-label="Records; scroll to view all columns">
        <table class="table table-modern align-middle mb-0" data-client-pagination="true">
            <thead><tr><th>Department</th><th>Email</th><th>Divisions</th><th class="text-end">Action</th></tr></thead>
            <tbody>
            <?php if (!empty($data['departments'])): ?>
                <?php foreach ($data['departments'] as $department): ?>
                    <tr>
                        <td><a class="dts-admin-record-link" href="<?php echo URLROOT; ?>/departments/show/<?php echo (int) $department['id']; ?>"><?php echo htmlspecialchars($department['department_name']); ?></a></td>
                        <td><a href="mailto:<?php echo htmlspecialchars($department['email']); ?>"><?php echo htmlspecialchars($department['email'] ?: '-'); ?></a></td>
                        <td><?php echo (int) $department['division_count']; ?></td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?php echo URLROOT; ?>/departments/show/<?php echo (int) $department['id']; ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" class="text-center text-muted py-5">No departments found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div>
<?php require_once APPROOT . '/views/layout/footer.php'; ?>
