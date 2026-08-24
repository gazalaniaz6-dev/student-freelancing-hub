<?php
session_start();

if (empty($_SESSION['admin_logged_in'])) {
	header('Location: login.php');
	exit;
}

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/image_helper.php';

// Accept only a positive numeric service ID from the URL.
$service_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
	'options' => ['min_range' => 1],
]);

if ($service_id === false || $service_id === null) {
	$_SESSION['error_message'] = 'The service ID is invalid.';
	header('Location: services.php');
	exit;
}

// Get the image filename before deleting the service row.
$find_statement = mysqli_prepare($connection, 'SELECT image FROM services WHERE id = ? LIMIT 1');
if (!$find_statement) {
	$_SESSION['error_message'] = 'The service could not be deleted. Please try again.';
	header('Location: services.php');
	exit;
}

mysqli_stmt_bind_param($find_statement, 'i', $service_id);
mysqli_stmt_execute($find_statement);
$find_result = mysqli_stmt_get_result($find_statement);
$service = mysqli_fetch_assoc($find_result);
mysqli_stmt_close($find_statement);

if (!$service) {
	$_SESSION['error_message'] = 'The selected service was not found.';
	header('Location: services.php');
	exit;
}

// Use a prepared statement so the ID is safely handled by MySQLi.
$statement = mysqli_prepare($connection, 'DELETE FROM services WHERE id = ?');
if (!$statement) {
	$_SESSION['error_message'] = 'The service could not be deleted. Please try again.';
	header('Location: services.php');
	exit;
}

mysqli_stmt_bind_param($statement, 'i', $service_id);
$deleted = mysqli_stmt_execute($statement);
$deleted_rows = mysqli_stmt_affected_rows($statement);
mysqli_stmt_close($statement);

if (!$deleted) {
	$_SESSION['error_message'] = 'The service could not be deleted. Please try again.';
} elseif ($deleted_rows === 0) {
	$_SESSION['error_message'] = 'The selected service was not found.';
} else {
	delete_service_image($service['image'] ?? null);
	$_SESSION['success_message'] = 'Service deleted successfully.';
}

header('Location: services.php');
exit;
