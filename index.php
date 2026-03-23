<?php
session_start();
include 'db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLOW Beauty | Premium Cosmetics Sri Lanka</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container flex-between">
        <a href="index.php" class="logo-link"><div class="logo">GLOW <span>Beauty</span></div></a>
        <button class="hamburger" id="hamburgerBtn"><span></span><span></span><span></span></button>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            <li><a href="#products">Products</a></li>
            <li><a href="#features">About</a></li>
            <li><a href="#contact">Contact</a></li>
            <li>
                <a href="javascript:void(0)" onclick="toggleWishlist()" class="wishlist-nav">
                    <i class="fas fa-heart"></i> Wishlist
                    <span class="wishlist-count" id="wishlistCount">0</span>
                </a>
            </li>
            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                <li><a href="admin_dashboard.php" style="color:#ff69b4;font-weight:700;"><i class="fas fa-user-shield"></i> Admin</a></li>
                <li><a href="logout.php" style="color:#ff4d4d;">Logout</a></li>
            <?php else: ?>
                <li><a href="admin_login.php"><i class="fas fa-lock"></i> Admin</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<!-- HERO -->
<header class="hero">
    <div class="hero-bg-glow"></div>
    <div class="hero-content">
        <p class="hero-tag">✦ New Arrivals 2026 ✦</p>
        <h1 class="hero-title">Reveal Your<br><em>Natural Radiance</em></h1>
        <p class="hero-sub">Premium skincare & makeup, crafted for every skin tone.</p>
        <div class="hero-btns">
            <a href="#products" class="btn-main">Shop Collection</a>
            <a href="#features" class="btn-ghost">Our Promise</a>
        </div>
    </div>
    <div class="hero-stats">
        <div class="hero-stat"><span>500+</span><p>Products</p></div>
        <div class="hero-stat-sep"></div>
        <div class="hero-stat"><span>10K+</span><p>Customers</p></div>
        <div class="hero-stat-sep"></div>
        <div class="hero-stat"><span>100%</span><p>Authentic</p></div>
    </div>
</header>

<!-- MARQUEE STRIP -->
<div class="marquee-strip">
    <div class="marquee-inner">
        <span>✦ FREE DELIVERY OVER RS. 5000</span>
        <span>✦ 100% AUTHENTIC PRODUCTS</span>
        <span>✦ SKINCARE · MAKEUP · HAIRCARE · FRAGRANCE</span>
        <span>✦ ORDER VIA WHATSAPP IN SECONDS</span>
        <span>✦ FREE DELIVERY OVER RS. 5000</span>
        <span>✦ 100% AUTHENTIC PRODUCTS</span>
        <span>✦ SKINCARE · MAKEUP · HAIRCARE · FRAGRANCE</span>
        <span>✦ ORDER VIA WHATSAPP IN SECONDS</span>
    </div>
</div>

<!-- CATEGORY CARDS -->
<section class="container" style="padding: 70px 0 20px;">
    <h2 class="s-title">Shop by Category</h2>
    <div class="cat-cards">
        <a href="index.php?category=Skincare#products" class="cat-card cat-skin">
            <i class="fas fa-spa"></i>
            <h3>Skincare</h3>
            <p>Serums · Creams · Masks</p>
        </a>
        <a href="index.php?category=Makeup#products" class="cat-card cat-make">
            <i class="fas fa-paint-brush"></i>
            <h3>Makeup</h3>
            <p>Lips · Eyes · Face</p>
        </a>
        <a href="index.php?category=Haircare#products" class="cat-card cat-hair">
            <i class="fas fa-wind"></i>
            <h3>Haircare</h3>
            <p>Oils · Masks · Serums</p>
        </a>
        <a href="index.php?category=Fragrance#products" class="cat-card cat-frag">
            <i class="fas fa-flask"></i>
            <h3>Fragrance</h3>
            <p>Perfumes · Body Mists</p>
        </a>
    </div>
</section>

<!-- SEARCH + FILTER -->
<section class="container" style="padding: 50px 0 10px;">
    <div class="search-filter-row">
        <form action="index.php" method="GET" class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" name="search" placeholder="Search products..."
                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit" class="btn-search">Search</button>
        </form>
        <div class="filter-pills">
            <?php
            $active_cat = isset($_GET['category']) ? $_GET['category'] : '';
            $cats = ['All' => '', 'Skincare' => 'Skincare', 'Makeup' => 'Makeup', 'Haircare' => 'Haircare', 'Fragrance' => 'Fragrance'];
            foreach ($cats as $label => $val):
                $cls  = ($val === $active_cat && !isset($_GET['search'])) ? 'pill active' : 'pill';
                $href = $val ? "index.php?category=$val#products" : "index.php#products";
            ?>
            <a href="<?php echo $href; ?>" class="<?php echo $cls; ?>"><?php echo $label; ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PRODUCTS -->
<section id="products" class="container" style="padding: 30px 0 70px;">
    <div class="section-header">
        <h2 class="s-title">
            <?php
                if (isset($_GET['category'])) echo htmlspecialchars($_GET['category']) . " Collection";
                elseif (isset($_GET['search'])) echo 'Results: "' . htmlspecialchars($_GET['search']) . '"';
                else echo "Our Collection";
            ?>
        </h2>
        <span class="product-count" id="productCount"></span>
    </div>

    <div class="product-grid">
        <?php
        $sql = "SELECT * FROM products ORDER BY id DESC";
        if (isset($_GET['category']) && !empty($_GET['category'])) {
            $cat = mysqli_real_escape_string($conn, $_GET['category']);
            $sql = "SELECT * FROM products WHERE p_category='$cat' ORDER BY id DESC";
        } elseif (isset($_GET['search']) && !empty($_GET['search'])) {
            $s   = mysqli_real_escape_string($conn, $_GET['search']);
            $sql = "SELECT * FROM products WHERE p_name LIKE '%$s%' OR p_category LIKE '%$s%' ORDER BY id DESC";
        }
        $result = $conn->query($sql);
        $count  = $result ? $result->num_rows : 0;
        ?>
        <script>document.addEventListener('DOMContentLoaded',function(){var el=document.getElementById('productCount');if(el)el.textContent='<?php echo $count; ?> items';});</script>
        <?php
        if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
        <div class="product-card"
             data-id="<?php echo $row['id']; ?>"
             data-name="<?php echo htmlspecialchars($row['p_name'],ENT_QUOTES); ?>"
             data-price="<?php echo $row['p_price']; ?>"
             data-category="<?php echo htmlspecialchars($row['p_category'],ENT_QUOTES); ?>"
             data-image="uploads/<?php echo $row['p_image']; ?>">

            <button class="wishlist-btn"
                onclick="toggleWishlistItem(<?php echo $row['id'];?>,'<?php echo htmlspecialchars($row['p_name'],ENT_QUOTES);?>',<?php echo $row['p_price'];?>,'uploads/<?php echo $row['p_image'];?>',event)"
                title="Add to Wishlist"><i class="fas fa-heart"></i></button>

            <div class="badge">New</div>

            <a href="product.php?id=<?php echo $row['id']; ?>" target="_blank" class="img-wrapper">
                <img src="uploads/<?php echo $row['p_image']; ?>" alt="<?php echo htmlspecialchars($row['p_name']); ?>">
                <div class="img-overlay"><i class="fas fa-eye"></i> View Details</div>
            </a>

            <div class="product-info">
                <span class="cat-label"><?php echo $row['p_category']; ?></span>
                <h3><?php echo $row['p_name']; ?></h3>
                <p class="price">Rs. <?php echo number_format($row['p_price'],2); ?></p>
            </div>

            <a href="product.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn-view-detail">
                <i class="fas fa-arrow-right"></i> View & Order
            </a>
        </div>
        <?php endwhile; else: ?>
            <p style="text-align:center;color:#555;padding:60px 0;grid-column:1/-1;">No products found.</p>
        <?php endif; ?>
    </div>
</section>

<!-- FEATURES / ABOUT -->
<section id="features" class="features-section">
    <div class="container">
        <p class="s-eyebrow">Why Choose Us</p>
        <h2 class="s-title light">The GLOW Promise</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feat-icon"><i class="fas fa-certificate"></i></div>
                <h3>100% Authentic</h3>
                <p>Every product is sourced directly from certified brands. No counterfeits, ever.</p>
            </div>
            <div class="feature-card">
                <div class="feat-icon"><i class="fas fa-truck"></i></div>
                <h3>Island-Wide Delivery</h3>
                <p>Fast and reliable delivery across all provinces in Sri Lanka.</p>
            </div>
            <div class="feature-card">
                <div class="feat-icon"><i class="fab fa-whatsapp"></i></div>
                <h3>Easy WhatsApp Orders</h3>
                <p>Order in seconds via WhatsApp. No registration or checkout hassle.</p>
            </div>
            <div class="feature-card">
                <div class="feat-icon"><i class="fas fa-undo"></i></div>
                <h3>Easy Returns</h3>
                <p>Not satisfied? We offer hassle-free returns within 7 days of purchase.</p>
            </div>
        </div>
    </div>
</section>

<!-- SPECIAL OFFER BANNER -->
<section class="offer-banner">
    <div class="container offer-inner">
        <div class="offer-text">
            <p class="s-eyebrow" style="color:var(--pink);">Limited Time</p>
            <h2>Free Delivery on Orders<br>Over <span>Rs. 5,000</span></h2>
            <p style="color:#aaa;font-size:14px;">Use WhatsApp to place your order and get free islandwide delivery automatically applied.</p>
            <a href="#products" class="btn-main" style="margin-top:20px;display:inline-block;">Shop Now</a>
        </div>
        <div class="offer-img">
            <img src="uploads/beauty-skin-care-cosmetics_thumb.avif" alt="Offer">
        </div>
    </div>
</section>

<!-- REVIEWS -->
<section id="reviews" class="reviews-section">
    <div class="container" style="text-align:center;">
        <p class="s-eyebrow">Testimonials</p>
        <h2 class="s-title">What Customers Say</h2>
        <div class="reviews-grid">
            <div class="review-card">
                <div class="stars">⭐⭐⭐⭐⭐</div>
                <p>"Excellent products and fast delivery! The matte lipstick is amazing."</p>
                <h4>— Dilini Perera</h4>
            </div>
            <div class="review-card">
                <div class="stars">⭐⭐⭐⭐⭐</div>
                <p>"High quality skincare items. My skin feels much better now. Highly recommended!"</p>
                <h4>— Sanduni Silva</h4>
            </div>
            <div class="review-card">
                <div class="stars">⭐⭐⭐⭐⭐</div>
                <p>"Love the fragrance collection. Affordable and long-lasting. Will order again!"</p>
                <h4>— Nadeesha Fernando</h4>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer id="contact" class="jin-footer">
    <div class="container footer-content">
        <div class="footer-column brand-col">
            <div class="logo">GLOW <span>Beauty</span></div>
            <p>Premium cosmetics blending timeless elegance with modern sensibility. Your beauty, our passion.</p>
            <div class="social-links" style="margin-top:20px;">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
        <div class="footer-column">
            <h3>Shop</h3>
            <ul>
                <li><a href="index.php?category=Skincare">Skincare</a></li>
                <li><a href="index.php?category=Makeup">Makeup</a></li>
                <li><a href="index.php?category=Haircare">Haircare</a></li>
                <li><a href="index.php?category=Fragrance">Fragrance</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h3>Help</h3>
            <ul>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Delivery Info</a></li>
                <li><a href="#">Returns Policy</a></li>
                <li><a href="#contact">Contact Us</a></li>
            </ul>
        </div>
        <div class="footer-column">
            <h3>Contact</h3>
            <p><i class="fas fa-map-marker-alt"></i> No. 123, Beauty Street, Colombo 07.</p>
            <p><i class="fas fa-phone"></i> +94 77 123 4567</p>
            <p><i class="fas fa-envelope"></i> admin@glowbeauty.lk</p>
            <h3 style="margin-top:25px;">Newsletter</h3>
            <div class="newsletter-box">
                <input type="email" placeholder="Your email address">
                <button>GO</button>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container flex-between">
            <p>© 2026 GLOW Beauty. All rights reserved.</p>
            <div class="bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms</a>
            </div>
        </div>
    </div>
</footer>

<!-- WISHLIST PANEL -->
<div class="wishlist-overlay" id="wishlistOverlay" onclick="closeWishlistOnBg(event)">
    <div class="wishlist-panel">
        <div class="wishlist-header">
            <h3><i class="fas fa-heart"></i> My Wishlist</h3>
            <button onclick="toggleWishlist()"><i class="fas fa-times"></i></button>
        </div>
        <div class="wishlist-body" id="wishlistBody"><p class="empty-msg">Your wishlist is empty.</p></div>
    </div>
</div>

<!-- SCROLL TOP -->
<button class="scroll-top" id="scrollTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="fas fa-chevron-up"></i>
</button>

<script src="script.js"></script>
</body>
</html>
