<?php

require_once '../includes/auth.php';
require_once '../config/db.php';

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /pages/my-listings.php');
    exit;
}

$id      = (int)($_POST['id'] ?? 0);
$user_id = $_SESSION['user_id'];


$stmt = $conn->prepare("UPDATE listings SET is_sold = 1 WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    header('Location: /pages/my-listings.php?msg=sold');
} else {
    header('Location: /pages/my-listings.php');
}
exit;