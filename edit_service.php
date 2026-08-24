<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/image_helper.php';

$service_id = (int) ($_GET['id'] ?? 0);
$service = null;
$errors = [];

// Fetch the selected service with a prepared statement.
$select_statement = mysqli_prepare($connection, 'SELECT id, title, icon, description, image FROM services WHERE id = ? LIMIT 1');
mysqli_stmt_bind_param($select_statement, 'i', $service_id);
mysqli_stmt_execute($select_statement);
$result = mysqli_stmt_get_result($select_statement);
$service = mysqli_fetch_assoc($result);
mysqli_stmt_close($select_statement);

$form_values = [
    'title' => $service['title'] ?? '',
    'icon' => $service['icon'] ?? '',
    'description' => $service['description'] ?? '',
];
$current_image = $service['image'] ?? null;

if (!$service) {
    $not_found = true;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form_values as $field => $value) {
        $form_values[$field] = trim($_POST[$field] ?? '');
    }

    if ($form_values['title'] === '') {
        $errors[] = 'Please enter a service title.';
    }
    if ($form_values['icon'] === '' || !preg_match('/^bi-[a-z0-9-]+$/', $form_values['icon'])) {
        $errors[] = 'Please enter a valid Bootstrap icon class, for example bi-laptop.';
    }
    if ($form_values['description'] === '') {
        $errors[] = 'Please enter a service description.';
    }

    $new_image = null;
    if (!$errors && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload_error = '';
        $new_image = upload_service_image($_FILES['image'], $upload_error);
        if ($new_image === null) {
            $errors[] = $upload_error;
        }
    }

    if (!$errors) {
        $image_to_save = $new_image ?: $current_image;
        $update_statement = mysqli_prepare($connection, 'UPDATE services SET title = ?, icon = ?, description = ?, image = ? WHERE id = ?');
        if ($update_statement) {
            mysqli_stmt_bind_param($update_statement, 'ssssi', $form_values['title'], $form_values['icon'], $form_values['description'], $image_to_save, $service_id);
            $updated = mysqli_stmt_execute($update_statement);
            mysqli_stmt_close($update_statement);
        } else {
            $updated = false;
        }

        if ($updated) {
            if ($new_image && $current_image) {
                delete_service_image($current_image);
            }
            $_SESSION['success_message'] = 'Service updated successfully.';
            header('Location: services.php');
            exit;
        }

        if ($new_image) {
            delete_service_image($new_image);
        }
        $errors[] = 'The service could not be updated. Please try again.';
    }
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service | Student Freelancing Hub</title>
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
                <a href="dashboard.php"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>Dashboard</a>
                <a class="active" href="services.php"><i class="bi bi-briefcase" aria-hidden="true"></i>Manage Services</a>
                <a href="messages.php"><i class="bi bi-envelope" aria-hidden="true"></i>Contact Messages</a>
                <a href="../index.php"><i class="bi bi-globe2" aria-hidden="true"></i>View Website</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>Logout</a>
            </nav>
        </aside>

        <main class="admin-content">
            <?php if (!empty($not_found)): ?>
                <div class="admin-topbar"><div><p class="eyebrow eyebrow-dark mb-2">Admin area</p><h1>Service Not Found</h1></div><a class="btn btn-outline-dark" href="services.php"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Back to Services</a></div>
                <div class="alert alert-warning mt-4" role="alert"><i class="bi bi-exclamation-circle me-2" aria-hidden="true"></i>The service you are trying to edit does not exist or may have already been deleted.</div>
            <?php else: ?>
                <div class="admin-topbar"><div><p class="eyebrow eyebrow-dark mb-2">Admin area</p><h1>Edit Service</h1></div><a class="btn btn-outline-dark" href="services.php"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Back to Services</a></div>
                <div class="admin-form-card mt-4">
                    <?php if ($errors): ?><div class="alert alert-danger" role="alert"><strong>Please check the form:</strong><ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
                    <form method="post" action="edit_service.php?id=<?= $service_id ?>" enctype="multipart/form-data">
                        <div class="mb-3"><label class="form-label" for="title">Service Title</label><input class="form-control" type="text" id="title" name="title" value="<?= htmlspecialchars($form_values['title']) ?>" required></div>
                        <div class="mb-3"><label class="form-label" for="icon">Bootstrap Icon Class</label><input class="form-control" type="text" id="icon" name="icon" value="<?= htmlspecialchars($form_values['icon']) ?>" placeholder="bi-laptop" pattern="bi-[a-z0-9-]+" required><div class="form-text">Examples: <code>bi-mortarboard</code>, <code>bi-laptop</code>, <code>bi-people</code>, <code>bi-briefcase</code>, <code>bi-person-workspace</code>, <code>bi-graph-up-arrow</code></div></div>
                        <div class="mb-3"><label class="form-label" for="image">Replace Service Image <span class="text-muted fw-normal">(optional)</span></label><?php if ($current_image): ?><div class="current-image-preview mb-2"><img src="<?= SERVICE_UPLOAD_URL . htmlspecialchars($current_image) ?>" alt="Current service image"></div><?php endif; ?><input class="form-control" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"><div class="form-text">Leave empty to keep the current image. JPEG, PNG, or WebP only. Maximum file size: 2 MB.</div></div>
                        <div class="mb-4"><label class="form-label" for="description">Service Description</label><textarea class="form-control" id="description" name="description" rows="6" required><?= htmlspecialchars($form_values['description']) ?></textarea></div>
                        <button class="btn btn-accent" type="submit"><i class="bi bi-check-circle me-2" aria-hidden="true"></i>Update Service</button>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
