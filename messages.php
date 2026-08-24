<?php
session_start();

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../db.php';

$success_message = '';
$error_message = '';

// Delete a message only when a valid positive ID is supplied.
if (isset($_GET['delete'])) {
    $message_id = filter_input(INPUT_GET, 'delete', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    if ($message_id === false || $message_id === null) {
        $error_message = 'The message ID is invalid.';
    } else {
        $delete_statement = mysqli_prepare($connection, 'DELETE FROM contact_messages WHERE id = ?');
        if ($delete_statement) {
            mysqli_stmt_bind_param($delete_statement, 'i', $message_id);
            $deleted = mysqli_stmt_execute($delete_statement);
            $deleted_rows = mysqli_stmt_affected_rows($delete_statement);
            mysqli_stmt_close($delete_statement);

            if (!$deleted) {
                $error_message = 'The message could not be deleted. Please try again.';
            } elseif ($deleted_rows === 0) {
                $error_message = 'The selected message was not found.';
            } else {
                $success_message = 'Message deleted successfully.';
            }
        } else {
            $error_message = 'The message could not be deleted. Please try again.';
        }
    }
}

$messages = mysqli_query($connection, 'SELECT id, name, email, phone, subject, message, created_at FROM contact_messages ORDER BY created_at DESC, id DESC');
$admin_username = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages | Student Freelancing Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../assets/js/script.js" defer></script>
</head>
<body class="admin-dashboard-page">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="dashboard.php"><i class="bi bi-mortarboard-fill me-2" aria-hidden="true"></i>Student Freelancing Hub</a>
            <div class="admin-user"><i class="bi bi-person-circle me-2" aria-hidden="true"></i><?= htmlspecialchars($admin_username) ?></div>
            <nav class="admin-nav" aria-label="Admin navigation">
                <a href="dashboard.php"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>Dashboard</a>
                <a href="services.php"><i class="bi bi-briefcase" aria-hidden="true"></i>Manage Services</a>
                <a class="active" href="messages.php"><i class="bi bi-envelope" aria-hidden="true"></i>Contact Messages</a>
                <a href="../index.php"><i class="bi bi-globe2" aria-hidden="true"></i>View Website</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>Logout</a>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="admin-topbar"><div><p class="eyebrow eyebrow-dark mb-2">Admin area</p><h1>Contact Messages</h1></div><a class="btn btn-outline-dark" href="dashboard.php"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Dashboard</a></div>
            <p class="admin-welcome">Review questions and opportunities sent through the public contact form.</p>
            <?php if ($success_message): ?><div class="alert alert-success mt-4" role="alert"><i class="bi bi-check-circle me-2" aria-hidden="true"></i><?= htmlspecialchars($success_message) ?></div><?php endif; ?>
            <?php if ($error_message): ?><div class="alert alert-danger mt-4" role="alert"><i class="bi bi-exclamation-circle me-2" aria-hidden="true"></i><?= htmlspecialchars($error_message) ?></div><?php endif; ?>

            <div class="admin-table-card mt-4">
                <div class="table-responsive">
                    <table class="table admin-messages-table align-middle mb-0">
                        <thead><tr><th scope="col">ID</th><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Phone</th><th scope="col">Subject</th><th scope="col">Message</th><th scope="col">Date</th><th scope="col" class="text-end">Action</th></tr></thead>
                        <tbody>
                            <?php if ($messages && mysqli_num_rows($messages) > 0): ?>
                                <?php while ($message = mysqli_fetch_assoc($messages)): ?>
                                    <tr>
                                        <td><?= (int) $message['id'] ?></td>
                                        <td class="fw-semibold message-name-cell"><?= htmlspecialchars($message['name']) ?></td>
                                        <td><a class="message-link" href="mailto:<?= htmlspecialchars($message['email']) ?>"><?= htmlspecialchars($message['email']) ?></a></td>
                                        <td><?= htmlspecialchars($message['phone'] ?: '-') ?></td>
                                        <td class="message-subject-cell"><?= htmlspecialchars($message['subject']) ?></td>
                                        <td class="message-body-cell"><?= nl2br(htmlspecialchars($message['message'])) ?></td>
                                        <td class="text-nowrap"><?= htmlspecialchars(date('M j, Y', strtotime($message['created_at']))) ?></td>
                                        <td class="text-end"><a class="btn btn-sm btn-outline-danger" href="messages.php?delete=<?= (int) $message['id'] ?>" data-confirm-delete="Are you sure you want to delete this message?"><i class="bi bi-trash me-1" aria-hidden="true"></i>Delete</a></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td class="empty-table-message" colspan="8"><i class="bi bi-envelope-open me-2" aria-hidden="true"></i>No contact messages have been received yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
