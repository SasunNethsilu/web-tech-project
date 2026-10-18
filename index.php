<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_once 'includes/functions.php';

$page_title = 'Browse';
$extra_css = 'home.css';
$active_nav = 'browse';
$main_class = 'page-wide';         

// ---------- 1. Read search / filter / sort / page from the URL ----------
$q        = trim($_GET['q'] ?? '');
$category = (int)($_GET['category'] ?? 0);
$sort     = $_GET['sort'] ?? 'newest';
$page     = max(1, (int)($_GET['page'] ?? 1));
$per_page = 8;

// ORDER BY cannot use ? placeholders, so only allow these exact options
$sort_options = [
    'newest'     => 'l.created_at DESC',
    'price_asc'  => 'l.price ASC',
    'price_desc' => 'l.price DESC',
];
$order = $sort_options[$sort] ?? $sort_options['newest'];

// ---------- 2. Build the WHERE part (values go in as ? placeholders) ----------
$where  = "l.status = 'approved' AND l.is_sold = 0";
$types  = '';
$params = [];

if ($q !== '') {
    $where   .= " AND (l.title LIKE ? OR l.description LIKE ?)";
    $like     = '%' . $q . '%';
    $types   .= 'ss';
    $params[] = $like;
    $params[] = $like;
}
if ($category > 0) {
    $where   .= " AND l.category_id = ?";
    $types   .= 'i';
    $params[] = $category;
}

// ---------- 3. Count the matches (for pagination) ----------
$stmt = $conn->prepare("SELECT COUNT(*) FROM listings l WHERE $where");
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$total = (int)$stmt->get_result()->fetch_row()[0];

$total_pages = max(1, (int)ceil($total / $per_page));
$page   = min($page, $total_pages);
$offset = ($page - 1) * $per_page;

// ---------- 4. Fetch this page of listings ----------
$sql = "SELECT l.id, l.title, l.price, l.item_condition, l.image, l.created_at,
               c.name AS category_name, u.name AS seller_name
        FROM listings l
        JOIN categories c ON c.id = l.category_id
        JOIN users u ON u.id = l.user_id
        WHERE $where
        ORDER BY $order
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param($types . 'ii', ...array_merge($params, [$per_page, $offset]));
$stmt->execute();
$result = $stmt->get_result();

// ---------- 5. Data for the form ----------
$categories = $conn->query("SELECT id, name FROM categories ORDER BY id")->fetch_all(MYSQLI_ASSOC);

$condition_labels = [
    'new' => 'New', 'like_new' => 'Like New', 'good' => 'Good', 'fair' => 'Fair', 'poor' => 'Poor',
];

$from = $total ? $offset + 1 : 0;
$to   = min($offset + $per_page, $total);

require_once 'includes/header.php';
?>

<!-- ================= HERO + SEARCH ================= -->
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
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input type="text" name="q" value="<?= htmlspecialchars($q) ?>"
                           placeholder="Search textbooks, hostel fridge, calculator...">
                </div>

                <select name="category" aria-label="Category">
                    <option value="0">All Categories</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= $category === (int)$c['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="sort" aria-label="Sort by">
                    <option value="newest"     <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                    <option value="price_asc"  <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                </select>

                <button type="submit" class="btn-primary btn-block">Find Items</button>
            </form>

            <div class="chips">
                <span class="chips-label">Popular:</span>
                <?php foreach (array_slice($categories, 0, 6) as $c): ?>
                    <a href="/?category=<?= (int)$c['id'] ?>"
                       class="chip <?= $category === (int)$c['id'] ? 'active' : '' ?>">
                        <?= htmlspecialchars($c['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ================= LISTINGS ================= -->
<section class="wrap listings-section">
    <div class="section-head">
        <h2>Available Listings</h2>
        <span class="count-pill"><?= $total ?> <?= $total === 1 ? 'listing' : 'listings' ?></span>
    </div>

    <div class="grid">
        <?php if ($total === 0): ?>
            <div class="empty-state">
                <h3>No matching listings found</h3>
                <p>Try a different search term or category.</p>
                <a href="/" class="btn-primary">Clear filters</a>
            </div>
        <?php endif; ?>

        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
                $img = $row['image'] ? '/uploads/' . $row['image'] : '/assets/images/placeholder.svg';
                $cond = $condition_labels[$row['item_condition']] ?? '';
            ?>
            <article class="card">
                <a href="/pages/item.php?id=<?= (int)$row['id'] ?>" class="card-img">
                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                    <?php if ($cond): ?>
                        <span class="cond-badge"><?= htmlspecialchars($cond) ?></span>
                    <?php endif; ?>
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
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                            <?= htmlspecialchars($row['seller_name']) ?>
                        </p>
                        <a href="/pages/item.php?id=<?= (int)$row['id'] ?>" class="btn-primary btn-block">View Details</a>
                    </div>
                </div>
            </article>
        <?php endwhile; ?>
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