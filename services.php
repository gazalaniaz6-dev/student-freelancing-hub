<?php
session_start();

// Only logged-in admins can manage services.
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../db.php';
$services = mysqli_query($connection, 'SELECT id, icon, title, description, image, created_at FROM services ORDER BY id DESC');
$admin_username = $_SESSION['admin_username'] ?? 'Admin';
$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services | Student Freelancing Hub</title>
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
                <a class="active" href="services.php"><i class="bi bi-briefcase" aria-hidden="true"></i>Manage Services</a>
                <a href="messages.php"><i class="bi bi-envelope" aria-hidden="true"></i>Contact Messages</a>
                <a href="../index.php"><i class="bi bi-globe2" aria-hidden="true"></i>View Website</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>Logout</a>
            </nav>
        </aside>

        <main class="admin-content">
            <div class="admin-topbar"><div><p class="eyebrow eyebrow-dark mb-2">Admin area</p><h1>Manage Services</h1></div><a class="btn btn-accent" href="add_service.php"><i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Add New Service</a></div>
            <p class="admin-welcome">Create and maintain the services shown on your public website.</p>
            <?php if ($success_message): ?><div class="alert alert-success mt-4" role="alert"><i class="bi bi-check-circle me-2" aria-hidden="true"></i><?= htmlspecialchars($success_message) ?></div><?php endif; ?>
            <?php if ($error_message): ?><div class="alert alert-danger mt-4" role="alert"><i class="bi bi-exclamation-circle me-2" aria-hidden="true"></i><?= htmlspecialchars($error_message) ?></div><?php endif; ?>

            <div class="admin-table-card mt-4">
                <div class="table-responsive">
                    <table class="table admin-services-table align-middle mb-0">
                        <thead><tr><th scope="col">ID</th><th scope="col">Icon</th><th scope="col">Title</th><th scope="col">Description</th><th scope="col">Created Date</th><th scope="col" class="text-end">Actions</th></tr></thead>
                        <tbody>
                            <?php if ($services && mysqli_num_rows($services) > 0): ?>
                                <?php while ($service = mysqli_fetch_assoc($services)): ?>
                                    <?php $icon = trim($service['icon'] ?? '') ?: 'bi-stars'; ?>
                                    <tr>
                                        <td><?= (int) $service['id'] ?></td>
                                        <td><?php if (!empty($service['image'])): ?><img class="service-thumbnail" src="../assets/images/uploads/<?= htmlspecialchars($service['image']) ?>" alt="<?= htmlspecialchars($service['title']) ?> image"><?php else: ?><span class="table-icon"><i class="bi <?= htmlspecialchars($icon) ?>" aria-hidden="true"></i></span><?php endif; ?></td>
                                        <td class="fw-semibold service-title-cell"><?= htmlspecialchars($service['title']) ?></td>
                                        <td class="service-description-cell"><?= htmlspecialchars($service['description']) ?></td>
                                        <td><?= htmlspecialchars(date('M j, Y', strtotime($service['created_at']))) ?></td>
                                        <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary me-1" href="edit_service.php?id=<?= (int) $service['id'] ?>"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit</a><a class="btn btn-sm btn-outline-danger" href="delete_service.php?id=<?= (int) $service['id'] ?>" data-confirm-delete="Are you sure you want to delete this service?"><i class="bi bi-trash me-1" aria-hidden="true"></i>Delete</a></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td class="empty-table-message" colspan="6"><i class="bi bi-briefcase me-2" aria-hidden="true"></i>No services have been added yet. Click “Add New Service” to create the first one.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
