<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

// ---------- 1. Load the listing ----------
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

// Only approved listings are public. Owners can still open their own.
if (!$item || ($item['status'] !== 'approved' && !$is_owner)) {
    http_response_code(404);
    $item = null;
}

// ---------- 2. Prepare what the page needs ----------
$condition_labels = [
    'new' => 'New', 'like_new' => 'Like New', 'good' => 'Good', 'fair' => 'Fair', 'poor' => 'Poor',
];

if ($item) {
    $img  = $item['image'] ? '/uploads/' . $item['image'] : '/assets/images/placeholder.svg';
    $cond = $condition_labels[$item['item_condition']] ?? '';

    // WhatsApp wants the number in international format: 0771234567 -> 94771234567
    $digits    = preg_replace('/\D/', '', $item['seller_phone']);
    $wa_number = (strpos($digits, '0') === 0) ? '94' . substr($digits, 1) : $digits;
    $wa_text   = rawurlencode('Hi, I saw your listing "' . $item['title'] . '" on Campus Marketplace. Is it still available?');
}

$page_title = $item ? $item['title'] : 'Listing not found';
$active_nav = 'browse';
$extra_css  = 'item.css';

require_once '../includes/header.php';
?>

<a href="/" class="back-link">&larr; Back to listings</a>

<?php if (!$item): ?>

    <div class="item-missing">
        <h1>Listing not found</h1>
        <p>This listing may have been removed, or the link is wrong.</p>
        <a href="/" class="btn-primary">Browse listings</a>
    </div>

<?php else: ?>

    <div class="item-layout">

        <!-- Photo -->
        <div class="item-image">
            <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
        </div>

        <!-- Details -->
        <div class="item-info">
            <div class="item-tags">
                <span class="tag"><?= htmlspecialchars($item['category_name']) ?></span>
                <?php if ($cond): ?>
                    <span class="tag tag-condition"><?= htmlspecialchars($cond) ?></span>
                <?php endif; ?>
                <?php if ($item['is_sold']): ?>
                    <span class="tag tag-sold">Sold</span>
                <?php elseif ($item['status'] !== 'approved'): ?>
                    <span class="tag tag-pending"><?= htmlspecialchars(ucfirst($item['status'])) ?></span>
                <?php endif; ?>
            </div>

            <h1 class="item-title"><?= htmlspecialchars($item['title']) ?></h1>
            <p class="item-price">Rs. <?= number_format($item['price']) ?></p>
            <p class="item-posted">
                Posted <?= time_ago($item['created_at']) ?>
                &middot; <?= date('M j, Y', strtotime($item['created_at'])) ?>
            </p>

            <h2 class="item-section">Description</h2>
            <p class="item-description"><?= nl2br(htmlspecialchars($item['description'])) ?></p>

            <!-- Seller -->
            <div class="seller-card">
                <span class="seller-avatar"><?= htmlspecialchars(strtoupper(substr($item['seller_name'], 0, 1))) ?></span>
                <div>
                    <p class="seller-name"><?= htmlspecialchars($item['seller_name']) ?></p>
                    <p class="seller-label">Seller</p>
                </div>
            </div>

            <!-- Contact area: depends on who is looking and the item's state -->
            <div class="contact">
                <?php if ($item['is_sold']): ?>

                    <p class="contact-note">This item has been sold.</p>

                <?php elseif ($is_owner): ?>

                    <p class="contact-note">This is your listing.</p>
                    <a href="/pages/edit.php?id=<?= (int)$item['id'] ?>" class="btn-outline btn-block">Edit listing</a>

                <?php elseif ($logged_in): ?>

                    <a href="tel:<?= htmlspecialchars($digits) ?>" class="btn-primary btn-block">
                        Call <?= htmlspecialchars($item['seller_phone']) ?>
                    </a>
                    <a href="https://wa.me/<?= htmlspecialchars($wa_number) ?>?text=<?= $wa_text ?>"
                       class="btn-outline btn-block" target="_blank" rel="noopener">
                        Message on WhatsApp
                    </a>
                    <p class="contact-note">Payment and pickup are arranged directly with the seller.</p>

                <?php else: ?>

                    <p class="contact-note">Log in to see the seller's contact details.</p>
                    <a href="/pages/login.php" class="btn-primary btn-block">Log in</a>

                <?php endif; ?>
            </div>
        </div>

    </div>

<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>