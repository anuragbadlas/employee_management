<?php
// Load database connection, authentication helper, and CSRF protection
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/csrf.php';

// Protect this page: redirect to login.php if not logged in
require_login();

// 1. Fetch the 4 KPI summary values for kpi_card.php
$kpi_sql = "SELECT
                COUNT(*) AS total_employees,
                (SELECT COUNT(*) FROM Department) AS total_departments,
                COALESCE(SUM(salary), 0) AS monthly_pay,
                SUM(CASE WHEN status = 'On Leave' THEN 1 ELSE 0 END) AS on_leave_today
            FROM Employee";
$kpi = $pdo->query($kpi_sql)->fetch();

$total_employees   = (int)($kpi['total_employees'] ?? 0);
$total_departments = (int)($kpi['total_departments'] ?? 0);
$monthly_pay       = (float)($kpi['monthly_pay'] ?? 0);
$on_leave_today    = (int)($kpi['on_leave_today'] ?? 0);

// 1b. Fetch employee count per department for the Doughnut chart
$dept_chart_rows = $pdo->query("
    SELECT d.dept_name, COUNT(e.emp_id) AS emp_count
    FROM Department d
    LEFT JOIN Employee e ON e.dept_id = d.dept_id
    GROUP BY d.dept_id, d.dept_name
    ORDER BY d.dept_name ASC
")->fetchAll();

// 1c. Fetch monthly Active vs Inactive counts for the Bar chart
$monthly_rows = $pdo->query("
    SELECT
        DATE_FORMAT(joining_date, '%Y-%m') AS month_key,
        DATE_FORMAT(joining_date, '%b %Y') AS month_label,
        SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) AS active_count,
        SUM(CASE WHEN status = 'Inactive' THEN 1 ELSE 0 END) AS inactive_count
    FROM Employee
    GROUP BY month_key, month_label
    ORDER BY month_key ASC
")->fetchAll();

// 1d. Fetch latest 5 activity logs for the Live Activity Feed
$activity_logs = [];
try {
    $activity_logs = $pdo->query("SELECT message, created_at FROM activity_logs ORDER BY id DESC LIMIT 5")->fetchAll();
} catch (PDOException $e) {
    $activity_logs = [];
}

// 2. Fetch departments and valid statuses for the filter dropdowns
$departments = $pdo->query("SELECT dept_id, dept_name FROM Department ORDER BY dept_name ASC")->fetchAll();
$statuses    = ['Active', 'Inactive', 'On Leave'];

// 3. Read search and filter parameters from URL
$search  = trim($_GET['search'] ?? '');
$dept_id = trim($_GET['dept_id'] ?? '');
$status  = trim($_GET['status'] ?? '');

// 4. Build filtered employee query safely
$sql = "SELECT e.*, d.dept_name
        FROM Employee e
        LEFT JOIN Department d ON e.dept_id = d.dept_id
        WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (e.name LIKE :search_name OR e.email LIKE :search_email)";
    $params[':search_name']  = "%$search%";
    $params[':search_email'] = "%$search%";
}

if ($dept_id !== '' && is_numeric($dept_id)) {
    $sql .= " AND e.dept_id = :dept_id";
    $params[':dept_id'] = (int)$dept_id;
}

if (in_array($status, $statuses, true)) {
    $sql .= " AND e.status = :status";
    $params[':status'] = $status;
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
    <title>Dashboard - Employee Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="app-shell">
        <?php require 'sidebar.php'; ?>

        <div class="main-area">
            <header class="topbar">
                <h2>Dashboard</h2>
            </header>

            <?php require 'kpi_card.php'; ?>

            <?php require 'dashboard_widgets.php'; ?>

            <section class="content-card">
                <!-- Search & Filter Form -->
                <form method="GET" action="index.php" class="filter-form" id="filters">
                    <input type="text" name="search" placeholder="Search name or email..." value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">

                    <select name="dept_id">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= (int)$dept['dept_id'] ?>" <?= ((string)$dept_id === (string)$dept['dept_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dept['dept_name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="status">
                        <option value="">All Status</option>
                        <?php foreach ($statuses as $st): ?>
                            <option value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>" <?= ($status === $st) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Apply</button>
                    <a href="index.php" class="reset-btn">Reset</a>
                </form>

                <!-- Employee Table -->
                <div class="table-wrap" id="employee-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile No</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Salary</th>
                                <th>Joining Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($employees)): ?>
                                <tr>
                                    <td colspan="9">No employees found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($employees as $emp): ?>
                                    <?php
                                    $badge_class = match ($emp['status']) {
                                        'On Leave' => 'badge-on-leave',
                                        'Inactive' => 'badge-inactive',
                                        default    => 'badge-active',
                                    };
                                    ?>
                                    <tr>
                                        <td><?= (int)$emp['emp_id'] ?></td>
                                        <td><?= htmlspecialchars($emp['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($emp['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($emp['mobile_no'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($emp['dept_name'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($emp['designation'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars(number_format((float)$emp['salary'], 2), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($emp['joining_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <span class="badge <?= $badge_class ?>">
                                                <?= htmlspecialchars($emp['status'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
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