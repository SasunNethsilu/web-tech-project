<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

require_login();  

$categories = $conn->query("SELECT id, name FROM categories ORDER BY id")->fetch_all(MYSQLI_ASSOC);

$conditions = [
    'new' => 'New', 'like_new' => 'Like New', 'good' => 'Good', 'fair' => 'Fair', 'poor' => 'Poor',
];

$error       = '';
$title       = '';
$description = '';
$price       = '';
$category_id = 0;
$condition   = 'good';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = trim($_POST['price'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $condition   = $_POST['condition'] ?? '';

    $category_ok = false;
    foreach ($categories as $c) {
        if ((int)$c['id'] === $category_id) {
            $category_ok = true;
        }
    }

    $has_image = isset($_FILES['image']) && $_FILES['image']['error'] === 0;

    if ($title === '' || $description === '' || $price === '') {
        $error = 'Please fill in the title, price and description.';
    } elseif (strlen($title) > 150) {
        $error = 'The title is too long (150 characters maximum).';
    } elseif (!is_numeric($price) || $price <= 0 || $price > 99999999) {
        $error = 'Please enter a valid price.';
    } elseif (!$category_ok) {
        $error = 'Please choose a category.';
    } elseif (!isset($conditions[$condition])) {
        $error = 'Please choose the condition of the item.';
    } elseif ($has_image) {
        $file = $_FILES['image'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if ($file['size'] > 2 * 1024 * 1024) {
            $error = 'The photo is too large (2 MB maximum).';
        } elseif (!in_array($ext, $allowed)) {
            $error = 'Only JPG, JPEG, PNG or WebP files are allowed.';
        }
    }

    $image_name = null;
    if ($error === '' && $has_image) {
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        $target = '../uploads/' . $image_name;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $error = 'Failed to save the uploaded image.';
        }
    }

    if ($error === '') {
        $user_id = $_SESSION['user_id'];

        $stmt = $conn->prepare(
            "INSERT INTO listings (user_id, category_id, title, description, price, item_condition, image)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('iissdss', $user_id, $category_id, $title, $description, $price, $condition, $image_name);
        $stmt->execute();

        header('Location: /pages/item.php?id=' . $conn->insert_id);
        exit;
    }
}

$page_title = 'Post Item';
$active_nav = 'post';
$extra_css  = 'listing-form.css';

$form_heading  = 'Post an Item';
$form_subtitle = 'Fill in the details below. Buyers will contact you directly by phone.';
$submit_label  = 'Post Listing';
$cancel_url    = '/';

require_once '../includes/header.php';
require_once '../includes/listing-form.php';
require_once '../includes/footer.php';
?>