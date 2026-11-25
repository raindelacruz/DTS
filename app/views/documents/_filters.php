<?php require_once APPROOT . '/views/components/ui.php'; ?>
<section class="dts-section dts-document-filters" aria-label="Document search and filters">
    <form method="GET" class="dts-filter-grid">
        <div><label for="document-keyword" class="form-label">Keyword</label><input id="document-keyword" type="text" name="keyword" class="form-control" value="<?php echo dtsUiEscape($filters['keyword'] ?? ''); ?>" placeholder="Search documents"></div>
        <div><label for="document-status" class="form-label">Status</label><select id="document-status" name="status" class="form-select"><option value="">All Status</option><?php foreach ($documentStatusOptions as $status): ?><option value="<?php echo dtsUiEscape($status); ?>"<?php echo ($filters['status'] ?? '') === $status ? ' selected' : ''; ?>><?php echo dtsUiEscape($status); ?></option><?php endforeach; ?></select></div>
        <div><label for="document-type" class="form-label">Type</label><select id="document-type" name="type" class="form-select"><option value="">All Types</option><?php foreach (($data['types'] ?? []) as $type): ?><option value="<?php echo dtsUiEscape($type); ?>"<?php echo ($filters['type'] ?? '') === $type ? ' selected' : ''; ?>><?php echo dtsUiEscape($type); ?></option><?php endforeach; ?></select></div>
        <div><label for="document-date-from" class="form-label">Date From</label><input id="document-date-from" type="date" name="date_from" class="form-control" value="<?php echo dtsUiEscape($filters['date_from'] ?? ''); ?>"></div>
        <div><label for="document-date-to" class="form-label">Date To</label><input id="document-date-to" type="date" name="date_to" class="form-control" value="<?php echo dtsUiEscape($filters['date_to'] ?? ''); ?>"></div>
        <div class="dts-filter-actions"><button type="submit" class="btn btn-primary">Apply</button><a href="<?php echo dtsUiUrl(URLROOT . $documentListRoute); ?>" class="btn btn-outline-secondary">Reset Filters</a></div>
    </form>
</section>
