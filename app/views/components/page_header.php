<?php
require_once __DIR__ . '/ui.php';
$uiHeader = $uiHeader ?? [];
?>
<div class="dts-page-header">
    <div>
        <?php if (!empty($uiHeader['breadcrumbs'])): ?>
            <nav aria-label="Breadcrumb"><ol class="dts-breadcrumbs">
                <?php foreach ($uiHeader['breadcrumbs'] as $crumb): ?>
                    <li><?php if (!empty($crumb['url'])): ?><a href="<?php echo dtsUiUrl($crumb['url']); ?>"><?php echo dtsUiEscape($crumb['label']); ?></a><?php else: ?><span aria-current="page"><?php echo dtsUiEscape($crumb['label']); ?></span><?php endif; ?></li>
                <?php endforeach; ?>
            </ol></nav>
        <?php endif; ?>
        <h1><?php echo dtsUiEscape($uiHeader['title'] ?? ''); ?></h1>
        <?php if (!empty($uiHeader['description'])): ?><p class="dts-page-description"><?php echo dtsUiEscape($uiHeader['description']); ?></p><?php endif; ?>
    </div>
    <?php if (!empty($uiHeader['actions'])): ?><div class="dts-header-actions">
        <?php foreach ($uiHeader['actions'] as $action): ?>
            <a href="<?php echo dtsUiUrl($action['url']); ?>" class="btn <?php echo !empty($action['primary']) ? 'btn-primary' : 'btn-outline-secondary'; ?>"><?php echo dtsUiEscape($action['label']); ?></a>
        <?php endforeach; ?>
    </div><?php endif; ?>
</div>
