<?php
require_once __DIR__ . '/includes/auth.php';
require_roles(['admin']);

if (is_post()) {
    try {
        switch ($_POST['entity'] ?? '') {
            case 'faculty':
                db()->prepare('INSERT INTO faculties (name, code) VALUES (?, ?)')->execute([
                    trim($_POST['name']),
                    trim($_POST['code']),
                ]);
                flash('success', 'Faculty added.');
                break;
            case 'department':
                db()->prepare('INSERT INTO departments (faculty_id, name, code) VALUES (?, ?, ?)')->execute([
                    (int) $_POST['faculty_id'],
                    trim($_POST['name']),
                    trim($_POST['code']),
                ]);
                flash('success', 'Department added.');
                break;
            case 'program':
                db()->prepare('INSERT INTO programs (department_id, name, code, duration_years) VALUES (?, ?, ?, ?)')->execute([
                    (int) $_POST['department_id'],
                    trim($_POST['name']),
                    trim($_POST['code']),
                    (int) $_POST['duration_years'],
                ]);
                flash('success', 'Program added.');
                break;
            case 'unit':
                db()->prepare('INSERT INTO units (program_id, code, title, credit_hours, semester, assigned_lecturer_id) VALUES (?, ?, ?, ?, ?, ?)')->execute([
                    (int) $_POST['program_id'],
                    trim($_POST['code']),
                    trim($_POST['title']),
                    (int) $_POST['credit_hours'],
                    (int) $_POST['semester'],
                    $_POST['assigned_lecturer_id'] !== '' ? (int) $_POST['assigned_lecturer_id'] : null,
                ]);
                flash('success', 'Unit added.');
                break;
        }
    } catch (Throwable $e) {
        flash('error', 'Academic setup save failed. ' . $e->getMessage());
    }

    redirect_to('academic.php');
}

$title = page_title('Academic Setup');
$faculties = fetch_all_safe('SELECT * FROM faculties ORDER BY name');
$departments = fetch_all_safe('SELECT d.*, f.name AS faculty_name FROM departments d LEFT JOIN faculties f ON f.id = d.faculty_id ORDER BY d.id DESC');
$programs = fetch_all_safe('SELECT p.*, d.name AS department_name FROM programs p LEFT JOIN departments d ON d.id = p.department_id ORDER BY p.id DESC');
$lecturers = fetch_all_safe('SELECT id, first_name, last_name, staff_id FROM lecturers ORDER BY first_name');
$units = fetch_all_safe('
    SELECT u.*, p.name AS program_name, CONCAT(l.first_name, " ", l.last_name) AS lecturer_name
    FROM units u
    LEFT JOIN programs p ON p.id = u.program_id
    LEFT JOIN lecturers l ON l.id = u.assigned_lecturer_id
    ORDER BY u.id DESC
');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Course & Subject Management</h2>
            <p>Create faculties, departments, programs, and units with semester allocation.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Add faculty</h3>
            <form method="post">
                <input type="hidden" name="entity" value="faculty">
                <div class="form-grid">
                    <label>Faculty name<input name="name" required></label>
                    <label>Code<input name="code" required></label>
                </div>
                <button class="btn-primary" type="submit">Save faculty</button>
            </form>
        </div>

        <div class="card">
            <h3>Add department</h3>
            <form method="post">
                <input type="hidden" name="entity" value="department">
                <div class="form-grid">
                    <label>Faculty
                        <select name="faculty_id" required>
                            <option value="">Select faculty</option>
                            <?php foreach ($faculties as $faculty): ?>
                                <option value="<?= (int) $faculty['id'] ?>"><?= e($faculty['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Code<input name="code" required></label>
                    <label style="grid-column:1 / -1;">Department name<input name="name" required></label>
                </div>
                <button class="btn-primary" type="submit">Save department</button>
            </form>
        </div>
    </section>

    <section class="grid cols-2" style="margin-top:18px;">
        <div class="card">
            <h3>Add program</h3>
            <form method="post">
                <input type="hidden" name="entity" value="program">
                <div class="form-grid">
                    <label>Department
                        <select name="department_id" required>
                            <option value="">Select department</option>
                            <?php foreach ($departments as $department): ?>
                                <option value="<?= (int) $department['id'] ?>"><?= e($department['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Program code<input name="code" required></label>
                    <label>Program name<input name="name" required></label>
                    <label>Duration (years)<input type="number" name="duration_years" value="3" required></label>
                </div>
                <button class="btn-primary" type="submit">Save program</button>
            </form>
        </div>

        <div class="card">
            <h3>Add unit / subject</h3>
            <form method="post">
                <input type="hidden" name="entity" value="unit">
                <div class="form-grid">
                    <label>Program
                        <select name="program_id" required>
                            <option value="">Select program</option>
                            <?php foreach ($programs as $program): ?>
                                <option value="<?= (int) $program['id'] ?>"><?= e($program['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Unit code<input name="code" required></label>
                    <label>Title<input name="title" required></label>
                    <label>Credit hours<input type="number" name="credit_hours" value="3" required></label>
                    <label>Semester<input type="number" name="semester" value="1" required></label>
                    <label>Assign lecturer
                        <select name="assigned_lecturer_id">
                            <option value="">Select lecturer</option>
                            <?php foreach ($lecturers as $lecturer): ?>
                                <option value="<?= (int) $lecturer['id'] ?>"><?= e($lecturer['first_name'] . ' ' . $lecturer['last_name'] . ' - ' . $lecturer['staff_id']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>
                <button class="btn-primary" type="submit">Save unit</button>
            </form>
        </div>
    </section>

    <section class="grid cols-2" style="margin-top:18px;">
        <div class="card">
            <h3>Programs</h3>
            <table>
                <thead><tr><th>Code</th><th>Name</th><th>Department</th></tr></thead>
                <tbody>
                <?php foreach ($programs as $program): ?>
                    <tr>
                        <td><?= e($program['code']) ?></td>
                        <td><?= e($program['name']) ?></td>
                        <td><?= e($program['department_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$programs): ?><div class="empty">No programs created yet.</div><?php endif; ?>
        </div>

        <div class="card">
            <h3>Units</h3>
            <table>
                <thead><tr><th>Code</th><th>Title</th><th>Program</th><th>Lecturer</th></tr></thead>
                <tbody>
                <?php foreach ($units as $unit): ?>
                    <tr>
                        <td><?= e($unit['code']) ?></td>
                        <td><?= e($unit['title']) ?></td>
                        <td><?= e($unit['program_name']) ?></td>
                        <td><?= e($unit['lecturer_name'] ?: 'Not assigned') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$units): ?><div class="empty">No units created yet.</div><?php endif; ?>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>

