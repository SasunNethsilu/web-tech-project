<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';

require_login();

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT l.id, l.title, l.price, l.image, l.status, l.reject_reason, l.is_sold, l.created_at,
            c.name AS category_name
     FROM listings l
     JOIN categories c ON c.id = l.category_id
     WHERE l.user_id = ?
     ORDER BY l.created_at DESC"
);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$total  = $result->num_rows;

$messages = ['deleted' => 'Listing deleted.', 'sold' => 'Listing marked as sold.'];
$notice   = $messages[$_GET['msg'] ?? ''] ?? '';

$page_title = 'My Listings';
$active_nav = 'my-listings';
$extra_css  = 'my-listings.css';
require_once '../includes/header.php';
?>

<div class="page-head">
    <div>
        <h1>My Listings</h1>
        <p class="page-sub"><?php echo $total ?> <?php echo $total === 1 ? 'listing' : 'listings' ?></p>
    </div>
    <a href="/pages/create.php" class="btn-primary">Post New Item</a>
</div>

<?php if ($notice){ ?>
    <div class="notice-success"><?= htmlspecialchars($notice) ?></div>
<?php } ?>

<?php if ($total === 0){ ?>

    <div class="empty-box">
        <h2>You haven't posted anything yet</h2>
        <p>Got something you no longer need? List it and let other students find it.</p>
        <a href="/pages/create.php" class="btn-primary">Post your first item</a>
    </div>

<?php } else { ?>

    <div class="table-wrap">
        <table class="listing-table">
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Posted</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()){ ?>
                    <?php
                        $img = $row['image'] ? '/uploads/' . $row['image'] : '/assets/images/placeholder.svg';

                        if ($row['is_sold']) {
                            $badge_text = 'Sold';     
                            $badge_class = 'badge-sold';
                        } elseif ($row['status'] === 'approved') {
                            $badge_text = 'Live';     
                            $badge_class = 'badge-live';
                        } elseif ($row['status'] === 'pending') {
                            $badge_text = 'Pending';  
                            $badge_class = 'badge-pending';
                        } else {
                            $badge_text = 'Rejected'; 
                            $badge_class = 'badge-rejected';
                        }
                    ?>
                    <tr>
                        <td>
                            <div class="item-cell">
                                <img src="<?php echo htmlspecialchars($img) ?>" alt="" class="thumb">
                                <a href="/pages/item.php?id=<?= (int)$row['id'] ?>" class="item-name">
                                    <?php echo htmlspecialchars($row['title']) ?>
                                </a>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($row['category_name']) ?></td>
                        <td class="price-cell">Rs. <?php echo number_format($row['price']) ?></td>
                        <td><?php echo time_ago($row['created_at']) ?></td>
                        <td>
                            <span class="badge <?php echo $badge_class ?>"><?php echo $badge_text ?></span>
                            <?php if ($badge_class === 'badge-rejected' && $row['reject_reason']){ ?>
                                <p class="reject-reason"><?= htmlspecialchars($row['reject_reason']) ?></p>
                            <?php } ?>
                        </td>
                        <td>
                            <div class="row-actions">
                                <a href="/pages/edit.php?id=<?php echo (int)$row['id'] ?>" class="btn-small">Edit</a>

                                <?php if (!$row['is_sold']){ ?>
                                    <form method="post" action="/pages/mark-sold.php"
                                          onsubmit="return confirmAction('Mark this listing as sold?')">
                                        <input type="hidden" name="id" value="<?php echo (int)$row['id'] ?>">
                                        <button type="submit" class="btn-small">Mark Sold</button>
                                    </form>
                                <?php } ?>

                                <form method="post" action="/pages/delete.php"
                                      onsubmit="return confirmAction('Delete this listing? This cannot be undone.')">
                                    <input type="hidden" name="id" value="<?php echo (int)$row['id'] ?>">
                                    <button type="submit" class="btn-small btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
        </table>
    </div>

<?php } ?>

<?php require_once '../includes/footer.php'; ?>