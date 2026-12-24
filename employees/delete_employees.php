<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/csrf.php';

require_login();
$error_msg = '';

// Handle Undo Delete or Delete Employee
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error_msg = 'Invalid request. Please refresh and try again.';
    } else {
        // 1. Undo last delete
        if (isset($_POST['undo_delete']) && isset($_SESSION['last_deleted_emp'])) {
            $old = $_SESSION['last_deleted_emp'];
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO Employee (emp_id, name, email, mobile_no, dept_id, designation, salary, joining_date, status)
                     VALUES (:emp_id, :name, :email, :mobile_no, :dept_id, :designation, :salary, :joining_date, :status)"
                );
                $stmt->execute([
                    ':emp_id'       => (int)$old['emp_id'],
                    ':name'         => $old['name'],
                    ':email'        => $old['email'],
                    ':mobile_no'    => $old['mobile_no'],
                    ':dept_id'      => $old['dept_id'],
                    ':designation'  => $old['designation'],
                    ':salary'       => (float)$old['salary'],
                    ':joining_date' => $old['joining_date'],
                    ':status'       => $old['status'],
                ]);

                $pdo->prepare('INSERT INTO activity_logs (message) VALUES (?)')
                    ->execute(['Restored deleted employee: ' . $old['name']]);

                unset($_SESSION['last_deleted_emp']);
                header('Location: delete_employees.php');
                exit;
            } catch (PDOException $e) {
                $error_msg = 'Could not restore employee. Email or ID may already exist.';
            }
        }

        // 2. Delete employee
        $emp_id = filter_input(INPUT_POST, 'emp_id', FILTER_VALIDATE_INT);
        if ($emp_id && $emp_id > 0) {
            $fetch = $pdo->prepare('SELECT * FROM Employee WHERE emp_id = ?');
            $fetch->execute([$emp_id]);
            $emp_row = $fetch->fetch();

            if ($emp_row) {
                $_SESSION['last_deleted_emp'] = $emp_row;

                $pdo->prepare('DELETE FROM Employee WHERE emp_id = ?')->execute([$emp_id]);
                $pdo->prepare('INSERT INTO activity_logs (message) VALUES (?)')
                    ->execute(['Deleted employee ID: ' . $emp_id]);
            }

            header('Location: delete_employees.php');
            exit;
        }
    }
}

// Fetch all employees for display
$employees = $pdo->query(
    "SELECT e.*, d.dept_name
     FROM Employee e
     LEFT JOIN Department d ON e.dept_id = d.dept_id
     ORDER BY e.emp_id ASC"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Employee - Employee Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="app-shell">
        <?php require 'sidebar.php'; ?>

        <div class="main-area">
            <header class="dir-header">
                <div>
                    <h2>Delete Employee</h2>
                    <p>Delete an employee or undo your last delete</p>
                </div>
            </header>

            <?php if ($error_msg !== ''): ?>
                <div class="error-box"><?= htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['last_deleted_emp'])): ?>
                <div class="undo-banner">
                    <span>Last deleted: <strong><?= htmlspecialchars($_SESSION['last_deleted_emp']['name'], ENT_QUOTES, 'UTF-8') ?></strong></span>
                    <form method="POST" action="delete_employees.php">
                        <?php csrf_field(); ?>
                        <input type="hidden" name="undo_delete" value="1">
                        <button type="submit" class="btn-undo">Undo Delete</button>
                    </form>
                </div>
            <?php endif; ?>

            <?php if (empty($employees)): ?>
                <div class="content-card"><p>No employees found.</p></div>
            <?php else: ?>
                <section class="emp-grid">
                    <?php foreach ($employees as $emp): ?>
                        <?php
                        $initial   = strtoupper(substr($emp['name'], 0, 1));
                        $emp_code  = 'EMP' . str_pad((string)$emp['emp_id'], 3, '0', STR_PAD_LEFT);
                        $dept_name = $emp['dept_name'] ?? 'N/A';
                        ?>
                        <article class="emp-card">
                            <div class="emp-card-top">
                                <div class="emp-avatar"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></div>
                                <div class="emp-title-wrap">
                                    <h3><?= htmlspecialchars($emp['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p><?= htmlspecialchars($emp['email'], ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                            </div>

                            <div class="emp-meta">
                                <div><strong>ID:</strong> <?= htmlspecialchars($emp_code, ENT_QUOTES, 'UTF-8') ?></div>
                                <div><strong>Department:</strong> <?= htmlspecialchars($dept_name, ENT_QUOTES, 'UTF-8') ?></div>
                                <div><strong>Designation:</strong> <?= htmlspecialchars($emp['designation'], ENT_QUOTES, 'UTF-8') ?></div>
                            </div>

                            <div class="emp-actions">
                                <form method="POST" action="delete_employees.php" style="width: 100%;" onsubmit="return confirm('Delete this employee?');">
                                    <?php csrf_field(); ?>
                                    <input type="hidden" name="emp_id" value="<?= (int)$emp['emp_id'] ?>">
                                    <button type="submit" class="emp-action-btn btn-delete-card" style="width: 100%;">Delete</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>