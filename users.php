<?php
require_once __DIR__ . '/includes/auth.php';
require_roles(['admin']);

if (is_post()) {
    try {
        db()->prepare('INSERT INTO users (full_name, email, password, role, phone, status) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([
                trim($_POST['full_name']),
                trim($_POST['email']),
                password_hash($_POST['password'], PASSWORD_DEFAULT),
                trim($_POST['role']),
                trim($_POST['phone']),
                trim($_POST['status']),
            ]);
        log_action(current_user()['id'], 'user_created', 'Created user ' . trim($_POST['email']));
        flash('success', 'User account created.');
    } catch (Throwable $e) {
        flash('error', 'Could not create user account. ' . $e->getMessage());
    }
    redirect_to('users.php');
}

$title = page_title('User Accounts');
$users = fetch_all_safe('SELECT * FROM users ORDER BY id DESC');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>User Accounts & Login</h2>
            <p>Create admin, lecturer, and student accounts with role-based access.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Create user</h3>
            <form method="post">
                <div class="form-grid">
                    <label>Full name<input name="full_name" required></label>
                    <label>Email<input type="email" name="email" required></label>
                    <label>Password<input type="password" name="password" required></label>
                    <label>Phone<input name="phone"></label>
                    <label>Role
                        <select name="role">
                            <option value="admin">Admin</option>
                            <option value="lecturer">Lecturer</option>
                            <option value="student">Student</option>
                        </select>
                    </label>
                    <label>Status
                        <select name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </label>
                </div>
                <button class="btn-primary" type="submit">Save user</button>
            </form>
        </div>

        <div class="card">
            <h3>Existing users</h3>
            <table>
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($users as $account): ?>
                    <tr>
                        <td><?= e($account['full_name']) ?></td>
                        <td><?= e($account['email']) ?></td>
                        <td><span class="tag gold"><?= e(strtoupper($account['role'])) ?></span></td>
                        <td><span class="tag <?= $account['status'] === 'active' ? 'green' : 'red' ?>"><?= e(strtoupper($account['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
