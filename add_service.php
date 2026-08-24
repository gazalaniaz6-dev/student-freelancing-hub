<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/image_helper.php';

$form_values = ['title' => '', 'icon' => '', 'description' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

    $image_filename = null;
    if (!$errors && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $image_filename = upload_service_image($_FILES['image'], $upload_error);
        if ($image_filename === null) {
            $errors[] = $upload_error;
        }
    }

    if (!$errors) {
        $statement = mysqli_prepare($connection, 'INSERT INTO services (title, description, icon, image) VALUES (?, ?, ?, ?)');
        if ($statement) {
            mysqli_stmt_bind_param($statement, 'ssss', $form_values['title'], $form_values['description'], $form_values['icon'], $image_filename);
            $saved = mysqli_stmt_execute($statement);
            mysqli_stmt_close($statement);

            if ($saved) {
                $_SESSION['success_message'] = 'Service added successfully.';
                header('Location: services.php');
                exit;
            }
        }

        if ($image_filename) {
            delete_service_image($image_filename);
        }
        $errors[] = 'The service could not be saved. Please try again.';
    }
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Service | Student Freelancing Hub</title>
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
            <div class="admin-topbar"><div><p class="eyebrow eyebrow-dark mb-2">Admin area</p><h1>Add New Service</h1></div><a class="btn btn-outline-dark" href="services.php"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Back to Services</a></div>
            <div class="admin-form-card mt-4">
                <?php if ($errors): ?><div class="alert alert-danger" role="alert"><strong>Please check the form:</strong><ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3"><label class="form-label" for="title">Service Title</label><input class="form-control" type="text" id="title" name="title" value="<?= htmlspecialchars($form_values['title']) ?>" required></div>
                    <div class="mb-3"><label class="form-label" for="icon">Bootstrap Icon Class</label><input class="form-control" type="text" id="icon" name="icon" value="<?= htmlspecialchars($form_values['icon']) ?>" placeholder="bi-laptop" pattern="bi-[a-z0-9-]+" required><div class="form-text">Enter the class name only, starting with <code>bi-</code>.</div></div>
                    <div class="icon-examples mb-4"><strong>Examples:</strong> <code>bi-mortarboard</code> <code>bi-laptop</code> <code>bi-people</code> <code>bi-briefcase</code> <code>bi-person-workspace</code> <code>bi-graph-up-arrow</code></div>
                    <div class="mb-3"><label class="form-label" for="image">Service Image <span class="text-muted fw-normal">(optional)</span></label><input class="form-control" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"><div class="form-text">JPEG, PNG, or WebP only. Maximum file size: 2 MB.</div></div>
                    <div class="mb-4"><label class="form-label" for="description">Service Description</label><textarea class="form-control" id="description" name="description" rows="6" required><?= htmlspecialchars($form_values['description']) ?></textarea></div>
                    <button class="btn btn-accent" type="submit"><i class="bi bi-check-circle me-2" aria-hidden="true"></i>Save Service</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
