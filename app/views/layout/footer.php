        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo URLROOT; ?>/assets/dts-shell.js?v=<?php echo filemtime(dirname(APPROOT) . '/public/assets/dts-shell.js'); ?>" defer></script>
<script src="<?php echo URLROOT; ?>/assets/dts-components.js" defer></script>
<?php if (in_array($dtsModule ?? '', ['documents', 'dashboard'], true)): ?><script src="<?php echo URLROOT; ?>/assets/dts-documents.js" defer></script><?php endif; ?>
<?php if (!empty($dtsDocumentDetail)): ?><script src="<?php echo URLROOT; ?>/assets/dts-document-details.js" defer></script><?php endif; ?>
<?php if (($dtsModule ?? '') === 'action-slips'): ?><script src="<?php echo URLROOT; ?>/assets/dts-action-slips.js" defer></script><?php endif; ?>
<?php if (($dtsModule ?? '') === 'profile'): ?><script src="<?php echo URLROOT; ?>/assets/dts-auth.js" defer></script><?php endif; ?>
</body>
</html>
