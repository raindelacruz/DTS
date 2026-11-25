<?php
require_once __DIR__ . '/ui.php';
$uiStatus = $uiStatus ?? [];
$statusTone = in_array($uiStatus['tone'] ?? '', ['success', 'warning', 'error', 'info', 'neutral'], true) ? $uiStatus['tone'] : 'neutral';
?>
<span class="dts-status dts-status-<?php echo $statusTone; ?>"><?php echo dtsUiEscape($uiStatus['label'] ?? ''); ?></span>
