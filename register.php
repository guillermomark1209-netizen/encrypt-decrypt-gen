<?php
/**
 * register.php
 * ---------------------------------------------------------
 * CryptoGen - Registration Page
 * ---------------------------------------------------------
 * Handles new account creation:
 *  - Validates all fields.
 *  - Checks that the username is unique.
 *  - Hashes the password with password_hash() before storing it.
 *  - Shows clear, friendly error/success messages.
 * ---------------------------------------------------------
 */

session_start();
require_once 'db.php';

// If already logged in, no need to register again
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$success = false;

// Keep submitted values so the form doesn't clear on error
$fullname_val = '';
$username_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ----- Collect and trim input -----
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $fullname_val = htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8');
    $username_val = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');

    // ----- Validation -----
    if ($fullname === '' || $username === '' || $password === '' || $confirm_password === '') {
        $errors[] = 'All fields are required.';
    }

    if ($fullname !== '' && !preg_match('/^[a-zA-Z\s\.\-\']{2,100}$/', $fullname)) {
        $errors[] = 'Full name may only contain letters, spaces, periods, apostrophes, and hyphens.';
    }

    if ($username !== '' && !preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
        $errors[] = 'Username must be 3-50 characters and contain only letters, numbers, and underscores.';
    }

    if (strlen($password) > 0 && strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }

    if ($password !== $confirm_password) {
        $errors[] = 'Password and confirm password do not match.';
    }

    // ----- Check uniqueness + insert, only if no errors so far -----
    if (empty($errors)) {
        try {
            // Check if username already exists
            $checkStmt = $pdo->prepare('SELECT id FROM users WHERE username = :username');
            $checkStmt->execute(['username' => $username]);

            if ($checkStmt->fetch()) {
                $errors[] = 'That username is already taken. Please choose another one.';
            } else {
                // Hash the password using PHP's built-in secure API
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $insertStmt = $pdo->prepare(
                    'INSERT INTO users (username, fullname, password) VALUES (:username, :fullname, :password)'
                );
                $insertStmt->execute([
                    'username' => $username,
                    'fullname' => $fullname,
                    'password' => $hashedPassword,
                ]);

                $success = true;
                $fullname_val = '';
                $username_val = '';
            }
        } catch (PDOException $e) {
            error_log('Registration error: ' . $e->getMessage());
            $errors[] = 'Something went wrong while creating your account. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | CryptoGen</title>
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

            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ Account created successfully! You can now log in.
                </div>
                <a href="login.php" class="btn btn-primary btn-block">Go to Login</a>
            <?php else: ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="register.php" class="auth-form" autocomplete="off">
                    <div class="form-group">
                        <label for="fullname">Full Name</label>
                        <input type="text" id="fullname" name="fullname" placeholder="e.g. Juan Dela Cruz"
                               value="<?php echo $fullname_val; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="e.g. juandelacruz"
                               value="<?php echo $username_val; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="At least 8 characters" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Create Account</button>
                </form>

                <p class="auth-switch">
                    Already have an account? <a href="login.php">Login</a>
                </p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>