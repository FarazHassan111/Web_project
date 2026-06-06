<?php
/**
 * Burgerzz Palace - Common Page Header
 */
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Simple path resolution helper
$is_admin_folder = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
$path_prefix = $is_admin_folder ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . " | Burgerzz Palace" : "Burgerzz Palace - Gourmet Fast Food"; ?></title>
    <!-- Import beautiful Google Font family (Outfit & Inter) for typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <!-- Main Style Link -->
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>css/style.css">
    <!-- FontAwesome fallback icons just in case -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Header / Navigation Bar -->
<header class="main-header">
    <div class="header-container">
        <!-- Logo (Clickable and always redirecting to default home page index) -->
        <a href="<?php echo $path_prefix; ?>index.php" class="logo">
            <span class="logo-accent">Burgerzz</span> Palace
        </a>
        
        <!-- Navigation Menu -->
        <nav class="navbar" id="mainNavbar">
            <a href="<?php echo $path_prefix; ?>index.php" class="nav-link <?php echo isset($active_page) && $active_page == 'home' ? 'active' : ''; ?>">Home</a>
            <a href="<?php echo $path_prefix; ?>about.php" class="nav-link <?php echo isset($active_page) && $active_page == 'about' ? 'active' : ''; ?>">About</a>
            <a href="<?php echo $path_prefix; ?>menu.php" class="nav-link <?php echo isset($active_page) && $active_page == 'menu' ? 'active' : ''; ?>">Menu</a>
            <a href="<?php echo $path_prefix; ?>contact.php" class="nav-link <?php echo isset($active_page) && $active_page == 'contact' ? 'active' : ''; ?>">Contact</a>
            
            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                <a href="<?php echo $path_prefix; ?>admin/dashboard.php" class="nav-link admin-btn active-admin <?php echo isset($is_admin) ? 'active' : ''; ?>">
                    <i class="fa-solid fa-gauge"></i> Staff Dashboard
                </a>
                <a href="<?php echo $path_prefix; ?>admin/logout.php" class="nav-link logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            <?php else: ?>
                <a href="<?php echo $path_prefix; ?>login.php" class="nav-link login-btn <?php echo isset($active_page) && $active_page == 'login' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-user-lock"></i> Staff Login
                </a>
            <?php endif; ?>
        </nav>
        
        <!-- Mobile Toggle Button -->
        <button class="mobile-nav-toggle" id="mobileNavToggle" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars" id="toggleIcon"></i>
        </button>
    </div>
</header>

<!-- Background Wrapper matching layout design principles -->
<div class="content-wrapper">
