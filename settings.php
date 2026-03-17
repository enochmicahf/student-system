<?php
require_once __DIR__ . '/includes/auth.php';
require_roles(['admin']);

$title = page_title('System Settings');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>
<main class="content">
    <section class="toolbar">
        <div>
            <h2>Security & Settings</h2>
            <p>Base checklist for backups, secure passwords, logs, and role permissions.</p>
        </div>
    </section>

    <section class="grid cols-2">
        <div class="card">
            <h3>Included foundations</h3>
            <table>
                <tbody>
                    <tr><th>Role-based access</th><td>Admin, lecturer, student roles</td></tr>
                    <tr><th>Password storage</th><td>PHP password hashing</td></tr>
                    <tr><th>Audit trail table</th><td>Created in schema</td></tr>
                    <tr><th>Backup strategy</th><td>Use scheduled MySQL dumps in Laragon</td></tr>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3>Next production upgrades</h3>
            <table>
                <tbody>
                    <tr><th>Recommended</th><td>Add CSRF protection for all forms</td></tr>
                    <tr><th>Recommended</th><td>Add file upload validation and secure storage</td></tr>
                    <tr><th>Recommended</th><td>Add activity logging on all CRUD actions</td></tr>
                    <tr><th>Recommended</th><td>Add email/SMS providers for reset and alerts</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>

