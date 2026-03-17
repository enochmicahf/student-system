<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if (is_post() && has_role(['admin', 'lecturer'])) {
    try {
        db()->prepare('INSERT INTO announcements (title, body, target_role, created_by) VALUES (?, ?, ?, ?)')
            ->execute([
                trim($_POST['title']),
                trim($_POST['body']),
                trim($_POST['target_role']),
                current_user()['id'],
            ]);
        flash('success', 'Announcement posted.');
    } catch (Throwable $e) {
        flash('error', 'Could not post announcement. ' . $e->getMessage());
    }
    redirect_to('communication.php');
}

$title = page_title('Communication');
$announcements = fetch_all_safe('SELECT * FROM announcements ORDER BY id DESC');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Communication Module</h2>
            <p>Announcements, notice board posts, and a base for SMS or email integration.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Post announcement</h3>
            <form method="post">
                <div class="form-grid">
                    <label style="grid-column:1 / -1;">Title<input name="title" required></label>
                    <label>Audience
                        <select name="target_role">
                            <option value="all">All users</option>
                            <option value="student">Students</option>
                            <option value="lecturer">Lecturers</option>
                            <option value="admin">Admins</option>
                        </select>
                    </label>
                </div>
                <label>Message<textarea name="body" required></textarea></label>
                <button class="btn-primary" type="submit">Publish</button>
            </form>
        </div>

        <div class="card">
            <h3>Notice board</h3>
            <table>
                <thead><tr><th>Title</th><th>Audience</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($announcements as $item): ?>
                    <tr>
                        <td><?= e($item['title']) ?></td>
                        <td><?= e(strtoupper($item['target_role'])) ?></td>
                        <td><?= e(date('d M Y', strtotime($item['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$announcements): ?><div class="empty">No announcements posted yet.</div><?php endif; ?>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
