<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if (is_post() && has_role(['admin', 'lecturer'])) {
    try {
        if (($_POST['entity'] ?? '') === 'session') {
            db()->prepare('INSERT INTO attendance_sessions (unit_id, session_date, session_type, taken_by) VALUES (?, ?, ?, ?)')
                ->execute([
                    (int) $_POST['unit_id'],
                    trim($_POST['session_date']),
                    trim($_POST['session_type']),
                    current_user()['id'],
                ]);
            log_action(current_user()['id'], 'attendance_session_created', 'Created attendance session');
            flash('success', 'Attendance session created.');
        }

        if (($_POST['entity'] ?? '') === 'record') {
            db()->prepare('INSERT INTO attendance_records (session_id, student_id, status) VALUES (?, ?, ?)')
                ->execute([
                    (int) $_POST['session_id'],
                    (int) $_POST['student_id'],
                    trim($_POST['status']),
                ]);
            log_action(current_user()['id'], 'attendance_record_created', 'Recorded attendance');
            flash('success', 'Attendance record saved.');
        }
    } catch (Throwable $e) {
        flash('error', 'Attendance action failed. ' . $e->getMessage());
    }
    redirect_to('attendance.php');
}

$title = page_title('Attendance');
$units = fetch_all_safe('SELECT id, code, title FROM units ORDER BY title');
$students = fetch_all_safe('SELECT id, student_number, first_name, last_name FROM students ORDER BY first_name');
$sessions = fetch_all_safe('
    SELECT a.*, u.code AS unit_code, u.title AS unit_title
    FROM attendance_sessions a
    LEFT JOIN units u ON u.id = a.unit_id
    ORDER BY a.session_date DESC, a.id DESC
');
$records = fetch_all_safe('
    SELECT r.*, a.session_date, u.code AS unit_code, CONCAT(s.first_name, " ", s.last_name) AS student_name
    FROM attendance_records r
    LEFT JOIN attendance_sessions a ON a.id = r.session_id
    LEFT JOIN units u ON u.id = a.unit_id
    LEFT JOIN students s ON s.id = r.student_id
    ORDER BY r.id DESC
');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Attendance Management</h2>
            <p>Daily or per-class attendance sessions for students and lecturers.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Create attendance session</h3>
            <form method="post">
                <input type="hidden" name="entity" value="session">
                <div class="form-grid">
                    <label>Unit
                        <select name="unit_id" required>
                            <option value="">Select unit</option>
                            <?php foreach ($units as $unit): ?>
                                <option value="<?= (int) $unit['id'] ?>"><?= e($unit['code'] . ' - ' . $unit['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Session date<input type="date" name="session_date" value="<?= e(date('Y-m-d')) ?>" required></label>
                    <label style="grid-column:1 / -1;">Type
                        <select name="session_type">
                            <option value="lecture">Lecture</option>
                            <option value="tutorial">Tutorial</option>
                            <option value="lab">Lab</option>
                            <option value="exam">Exam</option>
                        </select>
                    </label>
                </div>
                <button class="btn-primary" type="submit">Create session</button>
            </form>
        </div>

        <div class="card">
            <h3>Record attendance</h3>
            <form method="post">
                <input type="hidden" name="entity" value="record">
                <div class="form-grid">
                    <label>Session
                        <select name="session_id" required>
                            <option value="">Select session</option>
                            <?php foreach ($sessions as $session): ?>
                                <option value="<?= (int) $session['id'] ?>"><?= e($session['unit_code'] . ' - ' . date('d M Y', strtotime($session['session_date']))) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Student
                        <select name="student_id" required>
                            <option value="">Select student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= (int) $student['id'] ?>"><?= e($student['student_number'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label style="grid-column:1 / -1;">Status
                        <select name="status">
                            <option value="present">Present</option>
                            <option value="absent">Absent</option>
                            <option value="late">Late</option>
                            <option value="excused">Excused</option>
                        </select>
                    </label>
                </div>
                <button class="btn-primary" type="submit">Save record</button>
            </form>
        </div>
    </section>

    <section class="grid cols-2" style="margin-top:18px;">
        <div class="card">
            <h3>Attendance sessions</h3>
            <table>
                <thead><tr><th>Date</th><th>Unit</th><th>Type</th></tr></thead>
                <tbody>
                <?php foreach ($sessions as $session): ?>
                    <tr>
                        <td><?= e(date('d M Y', strtotime($session['session_date']))) ?></td>
                        <td><?= e($session['unit_code'] . ' - ' . $session['unit_title']) ?></td>
                        <td><span class="tag gold"><?= e(strtoupper($session['session_type'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$sessions): ?><div class="empty">No attendance sessions yet.</div><?php endif; ?>
        </div>

        <div class="card">
            <h3>Attendance records</h3>
            <table>
                <thead><tr><th>Student</th><th>Unit</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?= e($record['student_name']) ?></td>
                        <td><?= e($record['unit_code']) ?></td>
                        <td><?= e(date('d M Y', strtotime($record['session_date']))) ?></td>
                        <td><span class="tag <?= $record['status'] === 'present' ? 'green' : ($record['status'] === 'absent' ? 'red' : 'gold') ?>"><?= e(strtoupper($record['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
