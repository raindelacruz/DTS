<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Set up MFA - <?php echo htmlspecialchars(SITENAME); ?></title>
    <?php require APPROOT.'/views/layout/public_head.php'; ?>
</head>
<body class="dts-auth dts-auth-mfa_setup">
<main class="card" id="dts-public-content"><?php require APPROOT.'/views/layout/public_brand.php'; ?>
    <h1>Secure your account</h1>
    <p>Scan this QR code with Google Authenticator, Microsoft Authenticator, Authy, or another TOTP authenticator app.</p>

    <div class="qr">
        <?php if ($qrCodeDataUri !== ''): ?>
            <img src="<?php echo htmlspecialchars($qrCodeDataUri, ENT_QUOTES, 'UTF-8'); ?>" alt="MFA setup QR code">
        <?php else: ?>
            <div
                id="mfa-qr-fallback"
                class="qr-fallback"
                data-provisioning-uri="<?php echo htmlspecialchars($provisioningUri, ENT_QUOTES, 'UTF-8'); ?>"
            >Preparing QR code...</div>
        <?php endif; ?>
    </div>

    <details <?php echo $qrCodeDataUri === '' ? 'open' : ''; ?>>
        <summary>Manual setup key</summary>
        <strong>Secret</strong>
        <code><?php echo htmlspecialchars($secret); ?></code>
        <strong>Provisioning URI</strong>
        <code><?php echo htmlspecialchars($provisioningUri); ?></code>
    </details>

    <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post">
        <?php echo csrfInput(); ?>
        <label for="code">Enter the generated six-digit code</label>
        <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus>
        <div class="check">
            <input id="remember_device" name="remember_device" type="checkbox" value="1" checked>
            <label for="remember_device">Remember this device for <?php echo (int) $rememberDeviceDays; ?> days</label>
        </div>
        <button type="submit">Enable MFA</button>
    </form>
</main>

<?php if ($qrCodeDataUri === ''): ?>
    <script src="<?php echo htmlspecialchars(URLROOT, ENT_QUOTES, 'UTF-8'); ?>/assets/qrcode-generator.js"></script>
    <script>
        (function () {
            var target = document.getElementById('mfa-qr-fallback');
            if (!target || typeof qrcode !== 'function') {
                return;
            }

            try {
                var qr = qrcode(0, 'M');
                qr.addData(target.getAttribute('data-provisioning-uri') || '');
                qr.make();
                target.innerHTML = qr.createSvgTag(5, 4, 'MFA setup QR code');
                target.className = '';
            } catch (error) {
                target.textContent = 'Use the manual setup key below.';
            }
        })();
    </script>
<?php endif; ?>
</body>
</html>
