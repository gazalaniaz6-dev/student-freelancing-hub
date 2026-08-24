<?php
session_start();

// Keep logged-in admins away from the login form.
if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/../db.php';

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both your username and password.';
    } else {
        // Use a prepared statement so the username is safely handled.
        $statement = mysqli_prepare($connection, 'SELECT id, username, password FROM admins WHERE username = ? LIMIT 1');
        mysqli_stmt_bind_param($statement, 's', $username);
        mysqli_stmt_execute($statement);
        $result = mysqli_stmt_get_result($statement);
        $admin = mysqli_fetch_assoc($result);
        mysqli_stmt_close($statement);

        // Compare the submitted password with the stored password hash.
        if ($admin && password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: dashboard.php');
            exit;
        }

        // Keep this message general so it does not reveal which value was wrong.
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Student Freelancing Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-auth-page">
    <main class="container py-5">
        <div class="admin-login-card mx-auto">
            <div class="text-center mb-4">
                <div class="admin-login-icon"><i class="bi bi-person-lock" aria-hidden="true"></i></div>
                <h1>Admin Login</h1>
                <p class="text-muted mb-0">Sign in to manage Student Freelancing Hub.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-circle me-2" aria-hidden="true"></i><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" action="login.php">
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input class="form-control" type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" autocomplete="username" required>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required>
                </div>
                <button class="btn btn-accent w-100" type="submit"><i class="bi bi-box-arrow-in-right me-2" aria-hidden="true"></i>Log In</button>
            </form>
            <p class="text-center mt-4 mb-0"><a href="../index.php">Back to website</a></p>
        </div>
    </main>
</body>
</html>
