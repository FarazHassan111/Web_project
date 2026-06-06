<?php
/**
 * Burgerzz Palace - Homepage
 */
$page_title = "Welcome to Burgerzz Palace | Fresh Handcrafted Burgers & Crispy Delights";
$active_page = "home";

// Include database and header
require_once 'includes/db.php';
require_once 'includes/header.php';
?>

<!-- 1. Hero Banner Section -->
<section class="hero-section">
    <div class="hero-content">
        <p class="hero-subtitle">Gourmet Lahori Eatery</p>
        <h1 class="hero-title">Welcome to <span class="logo-accent">Burgerzz</span> Palace</h1>
        <p class="hero-tagline">Feast on Lahore's finest hand-crafted burgers, oven-fired pizzas, loaded volcano fries, crispy wings, desserts, and ice-cold drinks. Made with love and 100% premium fresh ingredients.</p>
        <div class="hero-buttons">
            <a href="menu.php" class="btn-primary">View Full Menu <i class="fa-solid fa-arrow-right-long" style="margin-left: 8px;"></i></a>
            <a href="contact.php" class="btn-secondary">Visit Us</a>
        </div>
    </div>
</section>

<!-- 2. Food Categories Showcase Section -->
<section class="section-wrapper category-outer">
    <div class="section-title-wrap">
        <h2 class="section-title">Explore by Category</h2>
        <p class="section-desc">Satisfy your cravings by diving into our carefully curated fast food categories.</p>
    </div>
    
    <div class="category-grid">
        <a href="menu.php?category=Burgers" class="category-card">
            <div class="category-icon"><i class="fa-solid fa-burger"></i></div>
            <h3 class="category-name">Sizzling Burgers</h3>
        </a>
        <a href="menu.php?category=Pizza" class="category-card">
            <div class="category-icon"><i class="fa-solid fa-pizza-slice"></i></div>
            <h3 class="category-name">Stone-Fired Pizzas</h3>
        </a>
        <a href="menu.php?category=Sides%20%26%20Fries" class="category-card">
            <div class="category-icon"><i class="fa-solid fa-hotdog"></i></div>
            <h3 class="category-name">Loaded Sides</h3>
        </a>
        <a href="menu.php?category=Drinks" class="category-card">
            <div class="category-icon"><i class="fa-solid fa-glass-water"></i></div>
            <h3 class="category-name">Beverages</h3>
        </a>
        <a href="menu.php?category=Desserts" class="category-card">
            <div class="category-icon"><i class="fa-solid fa-ice-cream"></i></div>
            <h3 class="category-name">Sweet Ends</h3>
        </a>
    </div>
</section>

<!-- 3. Popular Picks Section -->
<section class="section-wrapper">
    <div class="section-title-wrap">
        <h2 class="section-title">Popular Picks</h2>
        <p class="section-desc">Our customers' absolute favorites. Try them today and experience Lahore's premium burger rush!</p>
    </div>
    
    <div class="product-grid">
        <?php
        // Fetch up to 3 popular items
        $query = "SELECT f.*, c.name as category_name 
                  FROM food_items f 
                  JOIN categories c ON f.category_id = c.id 
                  WHERE f.availability = 1 
                  LIMIT 3";
        $result = mysqli_query($conn, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $item_id = $row['id'];
                $item_name = $row['name'];
                $category_name = $row['category_name'];
                $price = $row['price'];
                $desc = $row['description'];
                $ingredients = $row['ingredients'];
                $image = $row['image'];
                ?>
                <div class="product-card">
                    <div class="product-image-container">
                        <span class="product-badge">BEST SELLER</span>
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
                            <a href="order.php?id=<?php echo $item_id; ?>" class="btn-card-order">Order Now</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            // Emulate dynamic fallback for local testing if DB is empty
            ?>
            <!-- Hardcoded Fallback 1 -->
            <div class="product-card">
                <div class="product-image-container">
                    <span class="product-badge">Best Seller</span>
                    <div class="product-image-placeholder">
                        <i class="fa-solid fa-burger"></i>
                        <span>Classic Beef</span>
                    </div>
                </div>
                <div class="product-info">
                    <div class="product-meta-header">
                        <h3 class="product-title">Classic Beef Cheese Burger</h3>
                        <span class="product-price">Rs. 480</span>
                    </div>
                    <div class="product-category-lbl">Burgers</div>
                    <p class="product-desc">Juicy grilled beef patty layered with melted cheddar cheese, fresh lettuce, tomatoes, and secret burger sauce.</p>
                    <div class="product-ingredients">
                        <div class="ingredients-title">Ingredients</div>
                        Beef Patty, Cheddar Cheese, Secret Sauce, Brioche Bun
                    </div>
                    <div class="product-actions">
                        <a href="order.php?id=1" class="btn-card-order">Order Now</a>
                    </div>
                </div>
            </div>
            
            <!-- Hardcoded Fallback 2 -->
            <div class="product-card">
                <div class="product-image-container">
                    <span class="product-badge">Popular</span>
                    <div class="product-image-placeholder">
                        <i class="fa-solid fa-pizza-slice"></i>
                        <span>Fajita Sensation</span>
                    </div>
                </div>
                <div class="product-info">
                    <div class="product-meta-header">
                        <h3 class="product-title">Fajita Sensation Pizza</h3>
                        <span class="product-price">Rs. 890</span>
                    </div>
                    <div class="product-category-lbl">Pizza</div>
                    <p class="product-desc">Spicy chicken fajita chunks, sliced bell peppers, red onions, black olives, and premium mozzarella cheese.</p>
                    <div class="product-ingredients">
                        <div class="ingredients-title">Ingredients</div>
                        Fajita Chicken, Mozzarella Cheese, Bell Peppers, Olives
                    </div>
                    <div class="product-actions">
                        <a href="order.php?id=3" class="btn-card-order">Order Now</a>
                    </div>
                </div>
            </div>
            
            <!-- Hardcoded Fallback 3 -->
            <div class="product-card">
                <div class="product-image-container">
                    <span class="product-badge">New Arrival</span>
                    <div class="product-image-placeholder">
                        <i class="fa-solid fa-hotdog"></i>
                        <span>Loaded Volcano</span>
                    </div>
                </div>
                <div class="product-info">
                    <div class="product-meta-header">
                        <h3 class="product-title">Loaded Volcano Fries</h3>
                        <span class="product-price">Rs. 290</span>
                    </div>
                    <div class="product-category-lbl">Sides & Fries</div>
                    <p class="product-desc">Golden French fries loaded with liquid cheese sauce, signature hot spicy dressing, and jalapenos.</p>
                    <div class="product-ingredients">
                        <div class="ingredients-title">Ingredients</div>
                        French Fries, Melted Cheese Sauce, Jalapenos, Hot Dressing
                    </div>
                    <div class="product-actions">
                        <a href="order.php?id=5" class="btn-card-order">Order Now</a>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</section>

<!-- 4. Interactive Call to action banner -->
<section class="cta-banner">
    <div class="cta-content">
        <h2 class="cta-title">Hungry? Order Right to Your Doorstep</h2>
        <p class="cta-text">No login or complex registration required. Select your favourite meal, fill in your delivery parameters, and our lightning fast Lahori riders will handle the rest!</p>
        <a href="menu.php" class="btn-primary" style="background-color: var(--white); color: var(--black-charcoal);">Explore Full Menu <i class="fa-solid fa-burger" style="margin-left:8px;"></i></a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
