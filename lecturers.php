<?php
require_once __DIR__ . '/includes/auth.php';
require_roles(['admin']);

if (is_post()) {
    try {
        $stmt = db()->prepare('
            INSERT INTO lecturers
            (user_id, staff_id, first_name, last_name, department_id, qualification, email, phone, workload_hours, availability_status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            $_POST['user_id'] !== '' ? (int) $_POST['user_id'] : null,
            trim($_POST['staff_id']),
            trim($_POST['first_name']),
            trim($_POST['last_name']),
            $_POST['department_id'] !== '' ? (int) $_POST['department_id'] : null,
            trim($_POST['qualification']),
            trim($_POST['email']),
            trim($_POST['phone']),
            (int) $_POST['workload_hours'],
            trim($_POST['availability_status']),
        ]);

        log_action(current_user()['id'], 'lecturer_created', 'Registered lecturer ' . trim($_POST['staff_id']));
        flash('success', 'Lecturer registered successfully.');
        redirect_to('lecturers.php');
    } catch (Throwable $e) {
        flash('error', 'Could not save lecturer. ' . $e->getMessage());
        redirect_to('lecturers.php');
    }
}

$title = page_title('Lecturers');
$search = trim($_GET['q'] ?? '');
$lecturersSql = '
    SELECT l.*, d.name AS department_name
    FROM lecturers l
    LEFT JOIN departments d ON d.id = l.department_id
';
$lecturersParams = [];

if ($search !== '') {
    $lecturersSql .= ' WHERE l.staff_id LIKE ? OR l.first_name LIKE ? OR l.last_name LIKE ? OR d.name LIKE ? ';
    $lecturersParams = ["%{$search}%", "%{$search}%", "%{$search}%", "%{$search}%"];
}

$lecturersSql .= ' ORDER BY l.id DESC';
$lecturers = fetch_all_safe($lecturersSql, $lecturersParams);
$departments = fetch_all_safe('SELECT id, name, code FROM departments ORDER BY name');
$lecturerUsers = fetch_all_safe("SELECT id, full_name, email FROM users WHERE role = 'lecturer' ORDER BY full_name");

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Lecturer Management</h2>
            <p>Staff registration, departments, qualifications, workloads, and availability.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Register lecturer</h3>
            <form method="post">
                <div class="form-grid">
                    <label>Linked user account
                        <select name="user_id">
                            <option value="">None</option>
                            <?php foreach ($lecturerUsers as $lecturerUser): ?>
                                <option value="<?= (int) $lecturerUser['id'] ?>"><?= e($lecturerUser['full_name'] . ' - ' . $lecturerUser['email']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Staff ID<input name="staff_id" required></label>
                    <label>Department
                        <select name="department_id">
                            <option value="">Select department</option>
                            <?php foreach ($departments as $department): ?>
                                <option value="<?= (int) $department['id'] ?>"><?= e($department['name'] . ' (' . $department['code'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>First name<input name="first_name" required></label>
                    <label>Last name<input name="last_name" required></label>
                    <label>Qualification<input name="qualification" placeholder="Masters in Education"></label>
                    <label>Workload hours<input type="number" name="workload_hours" value="12"></label>
                    <label>Email<input type="email" name="email"></label>
                    <label>Phone<input name="phone"></label>
                    <label>Availability
                        <select name="availability_status">
                            <option value="available">Available</option>
                            <option value="busy">Busy</option>
                            <option value="leave">On Leave</option>
                        </select>
                    </label>
                </div>
                <button class="btn-primary" type="submit">Save lecturer</button>
            </form>
        </div>

        <div class="card">
            <div class="section-title">
                <div>
                    <h3>Lecturer list</h3>
                    <p>Department-linked staff register.</p>
                </div>
            </div>
            <form method="get">
                <label>Search lecturer by name, staff ID, or department<input name="q" value="<?= e($search) ?>" placeholder="Search lecturer"></label>
                <button class="btn-light" type="submit">Search</button>
            </form>
            <table>
                <thead><tr><th>Staff ID</th><th>Name</th><th>Department</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($lecturers as $lecturer): ?>
                    <tr>
                        <td><?= e($lecturer['staff_id']) ?></td>
                        <td><?= e($lecturer['first_name'] . ' ' . $lecturer['last_name']) ?></td>
                        <td><?= e($lecturer['department_name'] ?: 'Not assigned') ?></td>
                        <td><span class="tag <?= $lecturer['availability_status'] === 'available' ? 'green' : 'gold' ?>"><?= e(strtoupper($lecturer['availability_status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$lecturers): ?><div class="empty">No lecturers registered yet.</div><?php endif; ?>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
