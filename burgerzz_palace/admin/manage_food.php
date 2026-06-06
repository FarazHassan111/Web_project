<?php
/**
 * Burgerzz Palace - Menu Food Manager CRUD Console (Read List)
 */
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Session security check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

$page_title = "Manage Restaurant Food Menu";
$is_admin = true;

require_once '../includes/db.php';

$success_msg = "";
$error_msg = "";

if (isset($_GET['status'])) {
    if ($_GET['status'] == 'added') $success_msg = "Food item successfully added to menu list!";
    if ($_GET['status'] == 'updated') $success_msg = "Food item details successfully updated!";
    if ($_GET['status'] == 'deleted') $success_msg = "Food item was successfully deleted!";
}

// 1. Fetch food list from Database
$query = "SELECT f.*, c.name as category_name 
          FROM food_items f
          JOIN categories c ON f.category_id = c.id
          ORDER BY f.id DESC";
          
$result = mysqli_query($conn, $query);

$show_fallback = false;
$fallback_data = [];

if (!$result || mysqli_num_rows($result) === 0) {
    $show_fallback = true;
    
    // Standard mock list for local sandbox preview
    $fallback_data = [
        [
            'id' => 1,
            'name' => 'Classic Beef Cheese Burger',
            'category_name' => 'Burgers',
            'price' => 480.00,
            'availability' => 1,
            'ingredients' => 'Beef, Cheese, Sauce'
        ],
        [
            'id' => 2,
            'name' => 'Crispy Zinger Delight',
            'category_name' => 'Burgers',
            'price' => 420.00,
            'availability' => 1,
            'ingredients' => 'Chicken, Bun, Mayo'
        ],
        [
            'id' => 3,
            'name' => 'Fajita Sensation Pizza',
            'category_name' => 'Pizza',
            'price' => 890.00,
            'availability' => 1,
            'ingredients' => 'Chicken, Mozzarella, Peppers'
        ],
        [
            'id' => 4,
            'name' => 'Fiery Buffalo Wings',
            'category_name' => 'Sides & Fries',
            'price' => 350.00,
            'availability' => 1,
            'ingredients' => 'Chicken Wings, Buffalo Sauce'
        ],
        [
            'id' => 5,
            'name' => 'Loaded Volcano Fries',
            'category_name' => 'Sides & Fries',
            'price' => 290.00,
            'availability' => 1,
            'ingredients' => 'Potatoes, Cheese Sauce, Jalapenos'
        ]
    ];
}

require_once '../includes/header.php';
?>

<div class="section-wrapper" style="padding-top: 3rem;">
    <!-- Heading strip -->
    <div class="admin-heading-bar">
        <div>
            <h1 style="font-size: 2.2rem; display:flex; align-items:center; gap: 12px;">
                <i class="fa-solid fa-utensils" style="color:var(--primary-color);"></i> Menu Food Registry
            </h1>
            <p style="color:var(--gray-mid); margin-top:4px;">Manage our food list database: update prices, details, images, or availability status.</p>
        </div>
        <div>
            <a href="add_food.php" class="btn-primary">
                <i class="fa-solid fa-plus" style="margin-right: 8px;"></i> Add New Food Item
            </a>
        </div>
    </div>
    
    <!-- Success / Error notification alerts -->
    <?php if(!empty($success_msg)): ?>
        <div class="alert-message alert-success">
            <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> <?php echo $success_msg; ?>
        </div>
    <?php endif; ?>
    
    <!-- Sandbox status notice -->
    <?php if($show_fallback && mysqli_connect_errno()): ?>
        <div style="margin-bottom: 2rem; background: #fffcf0; padding: 1rem; border-radius: 8px; border: 1px dashed var(--pending-amber); font-size: 0.9rem; color:#6b4f00;">
            <i class="fa-solid fa-triangle-exclamation" style="margin-right: 6px;"></i> <strong>Local Offline Mode:</strong> Showing built-in menu template registry records. To use live CRUD operations locally, connect database `burgerzz_db` in XAMPP!
        </div>
    <?php endif; ?>

    <!-- Table Container -->
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 80px;">Item ID</th>
                    <th>Dish / Food Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Availability Status</th>
                    <th style="width: 200px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!$show_fallback) {
                    // Loop through database records
                    while ($row = mysqli_fetch_assoc($result)) {
                        $p_id = $row['id'];
                        $is_avail = $row['availability'] == 1;
                        ?>
                        <tr>
                            <td>#<?php echo $p_id; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                            <td><span style="background-color:var(--gray-light); padding:0.25rem 0.6rem; border-radius:4px; font-weight:500;"><?php echo htmlspecialchars($row['category_name']); ?></span></td>
                            <td style="color: var(--primary-color); font-weight:700;">Rs. <?php echo number_format($row['price'], 0); ?></td>
                            <td>
                                <?php if($is_avail): ?>
                                    <span class="status-pill status-delivered">Available</span>
                                <?php else: ?>
                                    <span class="status-pill status-cancelled">Shortage</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <div class="actions-cell" style="justify-content: center;">
                                    <a href="edit_food.php?id=<?php echo $p_id; ?>" class="btn-action-edit">
                                        <i class="fa-solid fa-pen-to-square"></i> Modify
                                    </a>
                                    <a href="delete_food.php?id=<?php echo $p_id; ?>" class="btn-action-delete" onclick="return confirm('Press OK to permanently remove this food item from the menu listing.');">
                                        <i class="fa-solid fa-trash-can"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    // Loop through mock data
                    foreach ($fallback_data as $row) {
                        $p_id = $row['id'];
                        ?>
                        <tr>
                            <td>#<?php echo $p_id; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                            <td><span style="background-color:var(--gray-light); padding:0.25rem 0.6rem; border-radius:4px; font-weight:500;"><?php echo htmlspecialchars($row['category_name']); ?></span></td>
                            <td style="color: var(--primary-color); font-weight:700;">Rs. <?php echo number_format($row['price'], 0); ?></td>
                            <td>
                                <span class="status-pill status-delivered">Available</span>
                            </td>
                            <td style="text-align: center;">
                                <div class="actions-cell" style="justify-content: center;">
                                    <a href="edit_food.php?id=<?php echo $p_id; ?>" class="btn-action-edit">
                                        <i class="fa-solid fa-pen-to-square"></i> Modify
                                    </a>
                                    <a href="delete_food.php?id=<?php echo $p_id; ?>" class="btn-action-delete" onclick="return confirm('Press OK to permanently remove this food item from the menu listing.');">
                                        <i class="fa-solid fa-trash-can"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <div style="margin-top:2rem;">
        <a href="dashboard.php" class="nav-link" style="color: var(--primary-color); font-weight:600;"><i class="fa-solid fa-chevron-left" style="margin-right:6px;"></i> Return to Admin Command Desk</a>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
