<?php
// Load database connection ($pdo) and CSRF helper functions
// Note: includes/csrf.php also starts the session with session_start()
require_once 'config/db.php';
require_once 'includes/csrf.php';

// If the admin is already logged in, send them straight to index.php
if (!empty($_SESSION['admin_id'])) {
    header("Location: employees/index.php");
    exit;
}

$error = '';
$email = '';

// Handle form submission when the user clicks "Login"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify the CSRF token before trusting any form data
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please refresh the page and try again.';
    } else {
        // Read and trim the submitted email and password
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $error = 'Please enter both email and password.';
        } else {
            // Prepare a SELECT query with a ? placeholder to prevent SQL injection
            $stmt = $pdo->prepare('SELECT id, email, password_hash FROM admins WHERE email = ?');
            // Execute the query using the submitted email
            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            // Verify that the admin exists and the entered password matches the stored hash
            if ($admin && password_verify($password, $admin['password_hash'])) {
                // Regenerate the session ID after login to prevent session fixation attacks
                session_regenerate_id(true);

                // Store logged-in admin details in the session
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_name'] = 'Anurag Badlas';

                // Redirect to the protected dashboard/home page
                header('Location: employees/index.php');
                exit;
            } else {
                // Show a generic error so attackers cannot tell whether the email exists
                $error = 'Invalid email or password.';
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
    <title>Admin Login - Employee Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-box">
        <h2>Admin Login</h2>

        <?php if ($error !== ''): ?>
            <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <!-- Hidden CSRF token field verified on form submission -->
            <?php csrf_field(); ?>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </div>

    <script src="assets/js/theme.js"></script>
</body>
</html>
