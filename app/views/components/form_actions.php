<?php
require_once __DIR__ . '/ui.php';
$uiActions = $uiActions ?? [];
?>
<div class="dts-form-actions">
    <span class="dts-submission-status" role="status" data-dts-submit-status></span>
    <?php if (!empty($uiActions['cancel_url'])): ?><a href="<?php echo dtsUiUrl($uiActions['cancel_url']); ?>" class="btn btn-outline-secondary"><?php echo dtsUiEscape($uiActions['cancel_label'] ?? 'Cancel'); ?></a><?php endif; ?>
    <button type="submit" class="btn btn-primary"><?php echo dtsUiEscape($uiActions['submit_label'] ?? 'Save'); ?></button>
</div>
