<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

$title = page_title('Reports');
$studentCount = count_rows('students');
$lecturerCount = count_rows('lecturers');
$attendanceCount = count_rows('attendance_sessions');
$paymentsCount = count_rows('payments');
$resultsCount = count_rows('assessments');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Reports & Analytics</h2>
            <p>Quick operational reports across students, lecturers, finance, attendance, and performance.</p>
        </div>
    </section>

    <section class="grid cols-3">
        <div class="card stat"><div class="stat-value"><?= $studentCount ?></div><div class="stat-label">Student List Report</div></div>
        <div class="card stat"><div class="stat-value"><?= $lecturerCount ?></div><div class="stat-label">Lecturer List Report</div></div>
        <div class="card stat"><div class="stat-value"><?= $attendanceCount ?></div><div class="stat-label">Attendance Sessions</div></div>
        <div class="card stat"><div class="stat-value"><?= $paymentsCount ?></div><div class="stat-label">Payments Report</div></div>
        <div class="card stat"><div class="stat-value"><?= $resultsCount ?></div><div class="stat-label">Performance Report</div></div>
        <div class="card stat"><div class="stat-value"><?= count_rows('student_unit_enrollments') ?></div><div class="stat-label">Course Registrations</div></div>
    </section>

    <section class="card" style="margin-top:18px;">
        <h3>Suggested next report upgrades</h3>
        <table>
            <thead><tr><th>Report</th><th>Status</th><th>Next improvement</th></tr></thead>
            <tbody>
                <tr><td>Graduation eligibility</td><td><span class="tag gold">Starter</span></td><td>Add pass-mark and credit completion rules.</td></tr>
                <tr><td>Result slips / transcripts</td><td><span class="tag gold">Starter</span></td><td>Connect to PDF generation.</td></tr>
                <tr><td>Fee balances</td><td><span class="tag green">Ready</span></td><td>Add export to CSV/PDF.</td></tr>
                <tr><td>Attendance analytics</td><td><span class="tag green">Ready</span></td><td>Add absentee thresholds and charts.</td></tr>
            </tbody>
        </table>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>

