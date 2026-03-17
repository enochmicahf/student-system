<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if (is_post() && has_role(['admin', 'lecturer'])) {
    try {
        db()->prepare('
            INSERT INTO timetable_entries (unit_id, lecturer_id, day_name, start_time, end_time, room_name, group_name)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ')->execute([
            (int) $_POST['unit_id'],
            $_POST['lecturer_id'] !== '' ? (int) $_POST['lecturer_id'] : null,
            trim($_POST['day_name']),
            trim($_POST['start_time']),
            trim($_POST['end_time']),
            trim($_POST['room_name']),
            trim($_POST['group_name']),
        ]);
        flash('success', 'Timetable entry added.');
    } catch (Throwable $e) {
        flash('error', 'Could not add timetable entry. ' . $e->getMessage());
    }
    redirect_to('timetable.php');
}

$title = page_title('Timetable');
$units = fetch_all_safe('SELECT id, code, title FROM units ORDER BY title');
$lecturers = fetch_all_safe('SELECT id, first_name, last_name FROM lecturers ORDER BY first_name');
$entries = fetch_all_safe('
    SELECT t.*, u.code AS unit_code, u.title AS unit_title, CONCAT(l.first_name, " ", l.last_name) AS lecturer_name
    FROM timetable_entries t
    LEFT JOIN units u ON u.id = t.unit_id
    LEFT JOIN lecturers l ON l.id = t.lecturer_id
    ORDER BY FIELD(day_name,"Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday"), start_time
');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Class & Timetable Management</h2>
            <p>Lecture room allocation, class schedules, and a base for clash checking.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Create timetable entry</h3>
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
                    <label>Lecturer
                        <select name="lecturer_id">
                            <option value="">Select lecturer</option>
                            <?php foreach ($lecturers as $lecturer): ?>
                                <option value="<?= (int) $lecturer['id'] ?>"><?= e($lecturer['first_name'] . ' ' . $lecturer['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Day
                        <select name="day_name" required>
                            <option>Monday</option><option>Tuesday</option><option>Wednesday</option>
                            <option>Thursday</option><option>Friday</option><option>Saturday</option>
                        </select>
                    </label>
                    <label>Room<input name="room_name" required></label>
                    <label>Start time<input type="time" name="start_time" required></label>
                    <label>End time<input type="time" name="end_time" required></label>
                    <label style="grid-column:1 / -1;">Class / Group<input name="group_name" placeholder="BCS Y1 Sem 1"></label>
                </div>
                <button class="btn-primary" type="submit">Save timetable</button>
            </form>
        </div>

        <div class="card">
            <h3>Current timetable</h3>
            <table>
                <thead><tr><th>Day</th><th>Unit</th><th>Time</th><th>Room</th></tr></thead>
                <tbody>
                <?php foreach ($entries as $entry): ?>
                    <tr>
                        <td><?= e($entry['day_name']) ?></td>
                        <td><?= e($entry['unit_code'] . ' - ' . $entry['unit_title']) ?></td>
                        <td><?= e(substr($entry['start_time'], 0, 5) . ' - ' . substr($entry['end_time'], 0, 5)) ?></td>
                        <td><?= e($entry['room_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$entries): ?><div class="empty">No timetable entries added yet.</div><?php endif; ?>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>

