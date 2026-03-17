<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if (is_post() && has_role(['admin', 'lecturer'])) {
    try {
        $uploaded = upload_document($_FILES['document'] ?? []);
        db()->prepare('INSERT INTO documents (title, owner_type, description, file_name) VALUES (?, ?, ?, ?)')
            ->execute([
                trim($_POST['title']),
                trim($_POST['owner_type']),
                trim($_POST['description']),
                $uploaded ?: trim($_POST['file_name']),
            ]);
        log_action(current_user()['id'], 'document_created', 'Saved document record ' . trim($_POST['title']));
        flash('success', 'Document record saved.');
    } catch (Throwable $e) {
        flash('error', 'Could not save document. ' . $e->getMessage());
    }
    redirect_to('documents.php');
}

$title = page_title('Documents');
$documents = fetch_all_safe('SELECT * FROM documents ORDER BY id DESC');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Document & File Management</h2>
            <p>Track notes, assignments, student documents, lecturer documents, and downloads.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Add document record</h3>
            <form method="post" enctype="multipart/form-data">
                <div class="form-grid">
                    <label>Title<input name="title" required></label>
                    <label>Owner type
                        <select name="owner_type">
                            <option value="system">System</option>
                            <option value="student">Student</option>
                            <option value="lecturer">Lecturer</option>
                        </select>
                    </label>
                    <label>File name<input name="file_name" placeholder="results-slip.pdf"></label>
                    <label>Upload file<input type="file" name="document"></label>
                    <label>Short description<input name="description"></label>
                </div>
                <button class="btn-primary" type="submit">Save record</button>
            </form>
        </div>

        <div class="card">
            <h3>Document center</h3>
            <table>
                <thead><tr><th>Title</th><th>Owner</th><th>File</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($documents as $document): ?>
                    <tr>
                        <td><?= e($document['title']) ?></td>
                        <td><?= e(ucfirst($document['owner_type'])) ?></td>
                        <td><?= e($document['file_name']) ?></td>
                        <td><?= e(date('d M Y', strtotime($document['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$documents): ?><div class="empty">No document records yet.</div><?php endif; ?>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
