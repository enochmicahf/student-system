<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if (is_post() && has_role(['admin', 'lecturer'])) {
    try {
        db()->prepare('INSERT INTO student_unit_enrollments (student_id, unit_id, academic_year, semester) VALUES (?, ?, ?, ?)')
            ->execute([
                (int) $_POST['student_id'],
                (int) $_POST['unit_id'],
                trim($_POST['academic_year']),
                (int) $_POST['semester'],
            ]);
        log_action(current_user()['id'], 'unit_enrollment_created', 'Enrolled student into unit');
        flash('success', 'Student enrolled into unit.');
    } catch (Throwable $e) {
        flash('error', 'Could not enroll student. ' . $e->getMessage());
    }
    redirect_to('enrollments.php');
}

$title = page_title('Unit Enrollments');
$students = fetch_all_safe('SELECT id, student_number, first_name, last_name FROM students ORDER BY first_name');
$units = fetch_all_safe('SELECT id, code, title FROM units ORDER BY title');
$enrollments = fetch_all_safe('
    SELECT e.*, s.student_number, CONCAT(s.first_name, " ", s.last_name) AS student_name, u.code AS unit_code, u.title AS unit_title
    FROM student_unit_enrollments e
    LEFT JOIN students s ON s.id = e.student_id
    LEFT JOIN units u ON u.id = e.unit_id
    ORDER BY e.id DESC
');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Student Unit Enrollment</h2>
            <p>Register students into course units by semester and academic year.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Enroll student</h3>
            <form method="post">
                <div class="form-grid">
                    <label>Student
                        <select name="student_id" required>
                            <option value="">Select student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= (int) $student['id'] ?>"><?= e($student['student_number'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Unit
                        <select name="unit_id" required>
                            <option value="">Select unit</option>
                            <?php foreach ($units as $unit): ?>
                                <option value="<?= (int) $unit['id'] ?>"><?= e($unit['code'] . ' - ' . $unit['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Academic year<input name="academic_year" value="2026/2027" required></label>
                    <label>Semester<input type="number" name="semester" min="1" value="1" required></label>
                </div>
                <button class="btn-primary" type="submit">Save enrollment</button>
            </form>
        </div>

        <div class="card">
            <h3>Enrollment list</h3>
            <table>
                <thead><tr><th>Student</th><th>Unit</th><th>Year</th><th>Semester</th></tr></thead>
                <tbody>
                <?php foreach ($enrollments as $enrollment): ?>
                    <tr>
                        <td><?= e($enrollment['student_name']) ?></td>
                        <td><?= e($enrollment['unit_code'] . ' - ' . $enrollment['unit_title']) ?></td>
                        <td><?= e($enrollment['academic_year']) ?></td>
                        <td><?= e((string) $enrollment['semester']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
