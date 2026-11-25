<?php
require_once __DIR__ . '/ui.php';
$uiUpload = $uiUpload ?? [];
$uploadId = (string) ($uiUpload['id'] ?? 'attachment');
$uploadName = $uiUpload['name'] ?? 'attachment';
// The caller supplies the existing module's policy. Never infer a universal upload policy.
if (empty($uiUpload['accept']) || empty($uiUpload['formats']) || empty($uiUpload['max_bytes'])) {
    throw new InvalidArgumentException('Upload presentation requires the existing module policy.');
}
?>
<div class="dts-upload-control" data-dts-upload data-max-bytes="<?php echo (int) $uiUpload['max_bytes']; ?>" data-extensions="<?php echo dtsUiEscape($uiUpload['extensions'] ?? ''); ?>">
    <label for="<?php echo dtsUiEscape($uploadId); ?>" class="form-label"><?php echo dtsUiEscape($uiUpload['label'] ?? 'Attachment'); ?> <?php if (!empty($uiUpload['required'])): ?><span class="dts-field-required" aria-hidden="true">*</span><?php else: ?><span class="dts-field-optional">(optional)</span><?php endif; ?></label>
    <input type="file" class="form-control" id="<?php echo dtsUiEscape($uploadId); ?>" name="<?php echo dtsUiFieldName($uploadName); ?>" accept="<?php echo dtsUiEscape($uiUpload['accept']); ?>" aria-describedby="<?php echo dtsUiEscape($uploadId); ?>-help <?php echo dtsUiEscape($uploadId); ?>-error"<?php if (!empty($uiUpload['required'])): ?> required<?php endif; ?>>
    <div class="form-text" id="<?php echo dtsUiEscape($uploadId); ?>-help"><?php echo dtsUiEscape($uiUpload['formats']); ?> · Maximum <?php echo dtsUiEscape(round((int) $uiUpload['max_bytes'] / 1048576, 2)); ?> MB. Drag and drop one file, or browse.</div>
    <?php if (!empty($uiUpload['hint'])): ?><div class="form-text"><?php echo dtsUiEscape($uiUpload['hint']); ?></div><?php endif; ?>
    <div class="dts-upload-name" role="status" data-dts-upload-name></div>
    <button type="button" class="dts-link-button" data-dts-upload-remove hidden>Remove file</button>
    <div class="invalid-feedback<?php echo !empty($uiUpload['error']) ? ' d-block' : ''; ?>" id="<?php echo dtsUiEscape($uploadId); ?>-error" role="alert" data-dts-upload-error><?php echo dtsUiEscape($uiUpload['error'] ?? ''); ?></div>
</div>
