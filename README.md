# 🚀 Employee Management System

The **Employee Management System** is a clean, lightweight, procedural PHP and MySQL web application designed to manage employee records, departments, payroll overview, and active/inactive status efficiently. Built with a warm **Coffee-Brown / Warm-Cream Light Mode** UI, it focuses on readability, security, and practical CRUD workflows.

---

## 📌 Table of Contents
- [✨ Features](#-features)
- [📂 Project Structure](#-project-structure)
- [⚙️ Installation](#️-installation)
- [🛠️ Usage](#️-usage)
- [🗃️ Database Schema](#️-database-schema)
- [🛠️ Technologies Used](#️-technologies-used)
- [📸 Screenshots](#-screenshots)
- [👨‍💻 Author](#-author)

---

## ✨ Features

### 🔐 Authentication & Security
- Admin login with secure password hashing (`password_verify()`).
- Session-based authentication protecting all internal pages.
- **PDO Prepared Statements** across all database queries to prevent SQL injection.
- **CSRF Token Protection** on all state-changing POST forms.
- **XSS Output Escaping** using `htmlspecialchars()` on dynamic output.

### 📈 Dashboard
- Overview of 4 live KPI cards: **Total Employees**, **Total Departments**, **Monthly Pay**, and **On Leave Today**.
- Interactive **Doughnut Chart** (Department Distribution) and **Bar Chart** (Monthly Active vs Inactive) using Chart.js.
- **Live Activity Feed** showing the latest 5 system actions (Add, Update, Delete, Restore).
- Search and filter employee table by name/email, department, and status.

### 👨‍💼 Employee Management
- **All Employees:** Clean 4-column card grid displaying avatars, status dots, metadata, and salaries.
- **Add Employee:** Form with server-side validation (10-digit mobile number, unique email, positive salary).
- **Edit Employee:** Consolidated single-file edit workflow (`edit_employees.php`) with **Undo Edit** powered by `$_SESSION`.
- **Delete Employee:** Consolidated single-file delete workflow (`delete_employees.php`) with **Undo Delete** powered by `$_SESSION`.

### 🏢 Organization, Payroll & Status
- **Departments:** 3-column square card grid showing department employee lists and counts.
- **Salary Status:** Payroll summary and employee salary tracking.
- **Active / Inactive Status:** Quick table-based status toggle management.

---

## 📂 Project Structure

```text
employee_management/
├── assets/
│   └── css/
│       └── style.css               # Coffee-Brown / Warm-Cream Light Mode theme
├── config/
│   └── db.php                      # PDO database connection
├── employees/
│   ├── add.php                     # Add new employee form & validation
│   ├── all_employees.php           # 4-column employee directory card grid
│   ├── dashboard_widgets.php       # Charts & Live Activity Feed widgets
│   ├── delete_employees.php        # Delete employee + Undo Delete (single file)
│   ├── departments.php             # 3-column square department cards
│   ├── edit_employees.php          # Edit employee grid, form & Undo Edit (single file)
│   ├── index.php                   # Main admin dashboard
│   ├── kpi_card.php                # 4 KPI summary cards
│   ├── salary_status.php           # Payroll & salary tracking page
│   ├── sidebar.php                 # Fixed left Coffee-Brown navigation sidebar
│   └── status.php                  # Active / Inactive status toggle table
├── includes/
│   ├── auth.php                    # Session authentication helper
│   └── csrf.php                    # CSRF token generation & verification
├── admin.sql                       # Admin table schema
├── create_admin.php                # Helper script to create an admin account
├── department.sql                  # Department table schema & sample data
├── employee_management.sql         # Employee & activity_logs schema + sample data
├── login.php                       # Admin login page
└── logout.php                      # Session logout script
⚙️ Installation
1️⃣ Clone the Repository
Bash
git clone (https://github.com/anuragbadlas/employee_management.git)](https://github.com/anuragbadlas/employee_management.git)
cd employee_management
2️⃣ Set Up the Database ~~~Important
Start Apache and MySQL in XAMPP.

Open phpMyAdmin (http://localhost/phpmyadmin) and create a new MySQL database (e.g., employee_management).

Import the SQL files in this exact order (because Employee has a foreign key referencing Department):

department.sql

employee_management.sql

admin.sql

Verify your database credentials in config/db.php:

PHP
<?php
$host = 'localhost';
$db_name = 'employee_management';
$username = 'root';
$password = '';
?>
3️⃣ Place in XAMPP Server Directory
Move or clone the employee_management folder into C:\xampp\htdocs\.

4️⃣ Access the Application
Open your browser and navigate to:

Plaintext
http://localhost/employee_management/login.php 
http://localhost/employee_management/index.php
🛠️ Usage
🔑 Login
Use create_admin.php (if needed) to generate a hashed admin login, then sign in via login.php.

📊 Dashboard
Monitor total employees, departments, monthly payroll, on-leave count, interactive charts, and recent activity logs.

👥 Manage Employees
Use the left sidebar to navigate between All Employees, Add Employee, Edit Employee, and Delete Employee.

If you accidentally edit or delete an employee, click the Undo Edit or Undo Delete banner at the top of the page to restore the previous data.

🏢 Departments & Status
Manage company departments from the Department tab, check salaries in Salary Status, and toggle employee status in Active / Inactive.

🚪 Logout
Click Logout at the bottom of the left sidebar to securely end your session.

🗃️ Database Schema
1️⃣ Department
Stores company departments.

Columns: dept_id (PK, AUTO_INCREMENT), dept_name (UNIQUE).

2️⃣ Employee
Stores employee records linked to Department via foreign key.

Columns: emp_id (PK, AUTO_INCREMENT), name, email (UNIQUE), mobile_no, dept_id (FK), designation, salary, joining_date, status (Active, Inactive, On Leave).

3️⃣ activity_logs
Tracks recent admin actions for the Dashboard Live Activity Feed.

Columns: id (PK, AUTO_INCREMENT), message, created_at.

4️⃣ admin
Stores hashed admin login credentials.

🛠️ Technologies Used
🎨 Frontend
HTML5, CSS3 (Custom Coffee-Brown / Warm-Cream Theme)

Vanilla JavaScript (minimal confirmation prompts)

Chart.js for interactive Dashboard charts

⚡ Backend
Core Procedural PHP

MySQL (with PDO Prepared Statements)

📌 Security & Environment
Session-based Authentication & Undo State ($_SESSION)

CSRF Protection & XSS Output Escaping

XAMPP (Apache & MySQL) on Windows 11

📸 Screenshots
🔹 Login Page
Clean admin login form with session authentication.![Screenshot 1](https://github.com/anuragbadlas/employee_management/blob/20688195c30698658ce9a1de6573c4aedc750658/image/Screenshot%202026-12-25%20124137.png?raw=true)

🔹 Dashboard
KPI summary cards, Monthly Active vs Inactive bar chart, Department Distribution doughnut chart, Live Activity Feed, and filterable employee table.<img width="1914" height="980" alt="Screenshot 2026-12-25 124203" src="https://github.com/user-attachments/assets/4d6b17e8-ec4e-4ced-ad03-8b5ed6ca5b2a" />


🔹 Employee Directory & CRUD
4-column card grid for viewing, adding, editing (with Undo), and deleting (with Undo) employee records.<img width="1919" height="985" alt="Screenshot 2026-12-25 124227" src="https://github.com/user-attachments/assets/d46a3333-2e02-4781-8164-57c3475555eb" /><img width="1914" height="966" alt="Screenshot 2026-12-25 124247" src="https://github.com/user-attachments/assets/ffb85135-e589-4976-ab67-2a0920f0d236" /><img width="1919" height="987" alt="Screenshot 2026-12-25 124256" src="https://github.com/user-attachments/assets/867d89bf-811e-4628-9f06-3a366fb935a0" /><img width="1912" height="980" alt="Screenshot 2026-12-25 124317" src="https://github.com/user-attachments/assets/52a9d814-3560-4e83-be03-8955341edf27" />





🔹 Departments & Status
3-column square department cards and table-based Active / Inactive status toggles.<img width="1919" height="987" alt="Screenshot 2026-12-25 124332" src="https://github.com/user-attachments/assets/afda5af2-6620-4e4d-bdf6-72c5f51505d9" />
<img width="1919" height="976" alt="Screenshot 2026-12-25 124350" src="https://github.com/user-attachments/assets/1dc780a6-17ac-43f2-b915-249de105310d" />
<img width="1919" height="993" alt="Screenshot 2026-12-25 124343" src="https://github.com/user-attachments/assets/16bb5fc0-e6e1-4d87-b601-a84a1c1f27bd" /> <h2>Screenshots</h2>

<p align="center">
  <img src="image/Screenshot%202026-12-25%20124137.png" width="48%" alt="Screenshot 1" />
  <img src="image/Screenshot%202026-12-25%20124203.png" width="48%" alt="Screenshot 2" />
  <img src="image/Screenshot%202026-12-25%20124227.png" width="48%" alt="Screenshot 3" />
  <img src="image/Screenshot%202026-12-25%20124247.png" width="48%" alt="Screenshot 4" />
  <img src="image/Screenshot%202026-12-25%20124256.png" width="48%" alt="Screenshot 5" />
  <img src="image/Screenshot%202026-12-25%20124317.png" width="48%" alt="Screenshot 6" />
  <img src="image/Screenshot%202026-12-25%20124332.png" width="48%" alt="Screenshot 7" />
  <img src="image/Screenshot%202026-12-25%20124343.png" width="48%" alt="Screenshot 8" />
  <img src="image/Screenshot%202026-12-25%20124350.png" width="48%" alt="Screenshot 9" />
</p>


👨‍💻 Author
Developed by Anurag Badlas 

GitHub: @anuragbadlas
