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


$stmt = $conn->prepare("SELECT image FROM listings WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();
$listing = $stmt->get_result()->fetch_assoc();

if (!$listing) {
    header('Location: /pages/my-listings.php');
    exit;
}

$stmt = $conn->prepare("DELETE FROM listings WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();


if ($listing['image']) {
    $path = '/../uploads/' . $listing['image'];
    if (file_exists($path)) {
        unlink($path);
    }
}

header('Location: /pages/my-listings.php?msg=deleted');
exit;