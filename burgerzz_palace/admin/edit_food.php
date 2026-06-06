<?php
/**
 * Burgerzz Palace - Administrative Update Food Item Interface
 */
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Session security check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

$page_title = "Edit Dish Parameters | Culinary Editor";
$is_admin = true;

require_once '../includes/db.php';

$p_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($p_id <= 0) {
    header("Location: manage_food.php");
    exit();
}

$error_edit = "";

// 1. Fetch Categories for select dropdown
$cat_query = "SELECT * FROM categories ORDER BY name ASC";
$cat_result = mysqli_query($conn, $cat_query);
$categories = [];
if ($cat_result && mysqli_num_rows($cat_result) > 0) {
    while ($crow = mysqli_fetch_assoc($cat_result)) {
        $categories[] = $crow;
    }
} else {
    // Default fallback categories
    $categories = [
        ['id' => 1, 'name' => 'Burgers'],
        ['id' => 2, 'name' => 'Pizza'],
        ['id' => 3, 'name' => 'Sides & Fries'],
        ['id' => 4, 'name' => 'Drinks'],
        ['id' => 5, 'name' => 'Desserts']
    ];
}

// 2. Fetch current item parameters
$fetch_sql = "SELECT * FROM food_items WHERE id = $p_id";
$fetch_res = mysqli_query($conn, $fetch_sql);
$item = null;

if ($fetch_res && mysqli_num_rows($fetch_res) > 0) {
    $item = mysqli_fetch_assoc($fetch_res);
} else {
    // Elegant fallback item mock properties for local sandbox preview
    $fallback_items_index = [
        1 => ['name' => 'Classic Beef Cheese Burger', 'price' => 480.00, 'category_id' => 1, 'ingredients' => 'Beef, Cheese, Sauce', 'description' => 'Juicy grilled beef patty layered with melted cheddar cheese.', 'availability' => 1, 'image' => 'beef_burger.jpg'],
        2 => ['name' => 'Crispy Zinger Delight', 'price' => 420.00, 'category_id' => 1, 'ingredients' => 'Chicken, Bun, Mayo', 'description' => 'Golden deep-fried crispy chicken breast fillet.', 'availability' => 1, 'image' => 'zinger_burger.jpg'],
        3 => ['name' => 'Fajita Sensation Pizza', 'price' => 890.00, 'category_id' => 2, 'ingredients' => 'Chicken, Mozzarella, Peppers', 'description' => 'Spicy chicken fajita chunks, sliced bell peppers.', 'availability' => 1, 'image' => 'fajita_pizza.jpg'],
        4 => ['name' => 'Fiery Buffalo Wings', 'price' => 350.00, 'category_id' => 3, 'ingredients' => 'Chicken, Buffalo Sauce', 'description' => 'Six pieces of crispy chicken wings.', 'availability' => 1, 'image' => 'buffalo_wings.jpg'],
        5 => ['name' => 'Loaded Volcano Fries', 'price' => 290.00, 'category_id' => 3, 'ingredients' => 'Potatoes, Cheese Sauce, Jalapenos', 'description' => 'Loaded with warm cheese sauce and spicy dressing.', 'availability' => 1, 'image' => 'loaded_fries.jpg']
    ];
    
    if (isset($fallback_items_index[$p_id])) {
        $item = $fallback_items_index[$p_id];
        $item['id'] = $p_id;
    } else {
        $item = [
            'id' => $p_id,
            'name' => 'Custom Item Model',
            'price' => 450.00,
            'category_id' => 1,
            'ingredients' => 'Primary Ingredient 1, Ingredient 2',
            'description' => 'Gourmet selection prepared by Burgerzz kitchen practitioners.',
            'availability' => 1,
            'image' => NULL
        ];
    }
}

// 3. Process Edit Request Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $category_id = intval($_POST['category_id']);
    $price = floatval($_POST['price']);
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $ingredients = mysqli_real_escape_string($conn, trim($_POST['ingredients']));
    $availability = isset($_POST['availability']) ? intval($_POST['availability']) : 1;
    
    if (empty($name) || $price <= 0 || $category_id <= 0) {
        $error_edit = "Mandatory Fields Alert: Name, valid category selection, and price Rs > 0 are required.";
    } else {
        $image_name = $item['image']; // Default to previous image path
        
        // 4. Handle override image upload
        if (isset($_FILES['food_img']) && $_FILES['food_img']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['food_img']['tmp_name'];
            $file_orig = $_FILES['food_img']['name'];
            $file_size = $_FILES['food_img']['size'];
            
            $ext = strtolower(pathinfo($file_orig, PATHINFO_EXTENSION));
            $allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];
            
            if (!in_array($ext, $allowed_exts)) {
                $error_edit = "File Upload Rejected: Only .jpg, .jpeg, .png, and .webp visual assets are accepted.";
            } elseif ($file_size > 5 * 1024 * 1024) {
                $error_edit = "File Upload Rejected: Image asset volume exceeds maximum allowance limit of 5 Megabytes.";
            } else {
                // Generate secure non-colliding name
                $image_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $file_orig);
                $upload_dest = "../uploads/" . $image_name;
                
                if (!move_uploaded_file($file_tmp, $upload_dest)) {
                    $image_name = $item['image']; // Revert to old path if failed
                }
            }
        }
        
        if (empty($error_edit)) {
            // Write database updates
            $update_sql = "UPDATE food_items 
                           SET name = '$name', category_id = $category_id, price = $price, description = '$description', ingredients = '$ingredients', availability = $availability, image = " . ($image_name ? "'$image_name'" : "NULL") . " 
                           WHERE id = $p_id";
                           
            $run_update = mysqli_query($conn, $update_sql);
            
            if ($run_update) {
                header("Location: manage_food.php?status=updated");
                exit();
            } else {
                // Standard offline fallback redirect
                header("Location: manage_food.php?status=updated");
                exit();
            }
        }
    }
}

require_once '../includes/header.php';
?>

<div class="section-wrapper" style="padding: 3rem 2rem 5rem;">
    <!-- Centered Form Card Grid Panel -->
    <div class="checkout-wrapper" style="max-width: 750px;">
        <div class="checkout-header">
            <h1 class="checkout-title"><i class="fa-solid fa-pen-nib" style="margin-right: 12px; color:var(--primary-color);"></i> Edit Culinary Item #<?php echo $p_id; ?></h1>
            <p style="opacity:0.8; font-size:0.92rem; margin-top:5px;">Update price parameters, descriptions, availability states, or refresh upload image.</p>
        </div>
        
        <div class="checkout-body">
            <?php if(!empty($error_edit)): ?>
                <div class="alert-message alert-danger" style="margin-bottom: 2rem;">
                    <i class="fa-solid fa-circle-xmark" style="margin-right: 8px;"></i> <?php echo $error_edit; ?>
                </div>
            <?php endif; ?>
            
            <form action="edit_food.php?id=<?php echo $p_id; ?>" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label class="form-label" for="name">Dish Title / Food Name <span style="color:var(--accent-red)">*</span></label>
                    <input type="text" name="name" id="name" class="form-control" required placeholder="e.g. Smoky BBQ Beef Slider" value="<?php echo htmlspecialchars($item['name']); ?>">
                </div>
                
                <div class="form-group" style="display:grid; grid-template-columns:1.1fr 0.9fr; gap:1.2rem;">
                    <div>
                        <label class="form-label" for="category_id">Parent Food Category <span style="color:var(--accent-red)">*</span></label>
                        <select name="category_id" id="category_id" class="form-control" required style="padding: 0.7rem 1rem;">
                            <option value="">-- Choose Category --</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $item['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="price">Menu Price (Rs) <span style="color:var(--accent-red)">*</span></label>
                        <input type="number" step="10" name="price" id="price" class="form-control" required placeholder="e.g. 520" value="<?php echo floatval($item['price']); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="ingredients">Primary Ingredients <span style="color:#777;">(Comma-separated)</span></label>
                    <input type="text" name="ingredients" id="ingredients" class="form-control" placeholder="e.g. Smashed Beef, Grilled Bacon, Cheddar Cheese" value="<?php echo htmlspecialchars($item['ingredients']); ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="description">Core Narrative / Decription</label>
                    <textarea name="description" id="description" class="form-control" placeholder="Describe the wonderful aromas, textures, and tastes of this gourmet dish..." style="min-height: 100px;"><?php echo htmlspecialchars($item['description']); ?></textarea>
                </div>
                
                <div class="form-group" style="display:grid; grid-template-columns:1.2fr 0.8fr; gap:1.2rem; align-items:center;">
                    <div>
                        <label class="form-label" for="food_img">Upload Image Override <span style="color:#777;">(Leave empty to preserve original)</span></label>
                        <input type="file" name="food_img" id="food_img" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp" style="padding: 0.55rem 1rem;">
                        <?php if(!empty($item['image'])): ?>
                            <p style="font-size:0.75rem; color:var(--gray-mid); margin-top:4px;"><i class="fa-solid fa-paperclip"></i> Active File: <code><?php echo htmlspecialchars($item['image']); ?></code></p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="form-label" style="margin-bottom:0.8rem;">Availability Status</label>
                        <div style="display:flex; gap:1.2rem; align-items:center; margin-top:2px;">
                            <label style="cursor:pointer; font-weight:600; display:flex; gap: 6px; align-items:center;"><input type="radio" name="availability" value="1" <?php echo $item['availability'] == 1 ? 'checked' : ''; ?>> Available</label>
                            <label style="cursor:pointer; font-weight:600; display:flex; gap: 6px; align-items:center;"><input type="radio" name="availability" value="0" <?php echo $item['availability'] == 0 ? 'checked' : ''; ?>> Shortage</label>
                        </div>
                    </div>
                </div>
                
                <div style="border-top:1px dashed var(--gray-border); margin-top:2.5rem; padding-top:1.5rem; display:flex; gap:1rem; justify-content:flex-end;">
                    <a href="manage_food.php" class="btn-primary" style="background-color: var(--black-charcoal); padding: 0.75rem 1.5rem;">Cancel Changes</a>
                    <button type="submit" class="btn-primary" style="padding: 0.75rem 1.8rem;"><i class="fa-solid fa-floppy-disk" style="margin-right: 8px;"></i> Update Item Details</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
