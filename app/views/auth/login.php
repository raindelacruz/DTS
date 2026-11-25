<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo SITENAME; ?> - Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php require APPROOT.'/views/layout/public_head.php'; ?>
</head>
<body class="dts-auth dts-auth-login">
<a class="dts-public-skip" href="#dts-public-content">Skip to form</a>
    <main class="auth-card" id="dts-public-content">
        <div class="auth-brand">
            <img src="<?php echo URLROOT; ?>/assets/logo-nfa-da.jpg" alt="NFA Logo">
            <h1><?php echo SITENAME; ?></h1>
        </div>

        <h2 class="dts-auth-title">Sign in</h2>
        <div class="auth-help">Sign in with your ID number and password. If you are new, register first and wait for account activation before trying to log in.</div>

        <?php if (!empty($data['error'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($data['error']); ?></div>
        <?php endif; ?>

        <?php if (!empty($data['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($data['success']); ?></div>
        <?php endif; ?>

        <?php if (!empty($data['message'])): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($data['message']); ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <?php echo csrfInput('login'); ?>
            <div class="field">
                <label for="id_number">ID Number</label>
                <input id="id_number" type="text" name="id_number" value="<?php echo htmlspecialchars($data['values']['id_number'] ?? ''); ?>" class="<?php echo !empty($data['errors']['id_number']) ? 'is-invalid' : ''; ?>" required>
                <?php if (!empty($data['errors']['id_number'])): ?>
                    <div class="field-error"><?php echo htmlspecialchars($data['errors']['id_number']); ?></div>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="password-field">
                    <input id="password" type="password" name="password" class="<?php echo !empty($data['errors']['password']) ? 'is-invalid' : ''; ?>" required>
                    <button type="button" class="password-toggle" aria-label="Show password" aria-pressed="false" data-password-toggle="password">
                        <svg class="icon-eye" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="icon-eye-off" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M3 3l18 18"></path>
                            <path d="M10.6 10.6A2 2 0 0 0 13.4 13.4"></path>
                            <path d="M9.9 4.2A10.5 10.5 0 0 1 12 4c6.5 0 10 8 10 8a18.2 18.2 0 0 1-3.1 4.4"></path>
                            <path d="M6.6 6.6C3.8 8.5 2 12 2 12s3.5 8 10 8a9.7 9.7 0 0 0 4.8-1.3"></path>
                        </svg>
                    </button>
                </div>
                <?php if (!empty($data['errors']['password'])): ?>
                    <div class="field-error"><?php echo htmlspecialchars($data['errors']['password']); ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-primary">Login</button>
        </form>

        <div class="auth-link">
            <a href="<?php echo URLROOT; ?>/auth/register">Register</a> · <a href="<?php echo URLROOT; ?>/auth/forgotPassword">Forgot password?</a>
        </div>
    </main>
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.getElementById(button.getAttribute('data-password-toggle'));
                if (!input) {
                    return;
                }

                var shouldShow = input.type === 'password';
                input.type = shouldShow ? 'text' : 'password';
                button.classList.toggle('is-visible', shouldShow);
                button.setAttribute('aria-pressed', shouldShow ? 'true' : 'false');
                button.setAttribute('aria-label', shouldShow ? 'Hide password' : 'Show password');
                input.focus();
            });
        });
    </script>
</body>
</html>
