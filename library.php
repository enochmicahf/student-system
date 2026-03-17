<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if (is_post()) {
    try {
        if (($_POST['entity'] ?? '') === 'book' && has_role(['admin', 'lecturer'])) {
            db()->prepare('INSERT INTO books (isbn, title, author_name, available_copies) VALUES (?, ?, ?, ?)')
                ->execute([
                    trim($_POST['isbn']),
                    trim($_POST['title']),
                    trim($_POST['author_name']),
                    (int) $_POST['available_copies'],
                ]);
            flash('success', 'Book added to library.');
        }

        if (($_POST['entity'] ?? '') === 'borrow' && has_role(['admin', 'lecturer'])) {
            db()->prepare('INSERT INTO borrowings (book_id, user_id, borrowed_at, due_date, fine_amount) VALUES (?, ?, ?, ?, ?)')
                ->execute([
                    (int) $_POST['book_id'],
                    (int) $_POST['user_id'],
                    trim($_POST['borrowed_at']),
                    trim($_POST['due_date']),
                    0,
                ]);
            flash('success', 'Borrowing record created.');
        }
    } catch (Throwable $e) {
        flash('error', 'Library action failed. ' . $e->getMessage());
    }
    redirect_to('library.php');
}

$title = page_title('Library');
$books = fetch_all_safe('SELECT * FROM books ORDER BY id DESC');
$users = fetch_all_safe('SELECT id, full_name, role FROM users ORDER BY full_name');
$borrowings = fetch_all_safe('
    SELECT b.title, br.borrowed_at, br.due_date, br.returned_at, br.fine_amount, u.full_name
    FROM borrowings br
    LEFT JOIN books b ON b.id = br.book_id
    LEFT JOIN users u ON u.id = br.user_id
    ORDER BY br.id DESC
');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Library Integration</h2>
            <p>Book issue and return, fine tracking, and borrowing history.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Add book</h3>
            <form method="post">
                <input type="hidden" name="entity" value="book">
                <div class="form-grid">
                    <label>ISBN<input name="isbn"></label>
                    <label>Copies<input type="number" name="available_copies" value="1"></label>
                    <label>Title<input name="title" required></label>
                    <label>Author<input name="author_name" required></label>
                </div>
                <button class="btn-primary" type="submit">Save book</button>
            </form>
        </div>

        <div class="card">
            <h3>Issue book</h3>
            <form method="post">
                <input type="hidden" name="entity" value="borrow">
                <div class="form-grid">
                    <label>Book
                        <select name="book_id" required>
                            <option value="">Select book</option>
                            <?php foreach ($books as $book): ?>
                                <option value="<?= (int) $book['id'] ?>"><?= e($book['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>User
                        <select name="user_id" required>
                            <option value="">Select user</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?= (int) $user['id'] ?>"><?= e($user['full_name'] . ' - ' . ucfirst($user['role'])) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Borrowed date<input type="date" name="borrowed_at" value="<?= e(date('Y-m-d')) ?>" required></label>
                    <label>Due date<input type="date" name="due_date" required></label>
                </div>
                <button class="btn-primary" type="submit">Save borrowing</button>
            </form>
        </div>
    </section>

    <section class="grid cols-2" style="margin-top:18px;">
        <div class="card">
            <h3>Books</h3>
            <table>
                <thead><tr><th>Title</th><th>Author</th><th>Copies</th></tr></thead>
                <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= e($book['title']) ?></td>
                        <td><?= e($book['author_name']) ?></td>
                        <td><?= e((string) $book['available_copies']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card">
            <h3>Borrowing history</h3>
            <table>
                <thead><tr><th>User</th><th>Book</th><th>Borrowed</th><th>Due</th></tr></thead>
                <tbody>
                <?php foreach ($borrowings as $borrowing): ?>
                    <tr>
                        <td><?= e($borrowing['full_name']) ?></td>
                        <td><?= e($borrowing['title']) ?></td>
                        <td><?= e($borrowing['borrowed_at']) ?></td>
                        <td><?= e($borrowing['due_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
