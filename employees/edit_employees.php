<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/csrf.php';

require_login();

$error_msg        = '';
$errors           = [];
$allowed_statuses = ['Active', 'Inactive', 'On Leave'];

// Check if editing one employee (?id=...)
$emp_id    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$edit_mode = false;
$employee  = null;

// Empty form values by default
$name = $email = $mobile_no = $dept_id = $designation = $salary = $joining_date = $status = '';

// 1. Handle UNDO EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['undo_edit'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error_msg = 'Invalid request. Please refresh and try again.';
    } elseif (isset($_SESSION['last_edited_emp'])) {
        $old = $_SESSION['last_edited_emp'];

        try {
            $stmt = $pdo->prepare(
                "UPDATE Employee
                 SET name = ?, email = ?, mobile_no = ?, dept_id = ?,
                     designation = ?, salary = ?, joining_date = ?, status = ?
                 WHERE emp_id = ?"
            );
            $stmt->execute([
                $old['name'],
                $old['email'],
                $old['mobile_no'],
                $old['dept_id'],
                $old['designation'],
                (float)$old['salary'],
                $old['joining_date'],
                $old['status'],
                (int)$old['emp_id'],
            ]);

            $pdo->prepare('INSERT INTO activity_logs (message) VALUES (?)')
                ->execute(['Undid edit for employee: ' . $old['name']]);

            unset($_SESSION['last_edited_emp']);
            header('Location: edit_employees.php');
            exit;
        } catch (PDOException $e) {
            $error_msg = 'Could not undo the last edit. Please try again.';
        }
    }
}

// 2. EDIT FORM MODE (?id=... in URL)
if ($emp_id && $emp_id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM Employee WHERE emp_id = ?');
    $stmt->execute([$emp_id]);
    $employee = $stmt->fetch();

    if (!$employee) {
        header('Location: edit_employees.php');
        exit;
    }

    $edit_mode    = true;
    $name         = $employee['name'];
    $email        = $employee['email'];
    $mobile_no    = $employee['mobile_no'];
    $dept_id      = $employee['dept_id'] ?? '';
    $designation  = $employee['designation'];
    $salary       = $employee['salary'];
    $joining_date = $employee['joining_date'];
    $status       = $employee['status'];

    // Handle Save button submit
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_employee'])) {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            $errors[] = 'Invalid request. Please refresh and try again.';
        } else {
            $name         = trim($_POST['name'] ?? '');
            $email        = trim($_POST['email'] ?? '');
            $mobile_no    = trim($_POST['mobile_no'] ?? '');
            $dept_id      = trim($_POST['dept_id'] ?? '');
            $designation  = trim($_POST['designation'] ?? '');
            $salary       = trim($_POST['salary'] ?? '');
            $joining_date = trim($_POST['joining_date'] ?? '');
            $status       = trim($_POST['status'] ?? '');

            if ($name === '')                                                                 $errors[] = 'Name is required.';
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))                  $errors[] = 'Valid email is required.';
            if ($mobile_no === '')                                                            $errors[] = 'Mobile number is required.';
            if ($dept_id === '' || !filter_var($dept_id, FILTER_VALIDATE_INT) || (int)$dept_id <= 0) $errors[] = 'Please select a department.';
            if ($designation === '')                                                          $errors[] = 'Designation is required.';
            if ($salary === '' || !is_numeric($salary) || (float)$salary <= 0)                $errors[] = 'Salary must be a positive number.';
            if ($joining_date === '')                                                         $errors[] = 'Joining date is required.';
            if (!in_array($status, $allowed_statuses, true))                                  $errors[] = 'Please select a valid status.';

            if (empty($errors)) {
                try {
                    // Save old row so Undo Edit can restore it
                    $_SESSION['last_edited_emp'] = $employee;

                    $stmt = $pdo->prepare(
                        "UPDATE Employee
                         SET name = ?, email = ?, mobile_no = ?, dept_id = ?,
                             designation = ?, salary = ?, joining_date = ?, status = ?
                         WHERE emp_id = ?"
                    );
                    $stmt->execute([
                        $name,
                        $email,
                        $mobile_no,
                        (int)$dept_id,
                        $designation,
                        (float)$salary,
                        $joining_date,
                        $status,
                        $emp_id,
                    ]);

                    $pdo->prepare('INSERT INTO activity_logs (message) VALUES (?)')
                        ->execute(['Updated employee: ' . $name]);

                    header('Location: edit_employees.php');
                    exit;
                } catch (PDOException $e) {
                    $errors[] = ($e->getCode() === '23000')
                        ? 'An employee with this email already exists.'
                        : 'Could not update employee. Please try again.';
                }
            }
        }
    }

    $departments = $pdo->query('SELECT dept_id, dept_name FROM Department ORDER BY dept_name ASC')->fetchAll();
} else {
    // 3. CARD GRID MODE (no ?id= in URL)
    $employees = $pdo->query(
        "SELECT e.*, d.dept_name
         FROM Employee e
         LEFT JOIN Department d ON e.dept_id = d.dept_id
         ORDER BY e.emp_id ASC"
    )->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee - Employee Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="app-shell">
        <?php require 'sidebar.php'; ?>

        <div class="main-area">
            <?php if ($edit_mode): ?>
                <!-- EDIT FORM -->
                <header class="dir-header">
                    <div>
                        <h2>Edit Employee #<?= (int)$emp_id ?></h2>
                        <p>Update employee details and click save</p>
                    </div>
                    <a href="edit_employees.php" class="back-link">&larr; Back to Edit List</a>
                </header>

                <?php if (!empty($errors)): ?>
                    <div class="error-box">
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="edit_employees.php?id=<?= (int)$emp_id ?>" class="form-card">
                    <?php csrf_field(); ?>
                    <input type="hidden" name="update_employee" value="1">

                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="mobile_no">Mobile No</label>
                    <input type="text" id="mobile_no" name="mobile_no" value="<?= htmlspecialchars($mobile_no, ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="dept_id">Department</label>
                    <select id="dept_id" name="dept_id" required>
                        <option value="">-- Select Department --</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= (int)$dept['dept_id'] ?>" <?= ((string)$dept_id === (string)$dept['dept_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dept['dept_name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="designation">Designation</label>
                    <input type="text" id="designation" name="designation" value="<?= htmlspecialchars($designation, ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="salary">Salary</label>
                    <input type="number" step="0.01" min="0.01" id="salary" name="salary" value="<?= htmlspecialchars((string)$salary, ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="joining_date">Joining Date</label>
                    <input type="date" id="joining_date" name="joining_date" value="<?= htmlspecialchars($joining_date, ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <?php foreach ($allowed_statuses as $st): ?>
                            <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" <?= ($status === $st) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="btn-success">Update Employee</button>
                </form>

            <?php else: ?>
                <!-- CARD GRID -->
                <header class="dir-header">
                    <div>
                        <h2>Edit Employee</h2>
                        <p>Select an employee to edit or undo your last edit</p>
                    </div>
                </header>

                <?php if ($error_msg !== ''): ?>
                    <div class="error-box"><?= htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <?php if (isset($_SESSION['last_edited_emp'])): ?>
                    <div class="undo-banner">
                        <span>Last edited: <strong><?= htmlspecialchars($_SESSION['last_edited_emp']['name'], ENT_QUOTES, 'UTF-8') ?></strong></span>
                        <form method="POST" action="edit_employees.php">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="undo_edit" value="1">
                            <button type="submit" class="btn-undo">Undo Edit</button>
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
                                    <a href="edit_employees.php?id=<?= (int)$emp['emp_id'] ?>" class="emp-action-btn btn-edit-card">Edit</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>