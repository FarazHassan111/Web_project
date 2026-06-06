<?php
/**
 * Burgerzz Palace - About Us Page
 */
$page_title = "The Burgerzz Story - Behind Our Secret Flame-Grilled Patties";
$active_page = "about";

// Include header
require_once 'includes/header.php';
?>

<!-- Title Banner -->
<section class="hero-section" style="padding: 4.5rem 2rem; background-image: linear-gradient(rgba(0,0,0,0.85), rgba(0,0,0,0.85)), url('https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&q=80&w=1200');">
    <div class="hero-content">
        <h1 class="hero-title" style="margin-bottom: 0px;">Our Story</h1>
        <p class="hero-subtitle" style="margin-top: 10px; color: var(--primary-color);">Behind Lahore's Premium Burger Spot</p>
    </div>
</section>

<!-- Content Block -->
<section class="section-wrapper">
    <div class="about-grid">
        <!-- Text details -->
        <div class="about-text-column">
            <h2 class="section-title" style="margin-bottom: 1.5rem; text-align: left;">Welcome to Burgerzz Palace</h2>
            <p class="about-p">Established in the heart of Lahore, Burgerzz Palace began with a singular, passionate mission: to rescue city fast food lovers from dry, tasteless industrial patties. We believe a burger shouldn't just be food; it should be a gourmet sensory experience.</p>
            <p class="about-p">Our signature beef burgers are made with 100% premium minced chuck steak, handpressed daily in our kitchen and flame-grilled to sizzling juicy perfection. For our chicken enthusiasts, we source fresh organic breast fillets, marinating them in high-grade secret spices before frying them to a superb golden-crisp crust.</p>
            
            <div class="highlight-box">
                <p class="highlight-text">"Flame-grilled signature patties, hand-stretched daily pizza dough, and molten fries: we do fast-food but with high culinary craftsmanship."</p>
            </div>
            
            <p class="about-p">But we don't stop at burgers. Our kitchen serves hand-tossed artisan pizzas, six-piece fire buffalo wings, golden cheese-drizzled loaded fries, mint margaritas, and gooey molten lava cake. Whether dining with family or ordering a quick delivery at midnight, our speed, customer warmth, and flavor will keep you coming back for more.</p>
        </div>
        
        <!-- About Graphic Image -->
        <div class="about-img-column">
            <div class="about-img-container">
                <img src="https://images.unsplash.com/photo-1551782450-a2132b4ba21d?auto=format&fit=crop&q=80&w=600" class="about-img" alt="Burgerzz Kitchen Handcrafting">
            </div>
        </div>
    </div>
</section>

<!-- Our Guarantees section -->
<section class="section-wrapper" style="background-color: var(--gray-light); border-radius: 12px; margin-bottom: 4rem;">
    <div class="section-title-wrap" style="margin-bottom: 2.8rem;">
        <h2 class="section-title">Why Dine with Us?</h2>
    </div>
    
    <div class="category-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
        <div class="category-card" style="cursor: default; background: var(--white);">
            <div class="category-icon" style="color: var(--accent-red);"><i class="fa-solid fa-leaf"></i></div>
            <h3 class="category-name" style="margin-bottom: 0.5rem;">Ultra-Fresh Ingredients</h3>
            <p style="font-size: 0.9rem; color: var(--gray-mid);">Vegetables cut hourly, premium cheese block shreds, and choice handpicked quality beef and poultry selections.</p>
        </div>
        
        <div class="category-card" style="cursor: default; background: var(--white);">
            <div class="category-icon"><i class="fa-solid fa-fire-burner"></i></div>
            <h3 class="category-name" style="margin-bottom: 0.5rem;">Authentic Cooking</h3>
            <p style="font-size: 0.9rem; color: var(--gray-mid);">Fired to temperature on modern volcanic volcanic grill plates locking in all fatty juices and signature charred smoky tastes.</p>
        </div>
        
        <div class="category-card" style="cursor: default; background: var(--white);">
            <div class="category-icon" style="color: var(--success-green);"><i class="fa-solid fa-truck-ramp-box"></i></div>
            <h3 class="category-name" style="margin-bottom: 0.5rem;">Lightning Delivery</h3>
            <p style="font-size: 0.9rem; color: var(--gray-mid);">Thermal-insulated delivery storage chambers carried by our swift riders, guaranteeing your burger arrives piping hot.</p>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
