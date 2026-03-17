<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$title = page_title('Profile');
$user = current_user();

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>User Profile</h2>
            <p>Basic account profile information for the signed-in user.</p>
        </div>
    </section>

    <section class="card">
        <table>
            <tr><th>Full name</th><td><?= e($user['full_name']) ?></td></tr>
            <tr><th>Email</th><td><?= e($user['email']) ?></td></tr>
            <tr><th>Role</th><td><?= e(role_label($user['role'])) ?></td></tr>
        </table>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>

