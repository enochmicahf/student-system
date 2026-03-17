<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if (is_post() && has_role(['admin'])) {
    try {
        if (($_POST['entity'] ?? '') === 'room') {
            db()->prepare('INSERT INTO hostel_rooms (hostel_name, room_code, capacity) VALUES (?, ?, ?)')
                ->execute([
                    trim($_POST['hostel_name']),
                    trim($_POST['room_code']),
                    (int) $_POST['capacity'],
                ]);
            flash('success', 'Hostel room added.');
        }

        if (($_POST['entity'] ?? '') === 'allocation') {
            db()->prepare('INSERT INTO hostel_allocations (student_id, room_id, semester_label) VALUES (?, ?, ?)')
                ->execute([
                    (int) $_POST['student_id'],
                    (int) $_POST['room_id'],
                    trim($_POST['semester_label']),
                ]);
            flash('success', 'Hostel room allocated.');
        }
    } catch (Throwable $e) {
        flash('error', 'Hostel action failed. ' . $e->getMessage());
    }
    redirect_to('hostel.php');
}

$title = page_title('Hostel');
$rooms = fetch_all_safe('SELECT * FROM hostel_rooms ORDER BY id DESC');
$students = fetch_all_safe('SELECT id, student_number, first_name, last_name FROM students ORDER BY first_name');
$allocations = fetch_all_safe('
    SELECT h.hostel_name, h.room_code, a.semester_label, CONCAT(s.first_name, " ", s.last_name) AS student_name
    FROM hostel_allocations a
    LEFT JOIN hostel_rooms h ON h.id = a.room_id
    LEFT JOIN students s ON s.id = a.student_id
    ORDER BY a.id DESC
');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Hostel & Accommodation</h2>
            <p>Room allocation, hostel occupancy, and accommodation records.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Add hostel room</h3>
            <form method="post">
                <input type="hidden" name="entity" value="room">
                <div class="form-grid">
                    <label>Hostel name<input name="hostel_name" required></label>
                    <label>Room code<input name="room_code" required></label>
                    <label style="grid-column:1 / -1;">Capacity<input type="number" name="capacity" value="2" required></label>
                </div>
                <button class="btn-primary" type="submit">Save room</button>
            </form>
        </div>
        <div class="card">
            <h3>Allocate room</h3>
            <form method="post">
                <input type="hidden" name="entity" value="allocation">
                <div class="form-grid">
                    <label>Student
                        <select name="student_id" required>
                            <option value="">Select student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= (int) $student['id'] ?>"><?= e($student['student_number'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Room
                        <select name="room_id" required>
                            <option value="">Select room</option>
                            <?php foreach ($rooms as $room): ?>
                                <option value="<?= (int) $room['id'] ?>"><?= e($room['hostel_name'] . ' - ' . $room['room_code']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label style="grid-column:1 / -1;">Semester label<input name="semester_label" value="Semester 1 2026/2027" required></label>
                </div>
                <button class="btn-primary" type="submit">Save allocation</button>
            </form>
        </div>
    </section>

    <section class="grid cols-2" style="margin-top:18px;">
        <div class="card">
            <h3>Rooms</h3>
            <table>
                <thead><tr><th>Hostel</th><th>Room</th><th>Capacity</th></tr></thead>
                <tbody>
                <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td><?= e($room['hostel_name']) ?></td>
                        <td><?= e($room['room_code']) ?></td>
                        <td><?= e((string) $room['capacity']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="card">
            <h3>Allocations</h3>
            <table>
                <thead><tr><th>Student</th><th>Room</th><th>Semester</th></tr></thead>
                <tbody>
                <?php foreach ($allocations as $allocation): ?>
                    <tr>
                        <td><?= e($allocation['student_name']) ?></td>
                        <td><?= e($allocation['hostel_name'] . ' - ' . $allocation['room_code']) ?></td>
                        <td><?= e($allocation['semester_label']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
