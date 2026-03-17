<?php
$path = basename($_SERVER['PHP_SELF'] ?? '');
?>
<aside class="sidebar">
    <div class="brand">
        <div class="brand-badge">KIU</div>
        <div>
            <h1>KIU</h1>
            <p>Student Management</p>
        </div>
    </div>

    <nav class="menu">
        <a class="<?= $path === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
        <a class="<?= $path === 'users.php' ? 'active' : '' ?>" href="users.php">User Accounts</a>
        <a class="<?= $path === 'students.php' ? 'active' : '' ?>" href="students.php">Students</a>
        <a class="<?= $path === 'lecturers.php' ? 'active' : '' ?>" href="lecturers.php">Lecturers</a>
        <a class="<?= $path === 'academic.php' ? 'active' : '' ?>" href="academic.php">Academic Setup</a>
        <a class="<?= $path === 'enrollments.php' ? 'active' : '' ?>" href="enrollments.php">Unit Enrollments</a>
        <a class="<?= $path === 'timetable.php' ? 'active' : '' ?>" href="timetable.php">Timetable</a>
        <a class="<?= $path === 'attendance.php' ? 'active' : '' ?>" href="attendance.php">Attendance</a>
        <a class="<?= $path === 'results.php' ? 'active' : '' ?>" href="results.php">Results & Grading</a>
        <a class="<?= $path === 'finance.php' ? 'active' : '' ?>" href="finance.php">Fees & Finance</a>
        <a class="<?= $path === 'communication.php' ? 'active' : '' ?>" href="communication.php">Communication</a>
        <a class="<?= $path === 'documents.php' ? 'active' : '' ?>" href="documents.php">Documents</a>
        <a class="<?= $path === 'exams.php' ? 'active' : '' ?>" href="exams.php">Examinations</a>
        <a class="<?= $path === 'library.php' ? 'active' : '' ?>" href="library.php">Library</a>
        <a class="<?= $path === 'hostel.php' ? 'active' : '' ?>" href="hostel.php">Hostel</a>
        <a class="<?= $path === 'reports.php' ? 'active' : '' ?>" href="reports.php">Reports</a>
        <a class="<?= $path === 'profile.php' ? 'active' : '' ?>" href="profile.php">Profile</a>
        <a class="<?= $path === 'settings.php' ? 'active' : '' ?>" href="settings.php">System Settings</a>
    </nav>
</aside>
