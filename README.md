Employee Management System (EMS)

A lightweight, procedural PHP and MySQL web application designed to manage employee records, departments, payroll overview, and employee status efficiently.

The application features a clean Coffee-Brown / Warm-Cream Light Mode interface, secure authentication, and practical employee management workflows.

Table of Contents

Project Overview

Features

Project Structure

Technologies Used

Installation and Setup

Usage

Database Structure

Screenshots

Security Features

Author

Project Overview

The Employee Management System helps administrators manage employee information through a centralized dashboard.

It provides functionality for employee records, department management, salary tracking, employee status updates, and activity monitoring.

The application uses PHP for backend processing and MySQL for database management.

Features

1. Admin Authentication and Security

Secure administrator login using password_verify().

Session-based authentication.

Protected internal pages.

PDO prepared statements to help prevent SQL injection.

CSRF token protection for state-changing POST requests.

XSS protection using htmlspecialchars().

2. Dashboard

Four dynamic KPI cards:

Total Employees

Total Departments

Monthly Pay

On Leave Today

Department distribution doughnut chart.

Monthly Active vs Inactive bar chart.

Recent activity feed showing the latest five system actions.

Employee search and filtering by name, email, department, and status.

3. Employee Management

View all employees in a four-column card layout.

Add new employee records.

Edit existing employee details.

Delete employee records.

Undo Edit functionality using PHP sessions.

Undo Delete functionality using PHP sessions.

Server-side validation for email, mobile number, and salary.

4. Department Management

View departments in a three-column card layout.

Display department employee lists.

Show employee counts for each department.

5. Payroll and Employee Status

Payroll overview and salary tracking.

Active and Inactive employee status management.

Quick employee status updates.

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

Technologies Used

Technology

Purpose

PHP

Backend development and application logic

MySQL

Database management

PDO

Database connectivity and prepared statements

HTML5

Web page structure

CSS3

Styling and responsive layout

JavaScript

Client-side interactions

Chart.js

Dashboard charts

XAMPP

Local development environment

phpMyAdmin

Database administration


⚙️ Installation
1️⃣ Clone the Repository
Bash
git clone [https://github.com/anuragbadlas/employee_management.git](https://github.com/anuragbadlas/employee_management.git)
cd employee_management
2️⃣ Set Up the Database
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
Clean admin login form with session authentication.

🔹 Dashboard
KPI summary cards, Monthly Active vs Inactive bar chart, Department Distribution doughnut chart, Live Activity Feed, and filterable employee table.

🔹 Employee Directory & CRUD
4-column card grid for viewing, adding, editing (with Undo), and deleting (with Undo) employee records.

🔹 Departments & Status
3-column square department cards and table-based Active / Inactive status toggles.

👨‍💻 Author
Developed by Anurag Badlas

GitHub: @anuragbadlas


