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


    if ($title === '' || $description === '' || $price === '') {
        $error = 'Please fill in the title, price and description.';
    } elseif (strlen($title) > 150) {
        $error = 'The title is too long (150 characters maximum).';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Please enter a valid price.';
    } elseif (!$category_ok) {
        $error = 'Please choose a category.';
    } elseif (!isset($conditions[$condition])) {
        $error = 'Please choose the condition of the item.';
    }

    $image_name = null;
    $has_image = isset($_FILES['image']) && !empty($_FILES['image']['name']);

    if ($error === '' && $has_image){
        $file_name = $_FILES['image']['name'];
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_size = $_FILES['image']['size'];
        $file_err = $_FILES['image']['error'];

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if ($file_err !== 0){
            $error = 'An error occured during file upload.';
        } elseif (!in_array($file_extension, $allowed)) {
            $error = 'Only JPG, JPEG, PNG or WebP files are allowed.';
        } elseif ($file_size > 2 * 1024 * 1024) {
            $error = 'File size exceeds the 2 MB limit.';
        } else {
            
            $image_name = time() . '_' . $file_name;
            $target = '../uploads/' . $image_name;

            if (!move_uploaded_file($file_tmp, $target)) {
                $error = 'Failed to save the uploaded image.';
            }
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
$extra_css  = 'post-listing.css';
require_once '../includes/header.php';
?>

<div class="listing-form-card">
    <h1>Post an Item</h1>
    <p class="form-subtitle">Fill in the details below. Buyers will contact you directly by phone.</p>

    <?php if ($error){ ?>
        <div class="form-error"><?php echo htmlspecialchars($error) ?></div>
    <?php } ?>

    <form method="post" enctype="multipart/form-data" class="listing-form" onsubmit="return validateListing()">

        <!-- Title -->
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="150"
                   placeholder="e.g. Database Systems textbook"
                   value="<?php echo htmlspecialchars($title) ?>" required>
        </div>

        <!-- Category + condition -->
        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Choose a category</option>
                    <?php foreach ($categories as $c){ ?>
                        <option value="<?php echo (int)$c['id'] ?>" <?php echo $category_id === (int)$c['id'] ? 'selected' : '' ?>>
                            <?php echo htmlspecialchars($c['name']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label for="condition">Condition</label>
                <select id="condition" name="condition" required>
                    <?php foreach ($conditions as $key => $label){ ?>
                        <option value="<?php echo htmlspecialchars($key) ?>" <?php echo $condition === $key ? 'selected' : '' ?>>
                            <?php echo htmlspecialchars($label) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <!-- Price -->
        <div class="form-group">
            <label for="price">Price</label>
            <div class="price-wrapper">
                <span class="price-prefix">Rs.</span>
                <input type="number" id="price" name="price" min="0.01" step="0.01"
                       placeholder="e.g. 3500" value="<?php echo htmlspecialchars($price) ?>" required>
            </div>
        </div>

        <!-- Description -->
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5"
                      placeholder="Describe the item: what it is, how old it is, any damage, where you can meet..."
                      required><?php echo htmlspecialchars($description) ?></textarea>
        </div>

        <!-- Photo -->
        <div class="form-group">
            <label for="image">Photo <span class="optional">(optional)</span></label>
            <div class="upload-box">
                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                <p class="field-hint">JPG, PNG or WebP, up to 2 MB.</p>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Post Listing</button>
            <a href="/" class="btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>