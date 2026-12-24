<?php
// Load database connection and authentication helper
require_once '../config/db.php';
require_once '../includes/auth.php';

// Protect this page: redirect to login.php if not logged in
require_login();

// Fetch only name, salary, and status from Employee ordered by name
$rows = $pdo->query("SELECT name, salary, status FROM Employee ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Status - Employee Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="app-shell">
        <?php require 'sidebar.php'; ?>

        <div class="main-area">
            <header class="dir-header">
                <div>
                    <h2>Salary Status</h2>
                    <p>Employee salaries and current status</p>
                </div>
            </header>

            <section class="content-card">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Salary</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rows)): ?>
                                <tr>
                                    <td colspan="3">No employees found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($rows as $row): ?>
                                    <?php
                                    // Choose badge class using simple if/else
                                    $badge_class = 'badge-active';
                                    if ($row['status'] === 'Inactive') {
                                        $badge_class = 'badge-inactive';
                                    } elseif ($row['status'] === 'On Leave') {
                                        $badge_class = 'badge-on-leave';
                                    }
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo htmlspecialchars(number_format((float)$row['salary'], 2), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?>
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
