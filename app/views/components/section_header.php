<?php
require_once __DIR__ . '/ui.php';
$uiSection = $uiSection ?? [];
?>
<h2 class="dts-section-title"<?php if (!empty($uiSection['id'])): ?> id="<?php echo dtsUiEscape($uiSection['id']); ?>"<?php endif; ?>>
    <?php if (isset($uiSection['number'])): ?><span class="dts-section-number"><?php echo dtsUiEscape($uiSection['number']); ?></span><?php endif; ?>
    <?php echo dtsUiEscape($uiSection['title'] ?? ''); ?>
</h2>
