<?php
// Load database connection, authentication helper, and CSRF protection
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/csrf.php';

// Protect this page: redirect to login.php if not logged in
require_login();

$error_msg = '';

// Handle POST request when the admin clicks Active or Inactive
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token before updating the database
    $token = '';
    if (isset($_POST['csrf_token'])) {
        $token = $_POST['csrf_token'];
    }

    if (!verify_csrf_token($token)) {
        $error_msg = 'Invalid request. Please refresh and try again.';
    } else {
        $emp_id = filter_input(INPUT_POST, 'emp_id', FILTER_VALIDATE_INT);
        $new_status = trim($_POST['new_status'] ?? '');

        // Only allow 'Active' or 'Inactive'
        if ($emp_id && $emp_id > 0 && ($new_status === 'Active' || $new_status === 'Inactive')) {
            // Get the employee's name so we can log a clear message
            $name_stmt = $pdo->prepare('SELECT name FROM Employee WHERE emp_id = :emp_id');
            $name_stmt->execute([':emp_id' => $emp_id]);
            $emp_row = $name_stmt->fetch();

            if ($emp_row) {
                // Update employee status in the database
                $update_stmt = $pdo->prepare('UPDATE Employee SET status = :status WHERE emp_id = :emp_id');
                $update_stmt->execute([
                    ':status' => $new_status,
                    ':emp_id' => $emp_id,
                ]);

                // Record the change in activity_logs for the Dashboard Live Activity Feed
                $log_stmt = $pdo->prepare('INSERT INTO activity_logs (message) VALUES (?)');
                $log_stmt->execute(['Changed status of ' . $emp_row['name'] . ' to ' . $new_status]);
            }

            // Redirect back to status.php so refreshing does not resubmit the form
            header('Location: status.php');
            exit;
        }
    }
}

// Fetch all employees ordered by name
$employees = $pdo->query("SELECT emp_id, name, status FROM Employee ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Active / Inactive Status - Employee Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="app-shell">
        <?php require 'sidebar.php'; ?>

        <div class="main-area">
            <header class="dir-header">
                <div>
                    <h2>Active / Inactive Status</h2>
                    <p>Update employee status (updates Dashboard live)</p>
                </div>
            </header>

            <?php if ($error_msg !== ''): ?>
                <div class="error-box">
                    <?php echo htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <section class="content-card">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($employees)): ?>
                                <tr>
                                    <td colspan="3">No employees found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($employees as $emp): ?>
                                    <?php
                                    // Pick status badge class using simple if/else
                                    $badge_class = 'badge-active';
                                    if ($emp['status'] === 'Inactive') {
                                        $badge_class = 'badge-inactive';
                                    } elseif ($emp['status'] === 'On Leave') {
                                        $badge_class = 'badge-on-leave';
                                    }

                                    // Highlight the button matching the employee's current status
                                    $active_btn_class = 'status-btn';
                                    if ($emp['status'] === 'Active') {
                                        $active_btn_class = 'status-btn status-btn-active';
                                    }

                                    $inactive_btn_class = 'status-btn';
                                    if ($emp['status'] === 'Inactive') {
                                        $inactive_btn_class = 'status-btn status-btn-inactive';
                                    }
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($emp['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php echo htmlspecialchars($emp['status'], ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" action="status.php" class="status-btn-group">
                                                <?php csrf_field(); ?>
                                                <input type="hidden" name="emp_id" value="<?php echo (int)$emp['emp_id']; ?>">
                                                <button type="submit" name="new_status" value="Active" class="<?php echo $active_btn_class; ?>">Active</button>
                                                <button type="submit" name="new_status" value="Inactive" class="<?php echo $inactive_btn_class; ?>">Inactive</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

</body>
</html>
