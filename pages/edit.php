<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

require_login();

$id      = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];


$stmt = $conn->prepare("SELECT * FROM listings WHERE id = ? AND user_id = ?");
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();
$listing = $stmt->get_result()->fetch_assoc();

if (!$listing) {
    header('Location: /pages/my-listings.php');
    exit;
}


$categories = $conn->query("SELECT id, name FROM categories ORDER BY id")->fetch_all(MYSQLI_ASSOC);

$conditions = [
    'new' => 'New', 'like_new' => 'Like New', 'good' => 'Good', 'fair' => 'Fair', 'poor' => 'Poor',
];


$error       = '';
$title       = $listing['title'];
$description = $listing['description'];
$price       = (float)$listing['price'];
$category_id = (int)$listing['category_id'];
$condition   = $listing['item_condition'];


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
            $error = 'Only JPG, PNG or WebP photos are allowed.';
        }
    }

    $new_image = $listing['image']; 
    if ($error === '' && $has_image) {
        $new_image = time() . '_' . basename($_FILES['image']['name']);

        if (!move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $new_image)) {
            $error = 'The photo could not be saved.';
        }
    }

    if ($error === '') {
        $stmt = $conn->prepare(
            "UPDATE listings
             SET category_id = ?, title = ?, description = ?, price = ?, item_condition = ?, image = ?
             WHERE id = ? AND user_id = ?"
        );
        $stmt->bind_param('issdssii', $category_id, $title, $description, $price, $condition, $new_image, $id, $user_id);
        $stmt->execute();

        if ($has_image && !empty($listing['image'])) {
            $old_path = '../uploads/' . basename($listing['image']);
            if (file_exists($old_path)) {
                unlink($old_path);
            }
        }

        header('Location: /pages/item.php?id=' . $id);
        exit;
    }
}

$current_img = $listing['image'] ? '/uploads/' . $listing['image'] : '';

$form_heading  = 'Edit Listing';
$form_subtitle = 'Update the details below and save your changes.';
$submit_label  = 'Save Changes';
$cancel_url    = '/pages/my-listings.php';

$page_title = 'Edit Listing';
$active_nav = 'my-listings';
$extra_css  = 'listing-form.css';

require_once '../includes/header.php';
require_once '../includes/listing-form.php';
require_once '../includes/footer.php';
?>