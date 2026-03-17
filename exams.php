<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if (is_post() && has_role(['admin', 'lecturer'])) {
    try {
        db()->prepare('INSERT INTO exam_schedules (unit_id, exam_date, start_time, end_time, room_name, invigilator_name, status) VALUES (?, ?, ?, ?, ?, ?, ?)')
            ->execute([
                (int) $_POST['unit_id'],
                trim($_POST['exam_date']),
                trim($_POST['start_time']),
                trim($_POST['end_time']),
                trim($_POST['room_name']),
                trim($_POST['invigilator_name']),
                trim($_POST['status']),
            ]);
        log_action(current_user()['id'], 'exam_schedule_created', 'Created exam schedule');
        flash('success', 'Exam schedule added.');
    } catch (Throwable $e) {
        flash('error', 'Could not save exam schedule. ' . $e->getMessage());
    }
    redirect_to('exams.php');
}

$title = page_title('Examinations');
$units = fetch_all_safe('SELECT id, code, title FROM units ORDER BY title');
$exams = fetch_all_safe('
    SELECT e.*, u.code AS unit_code, u.title AS unit_title
    FROM exam_schedules e
    LEFT JOIN units u ON u.id = e.unit_id
    ORDER BY e.exam_date DESC, e.start_time DESC
');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Examination Management</h2>
            <p>Exam scheduling, room allocation, invigilator assignment, and publishing workflow.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Create exam schedule</h3>
            <form method="post">
                <div class="form-grid">
                    <label>Unit
                        <select name="unit_id" required>
                            <option value="">Select unit</option>
                            <?php foreach ($units as $unit): ?>
                                <option value="<?= (int) $unit['id'] ?>"><?= e($unit['code'] . ' - ' . $unit['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Exam date<input type="date" name="exam_date" required></label>
                    <label>Start time<input type="time" name="start_time" required></label>
                    <label>End time<input type="time" name="end_time" required></label>
                    <label>Room<input name="room_name" required></label>
                    <label>Invigilator<input name="invigilator_name" placeholder="Assigned invigilator"></label>
                    <label>Status
                        <select name="status">
                            <option value="draft">Draft</option>
                            <option value="approved">Approved</option>
                            <option value="published">Published</option>
                        </select>
                    </label>
                </div>
                <button class="btn-primary" type="submit">Save exam</button>
            </form>
        </div>

        <div class="card">
            <h3>Exam schedule</h3>
            <table>
                <thead><tr><th>Unit</th><th>Date</th><th>Time</th><th>Room</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($exams as $exam): ?>
                    <tr>
                        <td><?= e($exam['unit_code'] . ' - ' . $exam['unit_title']) ?></td>
                        <td><?= e(date('d M Y', strtotime($exam['exam_date']))) ?></td>
                        <td><?= e(substr($exam['start_time'], 0, 5) . ' - ' . substr($exam['end_time'], 0, 5)) ?></td>
                        <td><?= e($exam['room_name']) ?></td>
                        <td><span class="tag <?= $exam['status'] === 'published' ? 'green' : 'gold' ?>"><?= e(strtoupper($exam['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
