<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/config/database.php';

$message = null;
$error = null;

if (is_post()) {
    try {
        $schema = file_get_contents(__DIR__ . '/data/schema.sql');
        db()->exec($schema);

        $stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute(['admin@campuscore.test']);
        $exists = $stmt->fetch();

        if (!$exists) {
            $insert = db()->prepare('INSERT INTO users (full_name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)');
            $insert->execute([
                'System Administrator',
                'admin@campuscore.test',
                password_hash('admin123', PASSWORD_DEFAULT),
                'admin',
                '+256700000000',
            ]);
        }

        $stmt->execute(['lecturer@campuscore.test']);
        $lecturerExists = $stmt->fetch();
        if (!$lecturerExists) {
            db()->prepare('INSERT INTO users (full_name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)')
                ->execute([
                    'Demo Lecturer',
                    'lecturer@campuscore.test',
                    password_hash('lecturer123', PASSWORD_DEFAULT),
                    'lecturer',
                    '+256700000001',
                ]);
        }

        $stmt->execute(['student@campuscore.test']);
        $studentExists = $stmt->fetch();
        if (!$studentExists) {
            db()->prepare('INSERT INTO users (full_name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)')
                ->execute([
                    'Demo Student',
                    'student@campuscore.test',
                    password_hash('student123', PASSWORD_DEFAULT),
                    'student',
                    '+256700000002',
                ]);
        }

        $message = 'Setup completed successfully. Demo logins are ready for admin, lecturer, and student roles.';
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(page_title('Setup')) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="login-shell">
    <section class="login-hero">
        <div class="hero-chip">Installation wizard</div>
        <h1>KIU System Setup</h1>
        <p>Create the MySQL database in Laragon first, then run this installer to generate all tables and the default KIU admin, lecturer, and student demo accounts.</p>
    </section>

    <section class="login-panel">
        <div class="login-card">
            <h2>Run installer</h2>
            <p>Make sure `config/app.php` contains the correct MySQL credentials before continuing.</p>

            <?php if ($message): ?>
                <div class="alert success"><?= e($message) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <button class="btn-primary" type="submit">Create tables and seed admin</button>
            </form>

            <div class="split-note">
                <span>Database name expected by default: <strong><?= e(DB_NAME) ?></strong></span>
                <span>After setup, go to <a href="login.php"><strong>login.php</strong></a>.</span>
            </div>
        </div>
    </section>
</div>
</body>
</html>
