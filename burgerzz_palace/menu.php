<?php
/**
 * Burgerzz Palace - Interactive Dynamic Menu
 */
$page_title = "Explore Our Sizzling Fast Food Menu";
$active_page = "menu";

require_once 'includes/db.php';
require_once 'includes/header.php';

// Retrieve search & filter inputs safely
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, trim($_GET['search'])) : '';
$category_filter = isset($_GET['category']) ? mysqli_real_escape_string($conn, trim($_GET['category'])) : '';

// 1. Fetch available categories for the Filter Pills
$cat_query = "SELECT * FROM categories ORDER BY name ASC";
$cat_result = mysqli_query($conn, $cat_query);
$categories_list = [];
if ($cat_result && mysqli_num_rows($cat_result) > 0) {
    while ($cat_row = mysqli_fetch_assoc($cat_result)) {
        $categories_list[] = $cat_row['name'];
    }
} else {
    // Standard default categories
    $categories_list = ['Burgers', 'Pizza', 'Sides & Fries', 'Drinks', 'Desserts'];
}

// 2. Build Dynamic SQL Query with joins
$query = "SELECT f.*, c.name as category_name 
          FROM food_items f 
          JOIN categories c ON f.category_id = c.id";

$conditions = [];
if (!empty($search)) {
    $conditions[] = "(f.name LIKE '%$search%' OR c.name LIKE '%$search%' OR f.ingredients LIKE '%$search%')";
}
if (!empty($category_filter)) {
    $conditions[] = "c.name = '$category_filter'";
}

if (count($conditions) > 0) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY c.name ASC, f.name ASC";
$result = mysqli_query($conn, $query);

// Let's check if the query failed or has 0 items. If so, build clean fallback items so the app is always highly robust!
$show_fallback = false;
if (!$result || mysqli_num_rows($result) === 0) {
    $show_fallback = true;
    
    // Setup Mock Fallback Data Array
    $fallback_items = [
        [
            'id' => 1,
            'name' => 'Classic Beef Cheese Burger',
            'category_name' => 'Burgers',
            'price' => 480.00,
            'description' => 'Juicy grilled beef patty layered with melted cheddar cheese, fresh lettuce, tomatoes, and chef\'s secret burger sauce in a soft brioche bun.',
            'ingredients' => 'Beef Patty, Cheddar Cheese, Lettuce, Tomato, Secret Sauce, Brioche Bun',
            'availability' => 1,
            'image' => 'beef_burger.jpg'
        ],
        [
            'id' => 2,
            'name' => 'Crispy Zinger Delight',
            'category_name' => 'Burgers',
            'price' => 420.00,
            'description' => 'Golden deep-fried crispy chicken breast fillet with hot spices, premium garlic mayo, and fresh crunchy iceberg lettuce.',
            'ingredients' => 'Crispy Chicken Fillet, Garlic Mayo, Iceberg Lettuce, Bun',
            'availability' => 1,
            'image' => 'zinger_burger.jpg'
        ],
        [
            'id' => 3,
            'name' => 'Fajita Sensation Pizza',
            'category_name' => 'Pizza',
            'price' => 890.00,
            'description' => 'Spicy chicken fajita chunks, sliced bell peppers, red onions, black olives, and premium mozzarella cheese on a hand-tossed fresh crust.',
            'ingredients' => 'Spicy Chicken Fajita, Mozzarella Cheese, Bell Peppers, Olives, Pizza Crust',
            'availability' => 1,
            'image' => 'fajita_pizza.jpg'
        ],
        [
            'id' => 4,
            'name' => 'Fiery Buffalo Wings',
            'category_name' => 'Sides & Fries',
            'price' => 350.00,
            'description' => 'Six pieces of crispy chicken wings tossed in a spicy, tangy homemade Buffalo sauce, served with cool ranch dressing.',
            'ingredients' => 'Chicken Wings, Buffalo Sauce, Ranch Dip',
            'availability' => 1,
            'image' => 'buffalo_wings.jpg'
        ],
        [
            'id' => 5,
            'name' => 'Loaded Volcano Fries',
            'category_name' => 'Sides & Fries',
            'price' => 290.00,
            'description' => 'Golden French fries loaded with warm liquid cheese sauce, signature spicy sauce, jalapenos, and grilled onions.',
            'ingredients' => 'French Fries, Cheese Sauce, Jalapenos, Spicy Dressing',
            'availability' => 1,
            'image' => 'loaded_fries.jpg'
        ],
        [
            'id' => 6,
            'name' => 'Mint Margarita',
            'category_name' => 'Drinks',
            'price' => 180.00,
            'description' => 'A refreshing blend of fresh mint leaves, lemon juice, soda, and crushed ice. The perfect refreshing companion.',
            'ingredients' => 'Mint Leaves, Lemon, Soda, Ice',
            'availability' => 1,
            'image' => 'mint_margarita.jpg'
        ],
        [
            'id' => 7,
            'name' => 'Molten Lava Cake',
            'category_name' => 'Desserts',
            'price' => 290.00,
            'description' => 'Rich chocolate cake with a warm, gooey liquid chocolate center, served with a dusting of powdered sugar.',
            'ingredients' => 'Cocoa, Chocolate Ganache, Sugar, Egg',
            'availability' => 1,
            'image' => 'lava_cake.jpg'
        ]
    ];
    
    // Apply client filters on our fallback data
    $filtered_fallback = [];
    foreach ($fallback_items as $item) {
        $matches_search = empty($search) || 
                          (stripos($item['name'], $search) !== false) || 
                          (stripos($item['ingredients'], $search) !== false) || 
                          (stripos($item['category_name'], $search) !== false);
                          
        $matches_cat = empty($category_filter) || ($item['category_name'] === $category_filter);
        
        if ($matches_search && $matches_cat) {
            $filtered_fallback[] = $item;
        }
    }
}
?>

<!-- Headline Section -->
<section class="section-wrapper" style="padding-bottom: 2rem;">
    <div class="section-title-wrap">
        <h1 class="section-title">Palace Dynamic Menu</h1>
        <p class="section-desc">Hand-grilled burgers, fresh wood-fired pizzas, loading sauces, refreshing mocktails, and decadent desserts.</p>
    </div>
    
    <!-- 1. Search Box and Category Filters Navbar Controls -->
    <div class="menu-controls">
        <!-- Search Box -->
        <div class="search-box-wrap">
            <form action="menu.php" method="GET">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" name="search" class="search-input" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name, category, ingredients...">
                <?php if(!empty($category_filter)): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($category_filter); ?>">
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Category Filter Pills -->
        <div class="filter-pills">
            <a href="menu.php<?php echo !empty($search) ? '?search='.urlencode($search) : ''; ?>" class="filter-pill <?php echo empty($category_filter) ? 'active' : ''; ?>">All Dishes</a>
            <?php foreach($categories_list as $cat_lbl): ?>
                <a href="menu.php?category=<?php echo urlencode($cat_lbl); ?><?php echo !empty($search) ? '&search='.urlencode($search) : ''; ?>" 
                   class="filter-pill <?php echo $category_filter == $cat_lbl ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($cat_lbl); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    
    <?php if ($show_fallback && mysqli_connect_errno()): ?>
        <p style="text-align: center; color: var(--pending-amber); font-size: 0.85rem; margin-bottom: 2rem; background: #fffcf0; padding: 0.5rem; border-radius: 6px; border: 1px dashed var(--pending-amber);">
            <i class="fa-solid fa-circle-exclamation"></i> Displaying smart sandbox offline items. Connect database `burgerzz_db` in XAMPP to fetch your dynamic SQL menu records!
        </p>
    <?php endif; ?>

    <!-- 2. Display Result Card Grids -->
    <div class="product-grid">
        <?php
        if (!$show_fallback) {
            // Render database database food items
            while ($row = mysqli_fetch_assoc($result)) {
                $item_id = $row['id'];
                $item_name = $row['name'];
                $category_name = $row['category_name'];
                $price = $row['price'];
                $desc = $row['description'];
                $ingredients = $row['ingredients'];
                $availability = $row['availability'];
                $image = $row['image'];
                ?>
                <div class="product-card">
                    <div class="product-image-container">
                        <?php if($availability == 1): ?>
                            <span class="product-badge" style="background-color: var(--success-green);">AVAILABLE</span>
                        <?php else: ?>
                            <span class="product-badge badge-oos">OUT OF STOCK</span>
                        <?php endif; ?>
                        
                        <?php if(!empty($image) && file_exists("uploads/" . $image)): ?>
                            <img src="uploads/<?php echo $row['image']; ?>" class="product-image" alt="<?php echo htmlspecialchars($item_name); ?>">
                        <?php else: ?>
                            <div class="product-image-placeholder">
                                <i class="fa-solid fa-burger"></i>
                                <span>Burgerzz Palace</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <div class="product-meta-header">
                            <h3 class="product-title"><?php echo htmlspecialchars($item_name); ?></h3>
                            <span class="product-price">Rs. <?php echo number_format($price, 0); ?></span>
                        </div>
                        <div class="product-category-lbl"><?php echo htmlspecialchars($category_name); ?></div>
                        <p class="product-desc"><?php echo htmlspecialchars($desc); ?></p>
                        
                        <?php if(!empty($ingredients)): ?>
                        <div class="product-ingredients">
                            <div class="ingredients-title">Ingredients</div>
                            <?php echo htmlspecialchars($ingredients); ?>
                        </div>
                        <?php endif; ?>
                        
                        <div class="product-actions">
                            <?php if($availability == 1): ?>
                                <a href="order.php?id=<?php echo $item_id; ?>" class="btn-card-order">Order Now</a>
                            <?php else: ?>
                                <a href="#" class="btn-card-order disabled">In Shortage</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            // Render beautiful filtered fallback items
            if (count($filtered_fallback) === 0) {
                echo '<div style="grid-column: 1/-1; text-align:center; padding: 4rem 1rem; color: var(--gray-mid);"><i class="fa-regular fa-face-frown" style="font-size:3rem; margin-bottom: 1rem; color: var(--primary-color);"></i><h3>No food items found matching your key values. Try another combo!</h3><a href="menu.php" class="btn-primary" style="margin-top:1.5rem;">Reset Search</a></div>';
            } else {
                foreach($filtered_fallback as $item) {
                    ?>
                    <div class="product-card">
                        <div class="product-image-container">
                            <?php if($item['availability'] == 1): ?>
                                <span class="product-badge" style="background-color: var(--success-green);">AVAILABLE</span>
                            <?php else: ?>
                                <span class="product-badge badge-oos">OUT OF STOCK</span>
                            <?php endif; ?>
                            
                            <div class="product-image-placeholder">
                                <i class="fa-solid <?php 
                                    if ($item['category_name'] === 'Pizza') echo 'fa-pizza-slice';
                                    elseif ($item['category_name'] === 'Drinks') echo 'fa-glass-water';
                                    elseif ($item['category_name'] === 'Desserts') echo 'fa-ice-cream';
                                    else echo 'fa-burger';
                                ?>"></i>
                                <span style="font-size: 0.8rem; margin-top: 5px; opacity: 0.7; font-family:var(--font-heading);"><?php echo htmlspecialchars($item['category_name']); ?></span>
                            </div>
                        </div>
                        <div class="product-info">
                            <div class="product-meta-header">
                                <h3 class="product-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                                <span class="product-price">Rs. <?php echo number_format($item['price'], 0); ?></span>
                            </div>
                            <div class="product-category-lbl"><?php echo htmlspecialchars($item['category_name']); ?></div>
                            <p class="product-desc"><?php echo htmlspecialchars($item['description']); ?></p>
                            
                            <?php if(!empty($item['ingredients'])): ?>
                            <div class="product-ingredients">
                                <div class="ingredients-title">Ingredients</div>
                                <?php echo htmlspecialchars($item['ingredients']); ?>
                            </div>
                            <?php endif; ?>
                            
                            <div class="product-actions">
                                <?php if($item['availability'] == 1): ?>
                                    <a href="order.php?id=<?php echo $item['id']; ?>" class="btn-card-order">Order Now</a>
                                <?php else: ?>
                                    <a href="#" class="btn-card-order disabled">In Shortage</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
        }
        ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
