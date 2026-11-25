<?php
require_once __DIR__ . '/ui.php';
$uiFeedback = $uiFeedback ?? [];
$feedbackType = in_array($uiFeedback['type'] ?? '', ['success', 'error', 'warning', 'info'], true) ? $uiFeedback['type'] : 'info';
?>
<div class="dts-feedback dts-feedback-<?php echo $feedbackType; ?>" role="<?php echo $feedbackType === 'error' ? 'alert' : 'status'; ?>"<?php if (!empty($uiFeedback['focus'])): ?> tabindex="-1" data-dts-error-summary<?php endif; ?>>
    <?php if (!empty($uiFeedback['title'])): ?><strong><?php echo dtsUiEscape($uiFeedback['title']); ?></strong><?php endif; ?>
    <?php if (!empty($uiFeedback['message'])): ?><div><?php echo dtsUiEscape($uiFeedback['message']); ?></div><?php endif; ?>
    <?php if (!empty($uiFeedback['errors'])): ?><ul>
        <?php foreach ($uiFeedback['errors'] as $error): ?><li><?php if (!empty($error['field'])): ?><a href="#<?php echo dtsUiEscape($error['field']); ?>"><?php echo dtsUiEscape($error['message']); ?></a><?php else: ?><?php echo dtsUiEscape($error['message']); ?><?php endif; ?></li><?php endforeach; ?>
    </ul><?php endif; ?>
</div>
