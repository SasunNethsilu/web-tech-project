<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';


$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT l.*, c.name AS category_name, u.name AS seller_name, u.phone AS seller_phone
     FROM listings l
     JOIN categories c ON c.id = l.category_id
     JOIN users u ON u.id = l.user_id
     WHERE l.id = ?"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

$logged_in = isset($_SESSION['user_id']);
$is_owner  = $item && $logged_in && (int)$_SESSION['user_id'] === (int)$item['user_id'];


if (!$item) {
    http_response_code(404);
    $item = null;
}


$condition_labels = [
    'new' => 'New', 'like_new' => 'Like New', 'good' => 'Good', 'fair' => 'Fair', 'poor' => 'Poor',
];

if ($item) {
    $img  = $item['image'] ? '/uploads/' . $item['image'] : '/assets/images/placeholder.svg';
    $cond = $condition_labels[$item['item_condition']] ?? '';

    // converting 077 number into 9477 for whatsapp
    $phone = trim($item['seller_phone']);
    if(strpos($phone, '0') === 0){
        $wa_number = '94' . substr($phone, 1);
    } else {
        $wa_number = $phone;
    }

    $wa_text = urlencode('Hi, I saw your listing about a ' . $item['title'] . 'on Campus Marketplace. Is this still available?');
}

$page_title = $item ? $item['title'] : 'Listing not found';
$active_nav = 'browse';
$extra_css  = 'item.css';

require_once '../includes/header.php';
?>

<a href="/" class="back-link">&larr; Back to listings</a>

<?php if (!$item){ ?>

    <div class="item-missing">
        <h1>Listing not found</h1>
        <p>This listing may have been removed, or the link is wrong.</p>
        <a href="/" class="btn-primary">Browse listings</a>
    </div>

<?php } else { ?>

    <div class="item-layout">

        <!-- Photo -->
        <div class="item-image">
            <img src="<?php echo htmlspecialchars($img) ?>" alt="<?php echo htmlspecialchars($item['title']) ?>">
        </div>

        <!-- Details -->
        <div class="item-info">
            <div class="item-tags">
                <span class="tag"><?php echo htmlspecialchars($item['category_name']) ?></span>
                <?php if ($cond){ ?>
                    <span class="tag tag-condition"><?php echo htmlspecialchars($cond) ?></span>
                <?php } ?>
                <?php if ($item['is_sold']){ ?>
                    <span class="tag tag-sold">Sold</span>
                <?php } elseif ($item['status'] !== 'approved'){ ?>
                    <span class="tag tag-pending"><?php echo htmlspecialchars($item['status']) ?></span>
                <?php } ?>
            </div>

            <h1 class="item-title"><?php echo htmlspecialchars($item['title']) ?></h1>
            <p class="item-price">Rs. <?php echo number_format($item['price']) ?></p>
            <p class="item-posted">
                Posted <?php echo time_ago($item['created_at']) ?>
                &middot; <?php echo date('M j, Y', strtotime($item['created_at'])) ?>
            </p>

            <h2 class="item-section">Description</h2>
            <p class="item-description"><?php echo nl2br(htmlspecialchars($item['description'])) ?></p>

            <!-- Seller -->
            <div class="seller-card">
                <span class="seller-avatar"><?php echo htmlspecialchars(strtoupper($item['seller_name'][0])) ?></span>
                <div>
                    <p class="seller-name"><?php echo htmlspecialchars($item['seller_name']) ?></p>
                    <p class="seller-label">Seller</p>
                </div>
            </div>

            <!-- Contact area -->
            <div class="contact">
                <?php if ($item['is_sold']){ ?>

                    <p class="contact-note">This item has been sold.</p>

                <?php } elseif ($is_owner){ ?>

                    <p class="contact-note">This is your listing.</p>
                    <a href="/pages/edit.php?id=<?php echo (int)$item['id'] ?>" class="btn-outline btn-block">Edit listing</a>

                <?php } elseif ($logged_in){ ?>

                    <a href="tel:<?php echo htmlspecialchars($digits) ?>" class="btn-primary btn-block">
                        Call <?php echo htmlspecialchars($item['seller_phone']) ?>
                    </a>
                    <a href="https://wa.me/<?php echo htmlspecialchars($wa_number) ?>?text=<?php echo $wa_text ?>"
                       class="btn-outline btn-block" target="_blank" rel="noopener">
                        Message on WhatsApp
                    </a>
                    <p class="contact-note">Payment and pickup are arranged directly with the seller.</p>

                <?php } else{ ?>

                    <p class="contact-note">Log in to see the seller's contact details.</p>
                    <a href="/pages/login.php" class="btn-primary btn-block">Log in</a>

                <?php } ?>
            </div>
        </div>

    </div>

<?php } ?>

<?php require_once '../includes/footer.php'; ?>