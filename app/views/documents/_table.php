<?php require_once APPROOT . '/views/components/ui.php'; ?>
<section class="dts-section dts-document-table" aria-label="Document records">
    <div class="table-responsive" tabindex="0" role="region" aria-label="Document records; scroll to view all columns">
        <table class="table table-modern align-middle mb-0">
            <thead><tr><th scope="col">Document</th><th scope="col">Type</th><th scope="col">Status</th><th scope="col">Created</th><th scope="col"><?php echo $documentListRoute === '/documents' ? 'Date Released' : 'Released'; ?></th><th scope="col" class="text-end">Action</th></tr></thead>
            <tbody>
            <?php if (!empty($data['documents'])): ?>
                <?php foreach ($data['documents'] as $doc): ?>
                <tr>
                    <td><a class="dts-document-title" href="<?php echo dtsUiUrl(URLROOT . '/documents/show/' . (int) $doc['id']); ?>"><?php echo dtsUiEscape($doc['title']); ?></a><div class="dts-document-meta"><?php echo dtsUiEscape($doc['prefix']); ?></div></td>
                    <td><?php echo dtsUiEscape($doc['type'] ?: ($documentListRoute === '/documents' ? 'Unspecified' : '-')); ?></td>
                    <td><?php $documentStatus = $doc['status'] ?? 'Unknown'; require APPROOT . '/views/documents/_status.php'; ?></td>
                    <td><?php echo !empty($doc['created_at']) ? dtsUiEscape(date('M d, Y h:i A', strtotime($doc['created_at']))) : ($documentListRoute === '/documents' ? '' : '-'); ?></td>
                    <td><?php echo !empty($doc['released_at']) ? dtsUiEscape(date('M d, Y h:i A', strtotime($doc['released_at']))) : '-'; ?></td>
                    <td class="text-end"><a href="<?php echo dtsUiUrl(URLROOT . '/documents/show/' . (int) $doc['id']); ?>" class="btn btn-sm btn-outline-primary"><?php echo $documentListRoute === '/documents' ? 'View Details' : 'View'; ?></a></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?><tr><td colspan="6" class="dts-empty-state"><?php echo dtsUiEscape($data['empty_message'] ?? 'No documents found.'); ?></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php renderServerPagination($data['pagination'] ?? null); ?>
