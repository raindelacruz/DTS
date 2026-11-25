<?php $dtsModule = 'action-slips'; require_once APPROOT . '/views/layout/header.php'; ?>

<?php
$filters = $data['filters'] ?? [];

?>

<?php
$uiHeader=['title'=>'Department Action Slip','description'=>'Direct action slips across departments, divisions, and staff.','actions'=>[]];
if (!empty($data['can_create'])) $uiHeader['actions'][]=['label'=>(($_SESSION['role'] ?? '') === 'staff') ? 'Draft Action Slip' : 'New Action Slip','url'=>URLROOT.'/actionSlips/create','primary'=>true];
require APPROOT.'/views/components/page_header.php';
?>
<div class="das-metrics">
    <div class="col-md-3"><div class="das-stat"><span class="text-uppercase small text-muted">Visible Slips</span><strong><?php echo count($data['slips'] ?? []); ?></strong></div></div>
    <div class="col-md-3"><div class="das-stat"><span class="text-uppercase small text-muted">For Action</span><strong><?php echo (int) (($data['status_counts']['For Action'] ?? 0) + ($data['status_counts']['Delegated'] ?? 0)); ?></strong></div></div>
    <div class="col-md-3"><div class="das-stat"><span class="text-uppercase small text-muted">Completed</span><strong><?php echo (int) ($data['status_counts']['Completed'] ?? 0); ?></strong></div></div>
    <div class="col-md-3"><div class="das-stat"><span class="text-uppercase small text-muted">Returned</span><strong><?php echo (int) ($data['status_counts']['Returned'] ?? 0); ?></strong></div></div>
</div>

<div class="app-card list-filter-card das-filter-card mb-4">
    <form method="GET" class="das-filter-form">
        <div>
            <label class="form-label fw-semibold" for="das-filter-keyword">Keyword</label>
            <input id="das-filter-keyword" type="text" name="keyword" class="form-control" placeholder="Title, tracking no., or instruction" value="<?php echo htmlspecialchars($filters['keyword'] ?? ''); ?>">
        </div>
        <div>
            <label class="form-label fw-semibold" for="das-filter-status">Status</label>
            <select id="das-filter-status" name="status" class="form-select">
                <option value="">All Status</option>
                <?php foreach (($data['statuses'] ?? []) as $status): ?>
                    <option value="<?php echo htmlspecialchars($status); ?>" <?php echo (($filters['status'] ?? '') === $status) ? 'selected' : ''; ?>><?php echo htmlspecialchars($status); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="form-label fw-semibold" for="das-filter-department_id">Department</label>
            <select id="das-filter-department_id" name="department_id" class="form-select">
                <option value="">All Departments</option>
                <?php foreach (($data['departments'] ?? []) as $department): ?>
                    <option value="<?php echo (int) $department['id']; ?>" <?php echo ((int) ($filters['department_id'] ?? 0) === (int) $department['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($department['division_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="form-label fw-semibold" for="das-filter-division_id">Division</label>
            <select id="das-filter-division_id" name="division_id" class="form-select">
                <option value="">All Divisions</option>
                <?php foreach (($data['divisions'] ?? []) as $division): ?>
                    <option value="<?php echo (int) $division['id']; ?>" <?php echo ((int) ($filters['division_id'] ?? 0) === (int) $division['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($division['division_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="form-label fw-semibold" for="das-filter-assigned_staff_id">Assigned Staff</label>
            <select id="das-filter-assigned_staff_id" name="assigned_staff_id" class="form-select">
                <option value="">All Staff</option>
                <?php foreach (($data['staff'] ?? []) as $staff): ?>
                    <?php $name = trim(($staff['firstname'] ?? '') . ' ' . (!empty($staff['middle_initial']) ? $staff['middle_initial'] . '. ' : '') . ($staff['lastname'] ?? '')); ?>
                    <option value="<?php echo (int) $staff['id']; ?>" <?php echo ((int) ($filters['assigned_staff_id'] ?? 0) === (int) $staff['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($name); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="das-filter-actions"><button type="submit" class="btn btn-primary">Apply</button></div>
        <div class="das-filter-actions"><a href="<?php echo URLROOT; ?>/actionSlips" class="btn btn-outline-secondary">Reset</a></div>
    </form>
</div>

<div class="das-table-card bg-white">
    <div class="table-responsive" tabindex="0" role="region" aria-label="Action slips; scroll to view all columns">
        <table class="table table-modern align-middle mb-0">
            <thead><tr><th>Action Slip</th><th>Action</th><th>Status</th><th>Pending Action By</th><th>Deadline</th><th class="text-end">Action</th></tr></thead>
            <tbody>
                <?php if (!empty($data['slips'])): ?>
                    <?php foreach ($data['slips'] as $slip): ?>
                        <?php $status = $slip['status'] ?? '';  ?>
                        <tr>
                            <td>
                                <div><a href="<?php echo URLROOT; ?>/actionSlips/show/<?php echo (int) $slip['id']; ?>" class="das-title das-title-link"><?php echo htmlspecialchars($slip['title'] ?: $slip['slip_number'], ENT_QUOTES, 'UTF-8'); ?></a></div>
                                <div class="das-meta"><?php echo htmlspecialchars($slip['slip_number']); ?> - <?php echo !empty($slip['urgent']) ? 'Urgent - ' : ''; ?><?php echo htmlspecialchars(date('M d, Y', strtotime($slip['date_received']))); ?></div>
                                <?php if (!empty($slip['parent_slip_id']) && !empty($slip['parent_slip_number'])): ?>
                                    <div class="das-meta">Child assignment of <a href="<?php echo URLROOT; ?>/actionSlips/show/<?php echo (int) $slip['parent_slip_id']; ?>"><?php echo htmlspecialchars($slip['parent_slip_number']); ?></a></div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($slip['required_action']); ?></td>
                            <td><?php require APPROOT.'/views/action_slips/_status.php'; ?></td>
                            <td class="text-break">
                                <?php foreach (($slip['pending_action_names'] ?? [$slip['pending_action_by'] ?? 'Responsible person unavailable']) ?: ['No pending action'] as $pendingName): ?>
                                    <div><?php echo htmlspecialchars($pendingName, ENT_QUOTES, 'UTF-8'); ?></div>
                                <?php endforeach; ?>
                            </td>
                            <td><?php echo !empty($slip['deadline']) ? htmlspecialchars(date('M d, Y', strtotime($slip['deadline']))) : '<span class="text-muted">-</span>'; ?></td>
                            <td class="text-end"><a href="<?php echo URLROOT; ?>/actionSlips/show/<?php echo (int) $slip['id']; ?>" class="btn btn-sm btn-outline-primary">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="dts-empty-state">No department action slips found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php renderServerPagination($data['pagination'] ?? null); ?>

<?php require_once APPROOT . '/views/layout/footer.php'; ?>
