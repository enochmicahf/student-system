<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if (is_post() && has_role(['admin', 'lecturer'])) {
    try {
        $assignment = (float) $_POST['assignment_mark'];
        $test = (float) $_POST['test_mark'];
        $coursework = (float) $_POST['coursework_mark'];
        $exam = (float) $_POST['exam_mark'];
        $total = $assignment + $test + $coursework + $exam;
        $grade = $total >= 80 ? 'A' : ($total >= 70 ? 'B' : ($total >= 60 ? 'C' : ($total >= 50 ? 'D' : 'F')));

        db()->prepare('
            INSERT INTO assessments (student_id, unit_id, assignment_mark, test_mark, coursework_mark, exam_mark, grade, comment)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ')->execute([
            (int) $_POST['student_id'],
            (int) $_POST['unit_id'],
            $assignment,
            $test,
            $coursework,
            $exam,
            $grade,
            trim($_POST['comment']),
        ]);
        flash('success', 'Marks recorded. Total: ' . number_format($total, 2) . ' Grade: ' . $grade);
    } catch (Throwable $e) {
        flash('error', 'Could not save marks. ' . $e->getMessage());
    }
    redirect_to('results.php');
}

$title = page_title('Results & Grading');
$students = fetch_all_safe('SELECT id, student_number, first_name, last_name FROM students ORDER BY first_name');
$units = fetch_all_safe('SELECT id, code, title FROM units ORDER BY title');
$assessments = fetch_all_safe('
    SELECT a.*, s.student_number, CONCAT(s.first_name, " ", s.last_name) AS student_name, u.code AS unit_code
    FROM assessments a
    LEFT JOIN students s ON s.id = a.student_id
    LEFT JOIN units u ON u.id = a.unit_id
    ORDER BY a.id DESC
');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Assessment & Grading</h2>
            <p>Assignments, tests, coursework, exams, auto totals, and grade summaries.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Enter marks</h3>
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
                    <label>Assignment<input type="number" step="0.01" name="assignment_mark" value="0"></label>
                    <label>Test<input type="number" step="0.01" name="test_mark" value="0"></label>
                    <label>Coursework<input type="number" step="0.01" name="coursework_mark" value="0"></label>
                    <label>Exam<input type="number" step="0.01" name="exam_mark" value="0"></label>
                </div>
                <label>Comment<textarea name="comment" placeholder="Grade comment"></textarea></label>
                <button class="btn-primary" type="submit">Save result</button>
            </form>
        </div>

        <div class="card">
            <h3>Recorded results</h3>
            <table>
                <thead><tr><th>Student</th><th>Unit</th><th>Total</th><th>Grade</th></tr></thead>
                <tbody>
                <?php foreach ($assessments as $assessment): $total = $assessment['assignment_mark'] + $assessment['test_mark'] + $assessment['coursework_mark'] + $assessment['exam_mark']; ?>
                    <tr>
                        <td><?= e($assessment['student_name']) ?></td>
                        <td><?= e($assessment['unit_code']) ?></td>
                        <td><?= number_format($total, 2) ?></td>
                        <td><span class="tag <?= $assessment['grade'] === 'F' ? 'red' : 'green' ?>"><?= e($assessment['grade']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$assessments): ?><div class="empty">No results entered yet.</div><?php endif; ?>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>

