<?php
// Get the current file name so we can highlight the active sidebar link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Fixed Left Sidebar (Coffee Brown) -->
        <aside class="left-sidebar">
            <div class="brand-box">
                <div class="brand-icon">E</div>
                <div>
                    <div class="brand-title">EMS</div>
                    <div class="brand-subtitle">Employee Management System</div>
                </div>
            </div>

            <nav>
                <div class="menu-group">
                    <div class="menu-label">Main</div>
                    <a href="index.php" class="menu-link <?php if ($current_page == 'index.php') { echo 'active'; } ?>">Dashboard</a>
                </div>

                <div class="menu-group">
                    <div class="menu-label">Employee Management</div>
                    <a href="all_employees.php" class="menu-link <?php if ($current_page == 'all_employees.php') { echo 'active'; } ?>">All Employees</a>
                    <a href="add.php" class="menu-link <?php if ($current_page == 'add.php') { echo 'active'; } ?>">Add Employee</a>
                    <a href="edit_employees.php" class="menu-link <?php if ($current_page == 'edit_employees.php' || $current_page == 'edit.php') { echo 'active'; } ?>">Edit Employee</a>
                    <a href="delete_employees.php" class="menu-link <?php if ($current_page == 'delete_employees.php') { echo 'active'; } ?>">Delete Employee</a>
                </div>

                <div class="menu-group">
                    <div class="menu-label">Organization</div>
                    <a href="departments.php" class="menu-link <?php if ($current_page == 'departments.php') { echo 'active'; } ?>">Department</a>
                </div>

                <div class="menu-group">
                    <div class="menu-label">Payroll &amp; Finance</div>
                    <a href="salary_status.php" class="menu-link <?php if ($current_page == 'salary_status.php') { echo 'active'; } ?>">Salary Status</a>
                </div>

                <div class="menu-group">
                    <div class="menu-label">Status</div>
                    <a href="status.php" class="menu-link <?php if ($current_page == 'status.php') { echo 'active'; } ?>">Active / Inactive</a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <a href="../logout.php" class="menu-link logout">Logout</a>
            </div>
        </aside>
