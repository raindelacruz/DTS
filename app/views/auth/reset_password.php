<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Choose password - <?php echo htmlspecialchars(SITENAME); ?>
</title>
<?php require APPROOT.'/views/layout/public_head.php'; ?>
</head>
<body class="dts-auth dts-auth-reset_password">
<main class="card" id="dts-public-content">
<?php require APPROOT.'/views/layout/public_brand.php'; ?>
<h1>Choose a new password</h1>
<?php if ($error): ?>
<p class="error">
<?php echo htmlspecialchars($error); ?>
</p>
<?php endif; ?>
<?php if ($reset): ?>
<p>Use at least <?php echo PASSWORD_MIN_LENGTH; ?> characters.</p>
<form method="post">
<?php echo csrfInput(); ?>
<label for="reset_password">New password</label>
<input id="reset_password" type="password" name="password" minlength="<?php echo PASSWORD_MIN_LENGTH; ?>" autocomplete="new-password" required>
<label for="reset_confirm_password">Confirm password</label>
<input id="reset_confirm_password" type="password" name="confirm_password" minlength="<?php echo PASSWORD_MIN_LENGTH; ?>" autocomplete="new-password" required>
<button type="submit">Reset password</button>
</form>
<?php endif; ?>
</main>
</body>
</html>
