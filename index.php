<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Browse';
$extra_css = 'home.css';
$active_nav = 'browse';
$main_class = 'page-wide';         

// Reading the URL values
$q        = trim($_GET['q'] ?? '');
$category = (int)($_GET['category'] ?? 0);
$sort     = $_GET['sort'] ?? 'newest';
$page     = max(1, (int)($_GET['page'] ?? 1));
$per_page = 8;

// Sort options in the main search
$sort_options = [
    'newest'     => 'l.created_at DESC',
    'price_asc'  => 'l.price ASC',
    'price_desc' => 'l.price DESC',
];
$order = $sort_options[$sort] ?? $sort_options['newest'];

$search = '%' . $q . '%';

// Counting how many results we get
$count_sql = "SELECT COUNT(*) AS total FROM listings l 
                        WHERE l.status = 'approved' 
                        AND l.is_sold = 0
                        AND (l.title LIKE ? OR l.description LIKE ?)
                        AND (? = 0 OR l.category_id = ?)";

$stmt = $conn->prepare($count_sql);
$stmt->bind_param("ssii", $search, $search, $category, $category);
$stmt->execute();
$count_result = $stmt->get_result();
$row = $count_result->fetch_assoc();

$total = (int)$row['total'];


$total_pages = max(1, (int)ceil($total / $per_page));
$page   = min($page, $total_pages);
$offset = ($page - 1) * $per_page;

// Fetching the listings
$sql = "SELECT l.id, l.title, l.price, l.item_condition, l.image, l.created_at,
               c.name AS category_name, u.name AS seller_name
        FROM listings l
        JOIN categories c ON c.id = l.category_id
        JOIN users u ON u.id = l.user_id
        WHERE l.status = 'approved' 
        AND l.is_sold = 0
        AND (l.title LIKE ? OR l.description LIKE ?)
        AND (? = 0 OR l.category_id = ?) 
        ORDER BY $order
        LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssiiii", $search, $search, $category, $category, $per_page, $offset);
$stmt->execute();
$listings = $stmt->get_result();

// Data for the form
$categories = $conn->query("SELECT id, name FROM categories ORDER BY id")->fetch_all(MYSQLI_ASSOC);



$condition_labels = [
    'new' => 'New', 'like_new' => 'Like New', 'good' => 'Good', 'fair' => 'Fair', 'poor' => 'Poor',
];

$from = $total ? $offset + 1 : 0;
$to   = min($offset + $per_page, $total);

require_once 'includes/header.php';
?>

<!-- Hero and Search section -->
<section class="hero">
    <div class="wrap">
        <div class="hero-text">
            <span class="hero-badge"><img src="/assets/images/secure.svg" width="15px">Secure</span>
            <h1>Buy &amp; Sell on Campus with Zero Fees.</h1>
            <p>
                Safe peer-to-peer student trade. Pick up textbooks, dorm essentials,
                lab gear and tech directly from fellow classmates.
            </p>
        </div>

        <div class="search-panel">
            <form action="/" method="GET" class="search-form">
                <div class="search-input">
                    <img src="/assets/images/search_icon.svg" width="18px">
                    <input type="text" name="q" value="<?php echo htmlspecialchars($q) ?>"
                           placeholder="Search textbooks, hostel fridge, calculator...">
                </div>

                <select name="category" aria-label="Category">
                    <option value="0">All Categories</option>
                    <?php foreach ($categories as $c){ ?>
                        <option value="<?php echo (int)$c['id'] ?>" <?php echo $category === (int)$c['id'] ? 'selected' : '' ?>>
                            <?php echo htmlspecialchars($c['name']) ?>
                        </option>
                    <?php } ?>
                </select>

                <select name="sort" aria-label="Sort by">
                    <option value="newest"     <?php echo $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                    <option value="price_asc"  <?php echo $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?php echo $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                </select>

                <button type="submit" class="btn-primary btn-block">Find Items</button>
            </form>

        </div>
    </div>
</section>

<!-- Listings section -->
<section class="wrap listings-section">
    <div class="section-head">
        <h2>Available Listings</h2>
        <span class="count-pill"><?php echo $total ?> <?php echo $total === 1 ? 'listing' : 'listings' ?></span>
    </div>

    <div class="grid">
        <?php if ($total === 0){ ?>
            <div class="empty-state">
                <h3>No matching listings found</h3>
                <p>Try a different search term or category.</p>
                <a href="/" class="btn-primary">Clear filters</a>
            </div>
        <?php } ?>

        <?php while ($row = $listings->fetch_assoc()){ ?>
            <?php
                $img = $row['image'] ? '/uploads/' . $row['image'] : '/assets/images/placeholder.svg';
                $cond = $condition_labels[$row['item_condition']] ?? '';
            ?>
            <article class="card">
                <a href="/pages/item.php?id=<?php echo (int)$row['id'] ?>" class="card-img">
                    <img src="<?php echo htmlspecialchars($img) ?>" alt="<?php echo htmlspecialchars($row['title']) ?>">
                    <?php if ($cond){ ?>
                        <span class="<?php echo ($cond === 'New' || $cond === 'Like New' || $cond === 'Good') ? 'cond-badge green':'cond-badge yellow' ?>"><?php echo htmlspecialchars($cond) ?></span>
                    <?php } ?>
                </a>

                <div class="card-body">
                    <div>
                        <div class="card-meta">
                            <span><?= htmlspecialchars($row['category_name']) ?></span>
                            <span><?= time_ago($row['created_at']) ?></span>
                        </div>
                        <h3 class="card-title"><?= htmlspecialchars($row['title']) ?></h3>
                        <p class="card-price">Rs. <?= number_format($row['price']) ?></p>
                    </div>

                    <div>
                        <p class="card-seller">
                            <img src="/assets/images/person_icon.svg" width="17px">
                            <?= htmlspecialchars($row['seller_name']) ?>
                        </p>
                        <a href="/pages/item.php?id=<?= (int)$row['id'] ?>" class="btn-primary btn-block">View Details</a>
                    </div>
                </div>
            </article>
        <?php } ?>
    </div>

    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <p class="pagination-text">
                Showing <strong><?= $from ?> - <?= $to ?></strong> of <strong><?= $total ?></strong> listings
            </p>
            <nav class="pager" aria-label="Pagination">
                <?php if ($page > 1): ?>
                    <a href="<?= htmlspecialchars(page_url($page - 1)) ?>">Previous</a>
                <?php else: ?>
                    <span class="disabled">Previous</span>
                <?php endif; ?>

                <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                    <?php if ($p === $page): ?>
                        <span class="current"><?= $p ?></span>
                    <?php else: ?>
                        <a href="<?= htmlspecialchars(page_url($p)) ?>"><?= $p ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="<?= htmlspecialchars(page_url($page + 1)) ?>">Next</a>
                <?php else: ?>
                    <span class="disabled">Next</span>
                <?php endif; ?>
            </nav>
        </div>
    <?php endif; ?>

    <div class="notice">
        <div>
            <h4>Campus Safety First</h4>
            <p>
                Meet in public campus areas like the student union or library. Check the item
                in person before paying, and never send money in advance.
            </p>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>