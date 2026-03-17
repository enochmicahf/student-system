<?php
require_once __DIR__ . '/includes/helpers.php';

$submitted = false;
if (is_post()) {
    $submitted = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(page_title('Password Reset')) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="login-shell">
    <section class="login-hero">
        <div class="hero-chip">Reset flow starter</div>
        <h1>Password Reset</h1>
        <p>This KIU reset screen is prepared for local testing. You can later connect it to email or SMS for production delivery.</p>
    </section>

    <section class="login-panel">
        <div class="login-card">
            <h2>Request reset</h2>
            <p>Enter the user email and the system can later be extended to send a secure reset link.</p>

            <?php if ($submitted): ?>
                <div class="alert success">Reset request captured for local development. Connect this page to email or SMS before production use.</div>
            <?php endif; ?>

            <form method="post">
                <label>Account email<input type="email" name="email" required></label>
                <button class="btn-primary" type="submit">Submit request</button>
            </form>
        </div>
    </section>
</div>
</body>
</html>
