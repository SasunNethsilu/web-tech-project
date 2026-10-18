<?php
// includes/header.php
// Require includes/auth.php BEFORE this file (it starts the session).
//
// Optional variables a page can set before including this file:
//   $page_title : text for the browser tab, e.g. 'Browse'
//   $active_nav : 'browse' | 'my-listings' | 'admin'  (underlines that nav link)
//   $main_class : defaults to 'container'; the homepage uses 'page-wide' for a full-width hero

$page_title = isset($page_title) ? $page_title . ' | Campus Marketplace' : 'Campus Marketplace';
$active_nav = $active_nav ?? '';
$logged_in  = isset($_SESSION['user_id']);
$is_admin   = $logged_in && ($_SESSION['role'] ?? '') === 'admin';
$initial    = strtoupper(substr($_SESSION['name'] ?? 'U', 0, 1));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/header.css">
    <link rel="stylesheet" href="/assets/css/footer.css">
    <?php foreach((array)($extra_css ?? []) as $css_file){ ?>
        <link rel="stylesheet" href="/assets/css/<?php echo $css_file ?>">
    <?php } ?>
</head>
<body>

<header class="site-header">
    <nav class="navbar">

        <!-- Logo -->
        <a href="/" class="logo">
            <img src="/assets/images/school_logo.svg" class="school-logo">
            <span>Campus <span class="accent">Marketplace</span></span>
        </a>

        <!-- Main links -->
        <ul class="nav-links">
            <li><a href="/" class="<?php echo $active_nav === 'browse' ? 'active' : '' ?>">Browse</a></li>
            <li><a href="/pages/create.php" class="<?php echo $active_nav === 'post' ? 'active' : '' ?>">Post Item</a></li>
            

            <?php if ($logged_in){ ?>
                <li><a href="/pages/my-listings.php" class="<?php echo $active_nav === 'my-listings' ? 'active' : '' ?>">My Listings</a></li>
            <?php } ?>

            <?php if ($is_admin){ ?>
                <li><a href="/admin/pending.php" class="<?php echo $active_nav === 'admin' ? 'active' : '' ?>">Admin Portal</a></li>
            <?php } ?>
        </ul>

        <!-- Right side -->
        <div class="nav-actions">
            <?php if (!$logged_in){ ?>
                <a href="/pages/login.php" class="link-login">Log In</a>
            <?php } ?>

            <a href="/pages/create.php" class="btn-primary">
                <img src="/assets/images/add-circle.svg" width="17px">
                Post Listing
            </a>

            <?php if ($logged_in){ ?>
                <span class="avatar" title="<?php echo htmlspecialchars($_SESSION['name'] ?? '') ?>"><?php echo htmlspecialchars($initial) ?></span>
                <a href="/pages/logout.php" class="link-muted">Log out</a>
            <?php } ?>
        </div>

    </nav>
</header>

<main class="<?php echo htmlspecialchars($main_class ?? 'container') ?>">