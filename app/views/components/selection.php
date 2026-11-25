<?php
require_once __DIR__ . '/ui.php';
$uiSelection = $uiSelection ?? [];
$selectionId = (string) ($uiSelection['id'] ?? 'recipients');
$selectionValues = array_map('strval', $uiSelection['selected'] ?? []);
?>
<div data-dts-selection>
    <label class="form-label" id="<?php echo dtsUiEscape($selectionId); ?>-label" for="<?php echo dtsUiEscape($selectionId); ?>-search"><?php echo dtsUiEscape($uiSelection['label'] ?? 'Recipients'); ?></label>
    <details class="dts-selection">
        <summary id="<?php echo dtsUiEscape($selectionId); ?>-trigger" aria-labelledby="<?php echo dtsUiEscape($selectionId); ?>-label <?php echo dtsUiEscape($selectionId); ?>-trigger" aria-controls="<?php echo dtsUiEscape($selectionId); ?>-panel" aria-expanded="false" data-placeholder="<?php echo dtsUiEscape($uiSelection['placeholder'] ?? 'Select recipients'); ?>"><?php echo dtsUiEscape($uiSelection['placeholder'] ?? 'Select recipients'); ?></summary>
        <div class="dts-selection-panel" id="<?php echo dtsUiEscape($selectionId); ?>-panel">
            <input type="search" class="form-control" id="<?php echo dtsUiEscape($selectionId); ?>-search" aria-label="Search <?php echo dtsUiEscape($uiSelection['label'] ?? 'recipients'); ?>" placeholder="Search recipients" data-dts-selection-search hidden>
            <div class="dts-selection-tools"><span role="status" data-dts-selection-count></span><button type="button" class="dts-link-button" data-dts-selection-clear hidden>Clear selection</button></div>
            <div class="dts-selection-options" role="group" aria-labelledby="<?php echo dtsUiEscape($selectionId); ?>-label">
                <?php $selectionGroup = null; foreach (($uiSelection['options'] ?? []) as $optionIndex => $option): ?>
                    <?php if (isset($option['group']) && $option['group'] !== $selectionGroup): $selectionGroup = $option['group']; ?><div class="dts-selection-heading"><?php echo dtsUiEscape($selectionGroup); ?></div><?php endif; ?>
                    <label class="dts-selection-option"><input class="form-check-input" type="checkbox" name="<?php echo dtsUiFieldName($uiSelection['name']); ?>" value="<?php echo dtsUiEscape($option['value']); ?>"<?php echo in_array((string) $option['value'], $selectionValues, true) ? ' checked' : ''; ?>><span><?php echo dtsUiEscape($option['label']); ?></span></label>
                <?php endforeach; ?>
                <div role="status" data-dts-selection-empty hidden><?php echo empty($uiSelection['options']) ? 'No eligible recipients available.' : 'No recipients match your search.'; ?></div>
            </div>
        </div>
    </details>
    <div class="dts-selection-chips" data-dts-selection-chips></div>
    <?php if (!empty($uiSelection['error'])): ?><div class="invalid-feedback d-block" id="<?php echo dtsUiEscape($selectionId); ?>-error" data-dts-selection-error><?php echo dtsUiEscape($uiSelection['error']); ?></div><?php endif; ?>
</div>
