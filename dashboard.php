<?php
session_start();

// Only logged-in admins can view the dashboard.
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../db.php';

// Fetch the dashboard totals directly from MySQL.
$service_result = mysqli_query($connection, 'SELECT COUNT(*) AS total FROM services');
$message_result = mysqli_query($connection, 'SELECT COUNT(*) AS total FROM contact_messages');
$service_count = mysqli_fetch_assoc($service_result)['total'] ?? 0;
$message_count = mysqli_fetch_assoc($message_result)['total'] ?? 0;
$admin_username = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Student Freelancing Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard-page">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="dashboard.php"><i class="bi bi-mortarboard-fill me-2" aria-hidden="true"></i>Student Freelancing Hub</a>
            <div class="admin-user"><i class="bi bi-person-circle me-2" aria-hidden="true"></i><?= htmlspecialchars($admin_username) ?></div>
            <nav class="admin-nav" aria-label="Admin navigation">
                <a class="active" href="dashboard.php"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>Dashboard</a>
                <a href="services.php"><i class="bi bi-briefcase" aria-hidden="true"></i>Manage Services</a>
                <a href="messages.php"><i class="bi bi-envelope" aria-hidden="true"></i>Contact Messages</a>
                <a href="../index.php"><i class="bi bi-globe2" aria-hidden="true"></i>View Website</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>Logout</a>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="admin-topbar"><div><p class="eyebrow eyebrow-dark mb-2">Admin area</p><h1>Dashboard</h1></div><a class="btn btn-outline-dark" href="../index.php"><i class="bi bi-box-arrow-up-right me-2" aria-hidden="true"></i>View Website</a></div>
            <p class="admin-welcome">Welcome back, <?= htmlspecialchars($admin_username) ?>. Here is a quick overview of your hub.</p>

            <div class="row g-4 mt-2">
                <div class="col-md-6"><div class="card admin-stat-card h-100"><div class="card-body"><div class="admin-stat-icon services-stat"><i class="bi bi-briefcase" aria-hidden="true"></i></div><p class="admin-stat-label">Total Services</p><strong><?= (int) $service_count ?></strong><a href="services.php">Manage services <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a></div></div></div>
                <div class="col-md-6"><div class="card admin-stat-card h-100"><div class="card-body"><div class="admin-stat-icon messages-stat"><i class="bi bi-chat-left-text" aria-hidden="true"></i></div><p class="admin-stat-label">Total Contact Messages</p><strong><?= (int) $message_count ?></strong><a href="messages.php">View messages <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i></a></div></div></div>
            </div>

            <div class="admin-quick-actions mt-5"><h2>Quick actions</h2><div class="d-flex flex-wrap gap-3"><a class="btn btn-accent" href="add_service.php"><i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Add Service</a><a class="btn btn-outline-dark" href="messages.php"><i class="bi bi-chat-left-text me-2" aria-hidden="true"></i>Check Messages</a></div></div>
        </main>
    </div>
</body>
</html>
