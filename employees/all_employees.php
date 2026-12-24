<?php
// Load database connection, authentication helper, and CSRF protection
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/csrf.php';

// Protect this page: redirect to login.php if not logged in
require_login();

// Fetch departments for the filter dropdown
$departments = $pdo->query("SELECT dept_id, dept_name FROM Department ORDER BY dept_name ASC")->fetchAll();

// Read search and department filter from URL ($_GET)
$search  = '';
$dept_id = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}
if (isset($_GET['dept_id'])) {
    $dept_id = trim($_GET['dept_id']);
}

// Build SELECT query safely using WHERE 1=1 and prepared statement parameters
$sql = "SELECT e.*, d.dept_name
        FROM Employee e
        LEFT JOIN Department d ON e.dept_id = d.dept_id
        WHERE 1=1";
$params = [];

if ($search !== '') {
    // Parentheses keep OR together so department filter still applies
    $sql .= " AND (e.name LIKE :search_name OR e.email LIKE :search_email)";
    $params[':search_name']  = '%' . $search . '%';
    $params[':search_email'] = '%' . $search . '%';
}

if ($dept_id !== '' && is_numeric($dept_id)) {
    $sql .= " AND e.dept_id = :dept_id";
    $params[':dept_id'] = (int)$dept_id;
}

$sql .= " ORDER BY e.emp_id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$employees = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Employees - Employee Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="app-shell">
        <?php require 'sidebar.php'; ?>

        <div class="main-area">
            <!-- Directory Header with Search, Filter, and Add Button -->
            <header class="dir-header">
                <div>
                    <h2>All Employees</h2>
                    <p>Search, filter and manage employees</p>
                </div>

                <form method="GET" action="all_employees.php" class="dir-controls">
                    <input type="text" name="search" placeholder="Search name or email..." value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">

                    <select name="dept_id">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo (int)$dept['dept_id']; ?>" <?php if ((string)$dept_id === (string)$dept['dept_id']) { echo 'selected'; } ?>>
                                <?php echo htmlspecialchars($dept['dept_name'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="btn btn-primary">Apply</button>
                    <a href="all_employees.php" class="reset-btn">Reset</a>
                    <a href="add.php" class="btn-add-emp">+ Add Employee</a>
                </form>
            </header>

            <!-- 4-Column Employee Card Grid -->
            <?php if (empty($employees)): ?>
                <div class="content-card">
                    <p>No employees found.</p>
                </div>
            <?php else: ?>
                <section class="emp-grid">
                    <?php foreach ($employees as $emp): ?>
                        <?php
                        // Get the first letter of the employee's name for the avatar
                        $initial = strtoupper(substr($emp['name'], 0, 1));

                        // Format Employee ID like EMP001
                        $emp_code = 'EMP' . str_pad((string)$emp['emp_id'], 3, '0', STR_PAD_LEFT);

                        // Choose status badge and status dot classes using simple if/else
                        $badge_class = 'badge-active';
                        $dot_class   = 'dot-active';
                        if ($emp['status'] === 'On Leave') {
                            $badge_class = 'badge-on-leave';
                            $dot_class   = 'dot-on-leave';
                        } elseif ($emp['status'] === 'Inactive') {
                            $badge_class = 'badge-inactive';
                            $dot_class   = 'dot-inactive';
                        }

                        // Use N/A if department is empty
                        $dept_name = 'N/A';
                        if (!empty($emp['dept_name'])) {
                            $dept_name = $emp['dept_name'];
                        }
                        ?>
                        <article class="emp-card">
                            <!-- Card Top: Avatar, Status Dot, Name, Email -->
                            <div class="emp-card-top">
                                <div class="emp-avatar">
                                    <?php echo htmlspecialchars($initial, ENT_QUOTES, 'UTF-8'); ?>
                                    <span class="emp-status-dot <?php echo $dot_class; ?>"></span>
                                </div>
                                <div class="emp-title-wrap">
                                    <h3><?php echo htmlspecialchars($emp['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                    <p><?php echo htmlspecialchars($emp['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                                </div>
                            </div>

                            <!-- Card Middle: ID, Phone, Department, Designation, Joining Date -->
                            <div class="emp-meta">
                                <div><strong>ID:</strong> <?php echo htmlspecialchars($emp_code, ENT_QUOTES, 'UTF-8'); ?></div>
                                <div><strong>Phone:</strong> <?php echo htmlspecialchars($emp['mobile_no'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <div><strong>Department:</strong> <?php echo htmlspecialchars($dept_name, ENT_QUOTES, 'UTF-8'); ?></div>
                                <div><strong>Designation:</strong> <?php echo htmlspecialchars($emp['designation'], ENT_QUOTES, 'UTF-8'); ?></div>
                                <div><strong>Joined:</strong> <?php echo htmlspecialchars($emp['joining_date'], ENT_QUOTES, 'UTF-8'); ?></div>
                            </div>

                            <!-- Card Bottom: Salary & Status Badge -->
                            <div class="emp-bottom">
                                <span class="emp-salary"><?php echo htmlspecialchars(number_format((float)$emp['salary'], 2), ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo htmlspecialchars($emp['status'], ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </div>

                            <!-- Card Footer Buttons: Edit & Delete -->
                            <div class="emp-actions">
                                <a href="edit.php?id=<?php echo (int)$emp['emp_id']; ?>" class="emp-action-btn btn-edit-card">Edit</a>
                                <a href="delete_employees.php" class="emp-action-btn btn-delete-card">Delete</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
