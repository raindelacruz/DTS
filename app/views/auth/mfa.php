<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Two-factor verification - <?php echo htmlspecialchars(SITENAME); ?>
</title>
<?php require APPROOT.'/views/layout/public_head.php'; ?>
</head>
<body class="dts-auth dts-auth-mfa">
<main class="card" id="dts-public-content">
<?php require APPROOT.'/views/layout/public_brand.php'; ?>
<h1>Two-factor verification</h1>
<p>Enter the six-digit code from your authenticator app.</p>
<?php if ($error): ?>
<p class="error">
<?php echo htmlspecialchars($error); ?>
</p>
<?php endif; ?>
<form method="post">
<?php echo csrfInput(); ?>
<label for="code">Verification code</label>
<input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required autofocus>
<div class="check">
<input id="remember_device" name="remember_device" type="checkbox" value="1" checked>
<label for="remember_device">Remember this device for <?php echo (int) $rememberDeviceDays; ?> days</label>
</div>
<button type="submit">Verify</button>
</form>
</main>
</body>
</html>
