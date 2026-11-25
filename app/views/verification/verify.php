<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document Verification</title>
    <?php require APPROOT.'/views/layout/public_head.php'; ?>
</head>
<body class="dts-auth dts-auth-verify">
    <main class="verify-card" id="dts-public-content">
        <div class="verify-head"><?php require APPROOT.'/views/layout/public_brand.php'; ?>
            <h1>Document Verification</h1>
            <p>This page confirms whether the scanned QR token matches a document issued by the DTS. Public users see basic verification details only.</p>
        </div>

        <div class="verify-body">
            <?php if (!empty($document)): ?>
                <div class="verify-status">Verified QR token</div>

                <div class="detail-grid">
                    <div class="detail-card">
                        <div class="label">Document No.</div>
                        <div class="value"><?php echo htmlspecialchars($document['prefix'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="detail-card">
                        <div class="label">Title</div>
                        <div class="value"><?php echo htmlspecialchars($document['title'] ?? 'Untitled', ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="detail-card">
                        <div class="label">Type</div>
                        <div class="value"><?php echo htmlspecialchars($document['type'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="detail-card">
                        <div class="label">Origin Department</div>
                        <div class="value"><?php echo htmlspecialchars($document['origin_division'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                    <div class="detail-card">
                        <div class="label">Created</div>
                        <div class="value"><?php echo !empty($document['created_at']) ? htmlspecialchars(date('M d, Y h:i A', strtotime($document['created_at'])), ENT_QUOTES, 'UTF-8') : 'N/A'; ?></div>
                    </div>
                    <div class="detail-card">
                        <div class="label">Status</div>
                        <div class="value"><?php echo htmlspecialchars($document['status'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>

                    <?php if ($showFullDetails): ?>
                        <div class="detail-card">
                            <div class="label">Destination</div>
                            <div class="value"><?php echo htmlspecialchars($document['destination_division'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></div>
                        </div>
                        <div class="detail-card">
                            <div class="label">Released</div>
                            <div class="value"><?php echo !empty($document['released_at']) ? htmlspecialchars(date('M d, Y h:i A', strtotime($document['released_at'])), ENT_QUOTES, 'UTF-8') : 'Not yet released'; ?></div>
                        </div>
                        <div class="detail-card" style="grid-column: 1 / -1;">
                            <div class="label">Particulars</div>
                            <div class="value muted"><?php echo !empty(trim((string) ($document['particulars'] ?? ''))) ? nl2br(htmlspecialchars($document['particulars'], ENT_QUOTES, 'UTF-8')) : 'No particulars provided.'; ?></div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($showFullDetails): ?>
                    <div class="verify-note">
                        You are signed in with permission to this document, so DTS is showing the extended record details.
                    </div>
                <?php else: ?>
                    <div class="verify-note">
                        This QR code is valid. Sensitive document details are hidden unless the viewer is logged in with authorized DTS access.
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="verify-status invalid">Invalid or unknown QR token</div>
                <div class="verify-note warning">
                    The scanned QR token did not match any DTS document record, or the token format is invalid.
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
