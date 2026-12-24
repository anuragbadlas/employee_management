-- Drop old tables if they exist (optional, only for a fresh reset)
-- DROP TABLE IF EXISTS Employee;
-- DROP TABLE IF EXISTS Department;

-- 2. Employee Table (with all required fields)
CREATE TABLE Employee (
    emp_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    mobile_no VARCHAR(15) NOT NULL,
    dept_id INT,
    designation VARCHAR(80) NOT NULL,
    salary DECIMAL(10, 2) CHECK (salary > 0),
    joining_date DATE NOT NULL,
    status ENUM('Active', 'Inactive', 'On Leave') DEFAULT 'Active',
    FOREIGN KEY (dept_id) REFERENCES Department(dept_id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
);



-- 4. Insert Sample Employees
INSERT INTO Employee (emp_id, name, email, mobile_no, dept_id, designation, salary, joining_date, status) VALUES
(101, 'Aman',  'aman@company.com',  '9876543210', 2, 'Software Engineer', 60000.00, '2020-01-10', 'Active'),
(102, 'Amit',  'amit@company.com',  '9876543211', 1, 'HR Executive',      50000.00, '2021-03-10', 'Active'),
(103, 'Priya', 'priya@company.com', '9876543212', 2, 'Senior Developer',  70000.00, '2019-04-10', 'Active'),
(104, 'Rohit', 'rohit@company.com', '9876543213', 3, 'Sales Manager',     40000.00, '2018-07-10', 'Active'),
(105, 'Sumit', 'sumit@company.com', '9876543214', 1, 'Recruiter',         30000.00, '2020-03-10', 'On Leave'),
(106, 'Dipak', 'dipak@company.com', '9876543215', 2, 'QA Engineer',       40000.00, '2021-09-10', 'Active'),
(107, 'Ankit', 'ankit@company.com', '9876543216', 3, 'Sales Executive',   27000.00, '2021-09-10', 'Inactive');

-- 5. Read Data with JOIN (Shows all fields your website needs)
SELECT 
    e.emp_id,
    e.name,
    e.email,
    e.mobile_no,
    d.dept_name AS department,
    e.designation,
    e.salary,
    e.joining_date,
    e.status
FROM Employee AS e
LEFT JOIN Department d ON e.dept_id = d.dept_id;

-- 6. Activity Logs Table (tracks Add, Update, Delete actions)
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);