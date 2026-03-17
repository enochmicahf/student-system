<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$title = page_title('Dashboard');
$students = count_rows('students');
$lecturers = count_rows('lecturers');
$programs = count_rows('programs');
$units = count_rows('units');
$invoiceTotal = sum_safe('invoices', 'amount');
$paymentTotal = sum_safe('payments', 'amount');
$announcements = fetch_all_safe('SELECT title, target_role, created_at FROM announcements ORDER BY created_at DESC LIMIT 5');
$recentStudents = fetch_all_safe('SELECT student_number, first_name, last_name, enrollment_status FROM students ORDER BY id DESC LIMIT 5');
$recentLecturers = fetch_all_safe('SELECT staff_id, first_name, last_name, availability_status FROM lecturers ORDER BY id DESC LIMIT 5');
$role = current_user()['role'];
$lecturerProfile = null;
$studentProfile = null;

if ($role === 'lecturer') {
    $lecturerProfile = fetch_one_safe('SELECT * FROM lecturers WHERE user_id = ? LIMIT 1', [current_user()['id']]);
}

if ($role === 'student') {
    $studentProfile = fetch_one_safe('SELECT s.*, p.name AS program_name FROM students s LEFT JOIN programs p ON p.id = s.program_id WHERE s.user_id = ? LIMIT 1', [current_user()['id']]);
}

$studentInvoiceTotal = 0;
$studentPaymentTotal = 0;
if ($role === 'student' && $studentProfile) {
    $studentInvoiceTotal = (float) fetch_value_safe('SELECT COALESCE(SUM(amount), 0) FROM invoices WHERE student_id = ?', [$studentProfile['id']], 0);
    $studentPaymentTotal = (float) fetch_value_safe('
        SELECT COALESCE(SUM(p.amount), 0)
        FROM payments p
        INNER JOIN invoices i ON i.id = p.invoice_id
        WHERE i.student_id = ?
    ', [$studentProfile['id']], 0);
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Dashboard</h2>
            <p><?= e(role_label(current_user()['role'])) ?> workspace for student and lecturer management.</p>
        </div>
        <div class="user-box">
            <div>
                <strong><?= e(current_user()['full_name']) ?></strong><br>
                <span><?= e(current_user()['email']) ?></span>
            </div>
            <div class="avatar"><?= e(strtoupper(substr(current_user()['full_name'], 0, 1))) ?></div>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <?php if ($role === 'admin'): ?>
        <section class="grid cols-4">
            <div class="card stat"><div class="stat-value"><?= $students ?></div><div class="stat-label">Total Students</div></div>
            <div class="card stat"><div class="stat-value"><?= $lecturers ?></div><div class="stat-label">Total Lecturers</div></div>
            <div class="card stat"><div class="stat-value"><?= $programs ?></div><div class="stat-label">Programs</div></div>
            <div class="card stat"><div class="stat-value"><?= $units ?></div><div class="stat-label">Units / Subjects</div></div>
        </section>
    <?php elseif ($role === 'lecturer'): ?>
        <section class="grid cols-4">
            <div class="card stat"><div class="stat-value"><?= count(fetch_all_safe('SELECT id FROM units WHERE assigned_lecturer_id = ?', [$lecturerProfile['id'] ?? 0])) ?></div><div class="stat-label">Assigned Units</div></div>
            <div class="card stat"><div class="stat-value"><?= count(fetch_all_safe('SELECT id FROM timetable_entries WHERE lecturer_id = ?', [$lecturerProfile['id'] ?? 0])) ?></div><div class="stat-label">Timetable Entries</div></div>
            <div class="card stat"><div class="stat-value"><?= count(fetch_all_safe('SELECT id FROM attendance_sessions WHERE taken_by = ?', [current_user()['id']])) ?></div><div class="stat-label">Attendance Sessions</div></div>
            <div class="card stat"><div class="stat-value"><?= count(fetch_all_safe('SELECT id FROM assessments')) ?></div><div class="stat-label">Results in System</div></div>
        </section>
    <?php else: ?>
        <section class="grid cols-4">
            <div class="card stat"><div class="stat-value"><?= count(fetch_all_safe('SELECT id FROM student_unit_enrollments WHERE student_id = ?', [$studentProfile['id'] ?? 0])) ?></div><div class="stat-label">Registered Units</div></div>
            <div class="card stat"><div class="stat-value"><?= count(fetch_all_safe('SELECT id FROM assessments WHERE student_id = ?', [$studentProfile['id'] ?? 0])) ?></div><div class="stat-label">Published Results</div></div>
            <div class="card stat"><div class="stat-value"><?= number_format($studentInvoiceTotal - $studentPaymentTotal, 2) ?></div><div class="stat-label">Fee Balance</div></div>
            <div class="card stat"><div class="stat-value"><?= e($studentProfile['program_name'] ?? 'N/A') ?></div><div class="stat-label">Program</div></div>
        </section>
    <?php endif; ?>

    <section class="grid cols-2" style="margin-top:18px;">
        <div class="card">
            <div class="section-title">
                <div>
                    <h3>Finance Summary</h3>
                    <p>Quick overview of invoices and recorded payments.</p>
                </div>
            </div>
            <table>
                <tr><th>Total Invoiced</th><td>UGX <?= number_format($invoiceTotal, 2) ?></td></tr>
                <tr><th>Total Paid</th><td>UGX <?= number_format($paymentTotal, 2) ?></td></tr>
                <tr><th>Outstanding</th><td>UGX <?= number_format($invoiceTotal - $paymentTotal, 2) ?></td></tr>
            </table>
        </div>

        <div class="card">
            <div class="section-title">
                <div>
                    <h3>Announcements</h3>
                    <p>Latest communication to users.</p>
                </div>
                <a class="btn btn-secondary" href="communication.php">Manage</a>
            </div>
            <?php if (!$announcements): ?>
                <div class="empty">No announcements yet.</div>
            <?php else: ?>
                <table>
                    <thead><tr><th>Title</th><th>Audience</th><th>Date</th></tr></thead>
                    <tbody>
                    <?php foreach ($announcements as $item): ?>
                        <tr>
                            <td><?= e($item['title']) ?></td>
                            <td><span class="tag gold"><?= e(strtoupper($item['target_role'])) ?></span></td>
                            <td><?= e(date('d M Y', strtotime($item['created_at']))) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>

    <section class="grid cols-2" style="margin-top:18px;">
        <div class="card">
            <div class="section-title">
                <div>
                    <h3>Recently Added Students</h3>
                    <p>Admission records and registration progress.</p>
                </div>
                <a class="btn btn-light" href="students.php">Open</a>
            </div>
            <table>
                <thead><tr><th>Student No.</th><th>Name</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($recentStudents as $student): ?>
                    <tr>
                        <td><?= e($student['student_number']) ?></td>
                        <td><?= e($student['first_name'] . ' ' . $student['last_name']) ?></td>
                        <td><span class="tag green"><?= e(strtoupper($student['enrollment_status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$recentStudents): ?><div class="empty">Students added later will appear here.</div><?php endif; ?>
        </div>

        <div class="card">
            <div class="section-title">
                <div>
                    <h3>Lecturer Availability</h3>
                    <p>Latest staff records and workload visibility.</p>
                </div>
                <a class="btn btn-light" href="lecturers.php">Open</a>
            </div>
            <table>
                <thead><tr><th>Staff ID</th><th>Name</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($recentLecturers as $lecturer): ?>
                    <tr>
                        <td><?= e($lecturer['staff_id']) ?></td>
                        <td><?= e($lecturer['first_name'] . ' ' . $lecturer['last_name']) ?></td>
                        <td><span class="tag <?= $lecturer['availability_status'] === 'available' ? 'green' : 'gold' ?>"><?= e(strtoupper($lecturer['availability_status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$recentLecturers): ?><div class="empty">Lecturers added later will appear here.</div><?php endif; ?>
        </div>
    </section>

    <?php if ($role === 'student'): ?>
        <section class="card" style="margin-top:18px;">
            <h3>Student Dashboard View</h3>
            <table>
                <tr><th>Student Number</th><td><?= e($studentProfile['student_number'] ?? 'Not linked yet') ?></td></tr>
                <tr><th>Program</th><td><?= e($studentProfile['program_name'] ?? 'Not linked yet') ?></td></tr>
                <tr><th>Semester</th><td><?= e((string) ($studentProfile['semester'] ?? 'N/A')) ?></td></tr>
                <tr><th>Attendance</th><td>Use the attendance and results pages for detailed records.</td></tr>
            </table>
        </section>
    <?php endif; ?>

    <?php if ($role === 'lecturer'): ?>
        <section class="card" style="margin-top:18px;">
            <h3>Lecturer Dashboard View</h3>
            <table>
                <tr><th>Staff ID</th><td><?= e($lecturerProfile['staff_id'] ?? 'Not linked yet') ?></td></tr>
                <tr><th>Qualification</th><td><?= e($lecturerProfile['qualification'] ?? 'Not set') ?></td></tr>
                <tr><th>Availability</th><td><?= e($lecturerProfile['availability_status'] ?? 'Not set') ?></td></tr>
                <tr><th>Marks Entry</th><td>Use results and attendance pages to manage class records.</td></tr>
            </table>
        </section>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
