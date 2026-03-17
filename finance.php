<?php
require_once __DIR__ . '/includes/auth.php';
require_login();

if (is_post() && has_role(['admin'])) {
    try {
        if (($_POST['entity'] ?? '') === 'structure') {
            db()->prepare('INSERT INTO fee_structures (program_id, academic_year, semester, amount, description) VALUES (?, ?, ?, ?, ?)')
                ->execute([
                    $_POST['program_id'] !== '' ? (int) $_POST['program_id'] : null,
                    trim($_POST['academic_year']),
                    (int) $_POST['semester'],
                    (float) $_POST['amount'],
                    trim($_POST['description']),
                ]);
            flash('success', 'Fee structure created.');
        } elseif (($_POST['entity'] ?? '') === 'invoice') {
            db()->prepare('INSERT INTO invoices (student_id, invoice_number, amount, status) VALUES (?, ?, ?, ?)')
                ->execute([
                    (int) $_POST['student_id'],
                    trim($_POST['invoice_number']),
                    (float) $_POST['amount'],
                    trim($_POST['status']),
                ]);
            flash('success', 'Invoice created.');
        } elseif (($_POST['entity'] ?? '') === 'payment') {
            db()->prepare('INSERT INTO payments (invoice_id, amount, payment_method, reference_number) VALUES (?, ?, ?, ?)')
                ->execute([
                    (int) $_POST['invoice_id'],
                    (float) $_POST['amount'],
                    trim($_POST['payment_method']),
                    trim($_POST['reference_number']),
                ]);
            flash('success', 'Payment recorded.');
        }
    } catch (Throwable $e) {
        flash('error', 'Finance action failed. ' . $e->getMessage());
    }
    redirect_to('finance.php');
}

$title = page_title('Fees & Finance');
$students = fetch_all_safe('SELECT id, student_number, first_name, last_name FROM students ORDER BY first_name');
$programs = fetch_all_safe('SELECT id, name, code FROM programs ORDER BY name');
$structures = fetch_all_safe('SELECT fs.*, p.name AS program_name FROM fee_structures fs LEFT JOIN programs p ON p.id = fs.program_id ORDER BY fs.id DESC');
$invoices = fetch_all_safe('
    SELECT i.*, CONCAT(s.first_name, " ", s.last_name) AS student_name, s.student_number
    FROM invoices i
    LEFT JOIN students s ON s.id = i.student_id
    ORDER BY i.id DESC
');
$payments = fetch_all_safe('SELECT * FROM payments ORDER BY id DESC LIMIT 10');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Fees & Finance Management</h2>
            <p>Invoices, payments, balances, and receipt-ready data.</p>
        </div>
    </section>

    <?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="grid cols-2">
        <div class="card">
            <h3>Create fee structure</h3>
            <form method="post">
                <input type="hidden" name="entity" value="structure">
                <div class="form-grid">
                    <label>Program
                        <select name="program_id">
                            <option value="">General</option>
                            <?php foreach ($programs as $program): ?>
                                <option value="<?= (int) $program['id'] ?>"><?= e($program['name'] . ' (' . $program['code'] . ')') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Academic year<input name="academic_year" value="2026/2027" required></label>
                    <label>Semester<input type="number" name="semester" value="1" required></label>
                    <label>Amount<input type="number" step="0.01" name="amount" required></label>
                    <label style="grid-column:1 / -1;">Description<input name="description" placeholder="Tuition and functional fees" required></label>
                </div>
                <button class="btn-primary" type="submit">Save structure</button>
            </form>
        </div>

        <div class="card">
            <h3>Create invoice</h3>
            <form method="post">
                <input type="hidden" name="entity" value="invoice">
                <div class="form-grid">
                    <label>Student
                        <select name="student_id" required>
                            <option value="">Select student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= (int) $student['id'] ?>"><?= e($student['student_number'] . ' - ' . $student['first_name'] . ' ' . $student['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Invoice number<input name="invoice_number" required></label>
                    <label>Amount<input type="number" step="0.01" name="amount" required></label>
                    <label>Status
                        <select name="status">
                            <option value="pending">Pending</option>
                            <option value="partially_paid">Partially Paid</option>
                            <option value="paid">Paid</option>
                        </select>
                    </label>
                </div>
                <button class="btn-primary" type="submit">Save invoice</button>
            </form>
        </div>

    </section>

    <section class="grid cols-2" style="margin-top:18px;">
        <div class="card">
            <h3>Record payment</h3>
            <form method="post">
                <input type="hidden" name="entity" value="payment">
                <div class="form-grid">
                    <label>Invoice
                        <select name="invoice_id" required>
                            <option value="">Select invoice</option>
                            <?php foreach ($invoices as $invoice): ?>
                                <option value="<?= (int) $invoice['id'] ?>"><?= e($invoice['invoice_number'] . ' - ' . $invoice['student_number']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Amount<input type="number" step="0.01" name="amount" required></label>
                    <label>Method
                        <select name="payment_method">
                            <option>Cash</option>
                            <option>Bank</option>
                            <option>Mobile Money</option>
                        </select>
                    </label>
                    <label>Reference<input name="reference_number"></label>
                </div>
                <button class="btn-primary" type="submit">Save payment</button>
            </form>
        </div>

        <div class="card">
            <h3>Fee structures</h3>
            <table>
                <thead><tr><th>Program</th><th>Year</th><th>Semester</th><th>Amount</th></tr></thead>
                <tbody>
                <?php foreach ($structures as $structure): ?>
                    <tr>
                        <td><?= e($structure['program_name'] ?: 'General') ?></td>
                        <td><?= e($structure['academic_year']) ?></td>
                        <td><?= e((string) $structure['semester']) ?></td>
                        <td>UGX <?= number_format($structure['amount'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="grid cols-2" style="margin-top:18px;">
        <div class="card">
            <h3>Invoices</h3>
            <table>
                <thead><tr><th>Invoice</th><th>Student</th><th>Amount</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($invoices as $invoice): ?>
                    <tr>
                        <td><?= e($invoice['invoice_number']) ?></td>
                        <td><?= e($invoice['student_name']) ?></td>
                        <td>UGX <?= number_format($invoice['amount'], 2) ?></td>
                        <td><span class="tag <?= $invoice['status'] === 'paid' ? 'green' : 'gold' ?>"><?= e(strtoupper($invoice['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3>Recent payments</h3>
            <table>
                <thead><tr><th>Amount</th><th>Method</th><th>Reference</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td>UGX <?= number_format($payment['amount'], 2) ?></td>
                        <td><?= e($payment['payment_method']) ?></td>
                        <td><?= e($payment['reference_number']) ?></td>
                        <td><?= e(date('d M Y', strtotime($payment['paid_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (!$payments): ?><div class="empty">No payments recorded yet.</div><?php endif; ?>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
