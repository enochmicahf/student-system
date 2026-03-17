<?php
require_once __DIR__ . '/includes/auth.php';
require_roles(['admin', 'lecturer']);

if (is_post()) {
    try {
        $stmt = db()->prepare('
            INSERT INTO students
            (user_id, student_number, first_name, last_name, gender, program_id, year_of_study, semester, email, phone, address, guardian_name, guardian_phone, enrollment_status, document_path)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $documentName = upload_document($_FILES['document'] ?? []);
        $stmt->execute([
            $_POST['user_id'] !== '' ? (int) $_POST['user_id'] : null,
            trim($_POST['student_number']),
            trim($_POST['first_name']),
            trim($_POST['last_name']),
            trim($_POST['gender']),
            $_POST['program_id'] !== '' ? (int) $_POST['program_id'] : null,
            (int) $_POST['year_of_study'],
            (int) $_POST['semester'],
            trim($_POST['email']),
            trim($_POST['phone']),
            trim($_POST['address']),
            trim($_POST['guardian_name']),
            trim($_POST['guardian_phone']),
            trim($_POST['enrollment_status']),
            $documentName,
        ]);

        log_action(current_user()['id'], 'student_created', 'Registered student ' . trim($_POST['student_number']));
        flash('success', 'Student registered successfully.');
        redirect_to('students.php');
    } catch (Throwable $e) {
        flash('error', 'Could not save student. ' . $e->getMessage());
        redirect_to('students.php');
    }
}

$title = page_title('Students');
$search = trim($_GET['q'] ?? '');
$studentsSql = '
    SELECT s.*, p.name AS program_name
    FROM students s
    LEFT JOIN programs p ON p.id = s.program_id
';
$studentsParams = [];

if ($search !== '') {
    $studentsSql .= ' WHERE s.student_number LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ? ';
    $studentsParams = ["%{$search}%", "%{$search}%", "%{$search}%"];
}

$studentsSql .= ' ORDER BY s.id DESC';
$students = fetch_all_safe($studentsSql, $studentsParams);
$programs = fetch_all_safe('SELECT id, name, code FROM programs ORDER BY name');
$studentUsers = fetch_all_safe("SELECT id, full_name, email FROM users WHERE role = 'student' ORDER BY full_name");

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Student Management</h2>
            <p>Registration, enrollment status, guardians, and contact details.</p>
        </div>
        <div class="actions">
            <a class="btn btn-light" href="reports.php">View reports</a>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Register student</h3>
            <form method="post" enctype="multipart/form-data">
                <div class="form-grid">
                    <label>Linked user account
                        <select name="user_id">
                            <option value="">None</option>
                            <?php foreach ($studentUsers as $studentUser): ?>
                                <option value="<?= (int) $studentUser['id'] ?>"><?= e($studentUser['full_name'] . ' - ' . $studentUser['email']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Student ID / Reg No.<input name="student_number" required></label>
                    <label>Program
                        <select name="program_id">
                            <option value="">Select program</option>
                            <?php foreach ($programs as $program): ?>
                                <option value="<?= (int) $program['id'] ?>"><?= e($program['name'] . ' (' . $program['code'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>First name<input name="first_name" required></label>
                    <label>Last name<input name="last_name" required></label>
                    <label>Gender
                        <select name="gender">
                            <option>Male</option>
                            <option>Female</option>
                        </select>
                    </label>
                    <label>Year of study<input name="year_of_study" type="number" min="1" value="1" required></label>
                    <label>Semester<input name="semester" type="number" min="1" value="1" required></label>
                    <label>Status
                        <select name="enrollment_status">
                            <option value="active">Active</option>
                            <option value="pending">Pending</option>
                            <option value="deferred">Deferred</option>
                            <option value="graduated">Graduated</option>
                        </select>
                    </label>
                    <label>Email<input type="email" name="email"></label>
                    <label>Phone<input name="phone"></label>
                    <label>Guardian name<input name="guardian_name"></label>
                    <label>Guardian phone<input name="guardian_phone"></label>
                    <label>Student document<input type="file" name="document"></label>
                </div>
                <label>Address<textarea name="address"></textarea></label>
                <button class="btn-primary" type="submit">Save student</button>
            </form>
        </div>

        <div class="card">
            <div class="section-title">
                <div>
                    <h3>Registered students</h3>
                    <p>Search-ready list for admissions and academic records.</p>
                </div>
            </div>
            <form method="get">
                <label>Search by student name or ID<input name="q" value="<?= e($search) ?>" placeholder="Search student"></label>
                <button class="btn-light" type="submit">Search</button>
            </form>
            <table>
                <thead><tr><th>Student No.</th><th>Name</th><th>Program</th><th>Status</th><th>Document</th></tr></thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= e($student['student_number']) ?></td>
                        <td><?= e($student['first_name'] . ' ' . $student['last_name']) ?></td>
                        <td><?= e($student['program_name'] ?: 'Not assigned') ?></td>
                        <td><span class="tag <?= $student['enrollment_status'] === 'active' ? 'green' : 'gold' ?>"><?= e(strtoupper($student['enrollment_status'])) ?></span></td>
                        <td><?= e($student['document_path'] ?: 'None') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$students): ?><div class="empty">No students registered yet.</div><?php endif; ?>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
