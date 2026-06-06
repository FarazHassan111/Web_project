<?php
/**
 * Burgerzz Palace - Staff Admin Dashboard console
 */
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Session authorization guard
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

$page_title = "Admin Console Home Desk";
$is_admin = true;

require_once '../includes/db.php';

// Initialize stats with offline fallback defaults
$total_food = 7;
$total_cat = 5;
$total_orders = 0;
$total_messages = 0;

if (!mysqli_connect_errno()) {
    // 2. Fetch statistics dynamically
    $q_food = mysqli_query($conn, "SELECT COUNT(*) as count FROM food_items");
    if ($q_food) {
        $r = mysqli_fetch_assoc($q_food);
        $total_food = $r['count'];
    }
    
    $q_cat = mysqli_query($conn, "SELECT COUNT(*) as count FROM categories");
    if ($q_cat) {
        $r = mysqli_fetch_assoc($q_cat);
        $total_cat = $r['count'];
    }
    
    $q_ord = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders");
    if ($q_ord) {
        $r = mysqli_fetch_assoc($q_ord);
        $total_orders = $r['count'];
    }
    
    $q_msg = mysqli_query($conn, "SELECT COUNT(*) as count FROM contact_messages");
    if ($q_msg) {
        $r = mysqli_fetch_assoc($q_msg);
        $total_messages = $r['count'];
    }
}

require_once '../includes/header.php';
?>

<div class="section-wrapper" style="padding-top: 3rem;">
    <!-- Headline Section -->
    <div class="admin-heading-bar">
        <div>
            <h1 style="font-size:2.2rem; display:flex; align-items:center; gap: 12px;">
                <i class="fa-solid fa-gauge-high" style="color:var(--primary-color);"></i> Staff Operation Panel
            </h1>
            <p style="color:var(--gray-mid); margin-top:4px;">Welcome back, <strong><?php echo htmlspecialchars($_SESSION['admin_fullname']); ?></strong>! Ready to cook some amazing experiences?</p>
        </div>
        <div>
            <a href="logout.php" class="btn-primary" style="background-color: var(--accent-red);">
                <i class="fa-solid fa-power-off" style="margin-right:8px;"></i> Sign Out
            </a>
        </div>
    </div>
    
    <!-- Dynamic Metric Display Cards -->
    <div class="metric-grid">
        <!-- Food count -->
        <div class="metric-card">
            <div class="metric-stat"><?php echo $total_food; ?></div>
            <div class="metric-lbl">Active Food Items</div>
            <div class="metric-icon"><i class="fa-solid fa-burger"></i></div>
        </div>
        
        <!-- Category count -->
        <div class="metric-card">
            <div class="metric-stat"><?php echo $total_cat; ?></div>
            <div class="metric-lbl">Total Categories</div>
            <div class="metric-icon"><i class="fa-solid fa-list"></i></div>
        </div>
        
        <!-- Orders count -->
        <div class="metric-card">
            <div class="metric-stat"><?php echo $total_orders; ?></div>
            <div class="metric-lbl">Received Orders</div>
            <div class="metric-icon"><i class="fa-solid fa-cart-shopping"></i></div>
        </div>
        
        <!-- Inquiries count -->
        <div class="metric-card">
            <div class="metric-stat"><?php echo $total_messages; ?></div>
            <div class="metric-lbl">Inquiries & Mail</div>
            <div class="metric-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
        </div>
    </div>
    
    <!-- Management Control Board Shortcuts -->
    <h2 style="font-size: 1.5rem; font-weight:700; margin-bottom: 1.8rem; border-bottom: 2px solid var(--gray-border); padding-bottom:0.5rem;">
        Quick Administrative Modules
    </h2>
    
    <!-- Style adjustments for the shortcut cards -->
    <style>
        .shortcut-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.8rem; margin-bottom: 4rem; }
        .shortcut-card { background:#fff; border:1px solid var(--gray-border); padding: 2rem; border-radius:10px; transition: transform 0.2s, box-shadow 0.2s; }
        .shortcut-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-subtle); border-color: var(--primary-color); }
        .shortcut-card h3 { font-size:1.3rem; margin-bottom:0.6rem; display:flex; align-items:center; gap: 10px; }
        .shortcut-card p { color:var(--gray-mid); font-size: 0.9rem; margin-bottom:1.5rem; line-height: 1.5; }
    </style>
    
    <div class="shortcut-grid">
        <!-- Manage Food -->
        <div class="shortcut-card">
            <h3><i class="fa-solid fa-utensils" style="color:var(--primary-color);"></i> Manage Food Menu</h3>
            <p>Update, insert, modify availability, descriptions, ingredients list, price values, and images for all Palace food items.</p>
            <a href="manage_food.php" class="btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.9rem;">
                Manage Meals <i class="fa-solid fa-angle-right" style="margin-left: 6px;"></i>
            </a>
        </div>
        
        <!-- Manage Orders -->
        <div class="shortcut-card">
            <h3><i class="fa-solid fa-clipboard-list" style="color:var(--primary-color)"></i> Customer Order Registry</h3>
            <p>Track received food delivery orders, update delivery status from Pending up to Delivered or Cancelled, and delete records.</p>
            <a href="manage_orders.php" class="btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.9rem;">
                Manage Orders <i class="fa-solid fa-angle-right" style="margin-left: 6px;"></i>
            </a>
        </div>
        
        <!-- View Feedback Messages -->
        <div class="shortcut-card">
            <h3><i class="fa-solid fa-comments" style="color:var(--primary-color)"></i> Customer Inbox Mail</h3>
            <p>Review contact messages, customer feedback, event proposals, and query sheets lodged through the public contact form.</p>
            <a href="messages.php" class="btn-primary" style="padding: 0.6rem 1.2rem; font-size: 0.9rem;">
                View Inquiries <i class="fa-solid fa-angle-right" style="margin-left: 6px;"></i>
            </a>
        </div>
    </div>
    
</div>

<?php require_once '../includes/footer.php'; ?>
