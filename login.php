<?php
/**
 * login.php
 * ---------------------------------------------------------
 * CryptoGen - Login Page
 * ---------------------------------------------------------
 * Handles authentication:
 *  - Looks up the username in PostgreSQL.
 *  - Uses password_verify() to check the password against the
 *    hash stored in the database.
 *  - On success: regenerates the session ID, stores user info
 *    in the session, and redirects to dashboard.php.
 *  - On failure: shows a single generic error message so we
 *    never reveal whether the username or password was wrong.
 * ---------------------------------------------------------
 */

session_start();
require_once 'db.php';

// If already logged in, skip straight to the dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$username_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $username_val = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');

    if ($username === '' || $password === '') {
        $error = 'Please fill in both username and password.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT id, username, fullname, password FROM users WHERE username = :username');
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            // Verify user exists AND password matches the stored hash.
            // Both checks are combined into one generic error message
            // so we never reveal which part was wrong.
            if ($user && password_verify($password, $user['password'])) {

                // Prevent session fixation attacks by generating a new session ID
                session_regenerate_id(true);

                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['fullname'] = $user['fullname'];

                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            error_log('Login error: ' . $e->getMessage());
            $error = 'Something went wrong. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | CryptoGen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-body">

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-brand">
                <span class="brand-icon">🔐</span>
                <h1>CryptoGen</h1>
                <p class="subtitle">Cryptography Generator</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" class="auth-form" autocomplete="off">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username"
                           value="<?php echo $username_val; ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>

            <p class="auth-switch">
                Don't have an account? <a href="register.php">Create Account</a>
            </p>
        </div>
    </div>

</body>
</html>