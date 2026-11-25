    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo htmlspecialchars(SITENAME, ENT_QUOTES, 'UTF-8'); ?></title>
        <?php require APPROOT.'/views/layout/public_head.php'; ?>
    </head>
    <body class="dts-auth dts-auth-error">
        <main class="card" id="dts-public-content"><?php require APPROOT.'/views/layout/public_brand.php'; ?>
            <h1>Something went wrong</h1>
            <p>We couldn't complete your request right now. The issue has been logged, and no internal details were exposed.</p>
            <p><a href="<?php echo htmlspecialchars(isset($_SESSION['user_id']) ? URLROOT . '/dashboard' : URLROOT . '/auth/login', ENT_QUOTES, 'UTF-8'); ?>">Continue</a></p>
        </main>
    </body>
    </html>
