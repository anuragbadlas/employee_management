<?php
// Load database connection, authentication helper, and CSRF protection
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/csrf.php';

// Protect this page: redirect to login.php if not logged in
require_login();

$error_msg = '';
$dept_name = '';
$show_add_form = false;

// Handle form submission when adding a new department
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $show_add_form = true;

    // Verify CSRF token before inserting into the database
    $token = '';
    if (isset($_POST['csrf_token'])) {
        $token = $_POST['csrf_token'];
    }

    if (!verify_csrf_token($token)) {
        $error_msg = 'Invalid request. Please refresh and try again.';
    } else {
        $dept_name = trim($_POST['dept_name'] ?? '');

        if ($dept_name === '') {
            $error_msg = 'Department name is required.';
        } elseif (strlen($dept_name) > 50) {
            $error_msg = 'Department name must be 50 characters or fewer.';
        } else {
            try {
                // Insert new department safely with a prepared statement
                $insert_stmt = $pdo->prepare('INSERT INTO Department (dept_name) VALUES (:dept_name)');
                $insert_stmt->execute([':dept_name' => $dept_name]);

                header('Location: departments.php');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $error_msg = 'This department already exists.';
                } else {
                    $error_msg = 'Could not add department. Please try again.';
                }
            }
        }
    }
}

// Query all departments and count employees in each department using LEFT JOIN
$dept_sql = "SELECT d.dept_id, d.dept_name, COUNT(e.emp_id) AS emp_count
             FROM Department d
             LEFT JOIN Employee e ON e.dept_id = d.dept_id
             GROUP BY d.dept_id, d.dept_name
             ORDER BY d.dept_name ASC";
$departments = $pdo->query($dept_sql)->fetchAll();

// Fetch employees and group them by dept_id in a basic PHP array
$emp_rows = $pdo->query("SELECT name, status, dept_id FROM Employee ORDER BY name ASC")->fetchAll();
$employees_by_dept = [];

foreach ($emp_rows as $emp_row) {
    if ($emp_row['dept_id'] !== null) {
        $d_id = (int)$emp_row['dept_id'];
        $employees_by_dept[$d_id][] = $emp_row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments - Employee Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="app-shell">
        <?php require 'sidebar.php'; ?>

        <div class="main-area">
            <!-- Header Row -->
            <header class="dir-header">
                <div>
                    <h2>Departments</h2>
                    <p>Organization departments and headcount</p>
                </div>

                <button type="button" class="btn-add-dept" onclick="toggleDeptForm()">+ Add Department</button>
            </header>

            <!-- Toggleable Add Department Form -->
            <div id="add-dept-form" class="content-card" style="margin-bottom: 22px; <?php if (!$show_add_form) { echo 'display: none;'; } ?>">
                <?php if ($error_msg !== ''): ?>
                    <div class="error-box">
                        <?php echo htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="departments.php" class="filter-form" style="margin-bottom: 0;">
                    <?php csrf_field(); ?>
                    <input type="text" name="dept_name" placeholder="Enter department name..." value="<?php echo htmlspecialchars($dept_name, ENT_QUOTES, 'UTF-8'); ?>" maxlength="50" required>
                    <button type="submit">Save Department</button>
                </form>
            </div>

            <!-- 3-Column Square Department Cards -->
            <?php if (empty($departments)): ?>
                <div class="content-card">
                    <p>No departments found.</p>
                </div>
            <?php else: ?>
                <section class="dept-grid">
                    <?php foreach ($departments as $dept): ?>
                        <?php
                        // First 3 letters of department name in uppercase (e.g. ENG, SAL, HR)
                        $dept_code = strtoupper(substr($dept['dept_name'], 0, 3));
                        $emp_count = (int)$dept['emp_count'];

                        // Active if the department has at least 1 employee, otherwise Inactive
                        if ($emp_count > 0) {
                            $status_label = 'Active';
                            $status_class = 'dept-status-active';
                        } else {
                            $status_label = 'Inactive';
                            $status_class = 'dept-status-inactive';
                        }
                        ?>
                        <article class="dept-card">
                            <div>
                                <div class="dept-card-top">
                                    <div class="dept-code-badge"><?php echo htmlspecialchars($dept_code, ENT_QUOTES, 'UTF-8'); ?></div>
                                    <h3><?php echo htmlspecialchars($dept['dept_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                </div>

                                <hr class="dept-divider">
                            </div>

                            <?php
                            // Get employees belonging to this department
                            $current_dept_id = (int)$dept['dept_id'];
                            $dept_employees = [];
                            if (isset($employees_by_dept[$current_dept_id])) {
                                $dept_employees = $employees_by_dept[$current_dept_id];
                            }
                            ?>
                            <div class="dept-emp-list">
                                <?php if (empty($dept_employees)): ?>
                                    <p class="dept-emp-empty">No employees</p>
                                <?php else: ?>
                                    <?php foreach ($dept_employees as $emp): ?>
                                        <?php
                                        // Choose status badge color using simple if/else
                                        $emp_badge_class = 'dept-status-active';
                                        if ($emp['status'] === 'Inactive') {
                                            $emp_badge_class = 'dept-status-inactive';
                                        } elseif ($emp['status'] === 'On Leave') {
                                            $emp_badge_class = 'dept-status-leave';
                                        }
                                        ?>
                                        <div class="dept-emp-row">
                                            <span class="dept-emp-name"><?php echo htmlspecialchars($emp['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                            <span class="<?php echo $emp_badge_class; ?>">
                                                <?php echo htmlspecialchars($emp['status'], ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <div>
                                <div class="dept-stat-row">
                                    <span>Employees</span>
                                    <strong><?php echo $emp_count; ?></strong>
                                </div>

                                <div class="dept-stat-row">
                                    <span>Status</span>
                                    <span class="<?php echo $status_class; ?>">
                                        <?php echo htmlspecialchars($status_label, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Toggle the Add Department form visibility
        function toggleDeptForm() {
            var box = document.getElementById('add-dept-form');
            if (box.style.display === 'none') {
                box.style.display = 'block';
            } else {
                box.style.display = 'none';
            }
        }
    </script>

</body>
</html>
