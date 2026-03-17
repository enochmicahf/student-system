<?php
require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    redirect_to('dashboard.php');
}

$dbError = null;

if (is_post()) {
    try {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = ? AND status = "active" LIMIT 1');
        $stmt->execute([trim($_POST['email'] ?? '')]);
        $user = $stmt->fetch();

        if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];

            flash('success', 'Welcome back, ' . $user['full_name'] . '.');
            redirect_to('dashboard.php');
        }

        flash('error', 'Invalid email or password.');
        redirect_to('login.php');
    } catch (Throwable $e) {
        $dbError = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(page_title('Login')) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="login-shell">
    <section class="login-hero">
        <div class="hero-chip">KIU localhost-ready for Laragon</div>
        <h1>KIU Student & Lecturer Management</h1>
        <p>A KIU-themed green-and-gold campus dashboard with role-based access for admin, lecturers, and students.</p>
        <div class="split-note">
            <strong>Kampala International University</strong>
            <span>Students, lecturers, courses, timetable, attendance, grading, finance, communication, reports, documents, examinations, library, and hostel workflows.</span>
        </div>
    </section>

    <section class="login-panel">
        <div class="login-card">
            <h2>Sign in</h2>
            <p>Use your campus account to access the dashboard.</p>

            <?php if ($message = flash('success')): ?>
                <div class="alert success"><?= e($message) ?></div>
            <?php endif; ?>

            <?php if ($message = flash('error')): ?>
                <div class="alert error"><?= e($message) ?></div>
            <?php endif; ?>

            <?php if ($dbError): ?>
                <div class="alert error">
                    Database connection failed. Update `config/app.php`, create the MySQL database, then open `setup.php`.
                    <br><small><?= e($dbError) ?></small>
                </div>
            <?php endif; ?>

            <form method="post">
                <label>Email<input type="email" name="email" placeholder="admin@campuscore.test" required></label>
                <label>Password<input type="password" name="password" placeholder="Enter password" required></label>
                <button class="btn-primary" type="submit">Login</button>
            </form>

            <div class="split-note">
                <span>First time setup? Open <a href="setup.php"><strong>setup.php</strong></a>.</span>
                <span>Need a password reset screen? Use <a href="password-reset.php"><strong>password-reset.php</strong></a>.</span>
            </div>
        </div>
    </section>
</div>
</body>
</html>
