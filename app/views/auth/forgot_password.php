<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reset password - <?php echo htmlspecialchars(SITENAME); ?>
</title>
<?php require APPROOT.'/views/layout/public_head.php'; ?>
</head>
<body class="dts-auth dts-auth-forgot_password">
<main class="card" id="dts-public-content">
<?php require APPROOT.'/views/layout/public_brand.php'; ?>
<h1>Reset password</h1>
<?php if (!empty($disabled)): ?>
<p class="notice">
<?php echo htmlspecialchars($message); ?>
</p>
<?php elseif ($message): ?>
<p>
<?php echo htmlspecialchars($message); ?>
</p>
<?php if (!empty($developmentResetUrl) && APP_ENV !== 'production'): ?>
<p class="dev-reset">
<strong>Local development reset link</strong>
<a href="<?php echo htmlspecialchars($developmentResetUrl, ENT_QUOTES, 'UTF-8'); ?>">
<?php echo htmlspecialchars($developmentResetUrl); ?>
</a>
</p>
<?php endif; ?>
<?php else: ?>
<p>Enter your account email address.</p>
<form method="post">
<?php echo csrfInput(); ?>
<label for="reset_email">Email address</label>
<input id="reset_email" type="email" name="email" autocomplete="email" required>
<button type="submit">Send reset instructions</button>
</form>
<?php endif; ?>
<p>
<a href="<?php echo URLROOT; ?>/auth/login">Back to login</a>
</p>
</main>
</body>
</html>
