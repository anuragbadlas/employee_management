<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/csrf.php';

require_login();

// Load departments for dropdown
$departments = $pdo->query("SELECT dept_id, dept_name FROM Department ORDER BY dept_name ASC")->fetchAll();
$allowed_statuses = ['Active', 'Inactive', 'On Leave'];

// Default form values
$errors      = [];
$success_msg = '';
$name = $email = $mobile_no = $dept_id = $designation = $salary = $joining_date = '';
$status = 'Active';

// Show success message after redirect (and clear it so refresh doesn't repeat it)
if (isset($_SESSION['success_msg'])) {
    $success_msg = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please refresh the page and try again.';
    } else {
        $name         = trim($_POST['name'] ?? '');
        $email        = trim($_POST['email'] ?? '');
        $mobile_no    = trim($_POST['mobile_no'] ?? '');
        $dept_id      = trim($_POST['dept_id'] ?? '');
        $designation  = trim($_POST['designation'] ?? '');
        $salary       = trim($_POST['salary'] ?? '');
        $joining_date = trim($_POST['joining_date'] ?? '');
        $status       = trim($_POST['status'] ?? '');

        // Simple validation checks
        if ($name === '')                                                                        $errors[] = 'Name is required.';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))                         $errors[] = 'Please enter a valid email address.';
        if (!preg_match('/^[0-9]{10}$/', $mobile_no))                                            $errors[] = 'Mobile number must be exactly 10 digits.';
        if ($dept_id === '' || !filter_var($dept_id, FILTER_VALIDATE_INT) || (int)$dept_id <= 0) $errors[] = 'Please select a department.';
        if ($designation === '')                                                                 $errors[] = 'Designation is required.';
        if (!is_numeric($salary) || (float)$salary <= 0)                                         $errors[] = 'Salary must be a positive number.';
        if ($joining_date === '')                                                                $errors[] = 'Joining date is required.';
        if (!in_array($status, $allowed_statuses, true))                                         $errors[] = 'Please select a valid status.';

        // Insert into database if no errors
        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO Employee (name, email, mobile_no, dept_id, designation, salary, joining_date, status)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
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
                ]);

                // Log action for Dashboard Live Activity Feed
                $pdo->prepare('INSERT INTO activity_logs (message) VALUES (?)')
                    ->execute(['Added employee: ' . $name]);

                $_SESSION['success_msg'] = 'Employee "' . $name . '" added successfully!';
                header('Location: add.php');
                exit;
            } catch (PDOException $e) {
                $errors[] = ($e->getCode() === '23000')
                    ? 'This email address is already in use.'
                    : 'Could not save employee. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee - Employee Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="app-shell">
        <?php require 'sidebar.php'; ?>

        <div class="main-area">
            <header class="dir-header">
                <div>
                    <h2>Add Employee</h2>
                    <p>Enter details to add a new employee</p>
                </div>
                <a href="index.php" class="back-link">&larr; Back to Dashboard</a>
            </header>

            <section class="content-card">
                <?php if ($success_msg !== ''): ?>
                    <div class="success-box">
                        <?= htmlspecialchars($success_msg, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="error-box">
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="add.php" class="form-card">
                    <?php csrf_field(); ?>

                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="mobile_no">Mobile No (10 digits)</label>
                    <input type="text" id="mobile_no" name="mobile_no" inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10" placeholder="Enter 10-digit mobile number" title="Enter exactly 10 digits" value="<?= htmlspecialchars($mobile_no, ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="dept_id">Department</label>
                    <select id="dept_id" name="dept_id" required>
                        <option value="">-- Select Department --</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= (int)$dept['dept_id'] ?>" <?= ($dept_id == $dept['dept_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dept['dept_name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="designation">Designation</label>
                    <input type="text" id="designation" name="designation" value="<?= htmlspecialchars($designation, ENT_QUOTES, 'UTF-8') ?>" required>

                    <label for="salary">Salary</label>
                    <input type="number" step="0.01" min="0.01" id="salary" name="salary" value="<?= htmlspecialchars($salary, ENT_QUOTES, 'UTF-8') ?>" required>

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

                    <button type="submit" class="btn-success">Save Employee</button>
                </form>
            </section>
        </div>
    </div>

</body>
</html>