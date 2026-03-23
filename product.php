<?php
session_start();
include 'db_config.php';
if (!isset($_GET['id'])) { header("Location: index.php"); exit(); }
$id = (int)$_GET['id'];
$p  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
if (!$p) { header("Location: index.php"); exit(); }

$cat     = mysqli_real_escape_string($conn, $p['p_category']);
$related = mysqli_query($conn, "SELECT * FROM products WHERE p_category='$cat' AND id != $id LIMIT 4");

$wa_msg  = urlencode("Hi GLOW Beauty! 👋\n\nI'd like to order:\n\n🛍️ *" . $p['p_name'] . "*\n💰 Rs. " . number_format($p['p_price'],2) . "\n📦 Category: " . $p['p_category'] . "\n\nPlease confirm availability & delivery. Thank you!");
$wa_link = "https://wa.me/94785666958?text=" . $wa_msg;

// Parse colors
$colors = [];
if (!empty($p['p_colors'])) {
    $colors = array_filter(array_map('trim', explode(',', $p['p_colors'])));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?php echo htmlspecialchars($p['p_name']); ?> | GLOW Beauty</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #0a0a0a; }
        .pd-wrap { display: grid; grid-template-columns: 1fr 1fr; min-height: calc(100vh - 58px); }

        /* LEFT */
        .pd-left { position: sticky; top: 58px; height: calc(100vh - 58px); background: #0f0f0f; overflow: hidden; }
        .pd-left-glow { position: absolute; inset: 0; background: radial-gradient(ellipse at 40% 50%, rgba(233,30,140,.12) 0%, transparent 65%); pointer-events: none; }
        .pd-left img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .7s; }
        .pd-left:hover img { transform: scale(1.04); }
        .pd-cat-pill { position: absolute; top: 26px; left: 26px; z-index: 5; background: #e91e8c; color: #fff; padding: 6px 16px; border-radius: 50px; font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; }
        .pd-back { position: absolute; top: 26px; right: 26px; z-index: 5; background: rgba(0,0,0,.55); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,.1); color: #fff; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: .2s; }
        .pd-back:hover { background: rgba(233,30,140,.5); }

        /* RIGHT */
        .pd-right { padding: 55px 50px 80px; background: #0a0a0a; overflow-y: auto; animation: fadeUp .45s ease both; }
        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

        .pd-eyebrow { font-size: 11px; letter-spacing: 4px; text-transform: uppercase; color: #e91e8c; margin: 40px 0 10px; }
        .pd-title { font-family: 'Cormorant Garamond', serif; font-size: 46px; font-weight: 600; line-height: 1.1; color: #fff; margin: 0 0 6px; }
        .pd-title em { font-style: italic; color: #ff69b4; }
        .pd-hr { width: 52px; height: 2px; background: linear-gradient(90deg, #e91e8c, transparent); margin: 18px 0 22px; border-radius: 2px; }

        .pd-price { font-family: 'Cormorant Garamond', serif; font-size: 42px; font-weight: 600; color: #fff; line-height: 1; margin-bottom: 24px; }
        .pd-price small { font-size: 16px; color: #555; font-family: 'DM Sans', sans-serif; margin-right: 5px; }

        /* Tags */
        .pd-tags { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 26px; }
        .pd-tag { background: #141414; border: 1px solid #222; color: #888; padding: 6px 14px; border-radius: 50px; font-size: 12px; display: flex; align-items: center; gap: 6px; }
        .pd-tag i { color: #e91e8c; font-size: 10px; }

        /* Description */
        .pd-desc { border-left: 3px solid #e91e8c; padding-left: 16px; margin-bottom: 28px; }
        .pd-desc p { color: #888; font-size: 14px; line-height: 1.85; margin: 0; }

        /* Colors */
        .pd-colors { margin-bottom: 28px; }
        .pd-colors h4 { font-size: 11px; text-transform: uppercase; letter-spacing: 2px; color: #e91e8c; margin: 0 0 12px; }
        .color-options { display: flex; gap: 8px; flex-wrap: wrap; }
        .color-opt { padding: 7px 16px; border-radius: 50px; border: 1px solid #2a2a2a; color: #aaa; font-size: 12px; cursor: pointer; transition: .2s; background: #141414; }
        .color-opt:hover, .color-opt.selected { border-color: #e91e8c; color: #fff; background: rgba(233,30,140,.1); }

        /* Highlights */
        .pd-highlights { background: #111; border: 1px solid #1e1e1e; border-radius: 14px; padding: 22px; margin-bottom: 28px; }
        .pd-highlights h4 { color: #e91e8c; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; margin: 0 0 14px; }
        .highlight-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
        .highlight-list li { display: flex; align-items: flex-start; gap: 10px; color: #aaa; font-size: 13px; line-height: 1.5; }
        .highlight-list li::before { content: '✦'; color: #e91e8c; font-size: 9px; margin-top: 3px; flex-shrink: 0; }

        /* CTA */
        .pd-cta { display: flex; flex-direction: column; gap: 10px; margin-bottom: 30px; }
        .btn-wa { display: flex; align-items: center; justify-content: center; gap: 11px; background: linear-gradient(135deg,#25d366,#128c7e); color: #fff; padding: 17px 28px; border-radius: 13px; font-weight: 600; font-size: 15px; transition: .3s; box-shadow: 0 8px 26px rgba(37,211,102,.18); }
        .btn-wa:hover { transform: translateY(-3px); box-shadow: 0 14px 35px rgba(37,211,102,.32); }
        .btn-wa i { font-size: 21px; }
        .btn-row2 { display: flex; gap: 10px; }
        .btn-ol { flex: 1; display: flex; align-items: center; justify-content: center; gap: 7px; background: transparent; border: 1px solid #1e1e1e; color: #888; padding: 13px; border-radius: 11px; cursor: pointer; font-size: 13px; font-family: 'DM Sans',sans-serif; font-weight: 500; transition: .2s; }
        .btn-ol:hover { border-color: #e91e8c; color: #e91e8c; }
        .btn-ol.active { border-color: #ff69b4; color: #ff69b4; }

        /* Trust */
        .pd-trust { display: flex; gap: 14px; flex-wrap: wrap; padding-top: 25px; border-top: 1px solid #141414; margin-bottom: 45px; }
        .trust-item { display: flex; align-items: center; gap: 9px; flex: 1; min-width: 125px; }
        .trust-icon { width: 36px; height: 36px; background: #141414; border: 1px solid #222; border-radius: 9px; display: flex; align-items: center; justify-content: center; color: #e91e8c; font-size: 13px; flex-shrink: 0; }
        .trust-text h4 { margin: 0; font-size: 11px; color: #ddd; }
        .trust-text p  { margin: 0; font-size: 10px; color: #555; }

        /* Related */
        .related-section { padding: 55px 0; background: #060606; border-top: 1px solid #141414; }
        .related-grid { display: grid; grid-template-columns: repeat(auto-fill,minmax(215px,1fr)); gap: 22px; margin-top: 28px; }
        .related-card { background: #111; border: 1px solid #1a1a1a; border-radius: 14px; overflow: hidden; transition: .3s; display: block; }
        .related-card:hover { border-color: #e91e8c; transform: translateY(-5px); }
        .related-card img { width: 100%; height: 195px; object-fit: cover; display: block; }
        .related-card-info { padding: 14px; }
        .related-card-info h4 { color: #eee; font-size: 13px; margin: 7px 0 4px; }
        .related-card-info p { color: #e91e8c; font-weight: 600; font-size: 13px; margin: 0; }

        @media (max-width: 880px) {
            .pd-wrap { grid-template-columns: 1fr; }
            .pd-left { position: relative; height: 55vw; min-height: 260px; }
            .pd-right { padding: 30px 22px 55px; }
            .pd-title { font-size: 32px; }
            .pd-price { font-size: 32px; }
        }
    </style>
</head>
<body>
<nav class="navbar">
  <div class="container flex-between">
    <a href="index.php" class="logo-link"><div class="logo">GLOW <span>Beauty</span></div></a>
    <ul class="nav-links" style="display:flex;">
      <li><a href="index.php">← Back to Store</a></li>
      <li>
        <a href="javascript:void(0)" onclick="toggleWishlist()" class="wishlist-nav">
          <i class="fas fa-heart"></i> Wishlist
          <span class="wishlist-count" id="wishlistCount">0</span>
        </a>
      </li>
    </ul>
  </div>
</nav>

<div class="pd-wrap">
  <!-- LEFT: IMAGE -->
  <div class="pd-left">
    <div class="pd-left-glow"></div>
    <span class="pd-cat-pill"><?php echo $p['p_category']; ?></span>
    <a href="javascript:history.back()" class="pd-back" title="Back"><i class="fas fa-arrow-left"></i></a>
    <img src="uploads/<?php echo htmlspecialchars($p['p_image']); ?>" alt="<?php echo htmlspecialchars($p['p_name']); ?>">
  </div>

  <!-- RIGHT: INFO -->
  <div class="pd-right">
    <p class="pd-eyebrow"><?php echo $p['p_category']; ?> · GLOW Beauty</p>
    <h1 class="pd-title"><?php
      $words = explode(' ', $p['p_name']);
      $half  = ceil(count($words) / 2);
      echo implode(' ', array_slice($words, 0, $half));
      if (count($words) > 1) echo ' <em>' . implode(' ', array_slice($words, $half)) . '</em>';
    ?></h1>
    <div class="pd-hr"></div>

    <div class="pd-price"><small>LKR</small><?php echo number_format($p['p_price'], 2); ?></div>

    <div class="pd-tags">
      <span class="pd-tag"><i class="fas fa-check-circle"></i> In Stock</span>
      <span class="pd-tag"><i class="fas fa-truck"></i> Fast Delivery</span>
      <span class="pd-tag"><i class="fas fa-certificate"></i> Authentic</span>
      <span class="pd-tag"><i class="fas fa-undo"></i> 7-Day Return</span>
    </div>

    <!-- Description -->
    <div class="pd-desc">
      <p><?php
        echo !empty($p['p_description'])
          ? htmlspecialchars($p['p_description'])
          : "Premium quality " . strtolower($p['p_category']) . " product from GLOW Beauty. Crafted for all skin types, delivering visible results effortlessly.";
      ?></p>
    </div>

    <!-- Color variants (only if they exist) -->
    <?php if (!empty($colors)): ?>
    <div class="pd-colors">
      <h4>Available Shades</h4>
      <div class="color-options">
        <?php foreach ($colors as $i => $c): ?>
        <span class="color-opt<?php echo $i===0?' selected':''; ?>" onclick="selectColor(this)"><?php echo htmlspecialchars($c); ?></span>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Highlights -->
    <div class="pd-highlights">
      <h4>Product Highlights</h4>
      <ul class="highlight-list">
        <li>Premium <?php echo strtolower($p['p_category']); ?> formulation</li>
        <li>Suitable for all skin types</li>
        <li>Dermatologically tested & certified</li>
        <li>Free from harmful parabens and sulfates</li>
        <li>Cruelty-free & sustainably sourced</li>
      </ul>
    </div>

    <!-- CTA -->
    <div class="pd-cta">
      <a href="<?php echo $wa_link; ?>" target="_blank" class="btn-wa" id="waBtn">
        <i class="fab fa-whatsapp"></i>
        Order via WhatsApp · Rs. <?php echo number_format($p['p_price'],2); ?>
      </a>
      <div class="btn-row2">
        <button class="btn-ol" id="wishBtn"
          onclick="toggleWishlistItem(<?php echo $p['id'];?>,'<?php echo htmlspecialchars($p['p_name'],ENT_QUOTES);?>',<?php echo $p['p_price'];?>,'uploads/<?php echo $p['p_image'];?>',event);updateWishBtn();">
          <i class="fas fa-heart"></i> Add to Wishlist
        </button>
        <a href="index.php?category=<?php echo urlencode($p['p_category']); ?>" class="btn-ol">
          <i class="fas fa-th"></i> More <?php echo $p['p_category']; ?>
        </a>
      </div>
    </div>

    <!-- Trust badges -->
    <div class="pd-trust">
      <div class="trust-item"><div class="trust-icon"><i class="fas fa-shield-alt"></i></div><div class="trust-text"><h4>Secure Order</h4><p>100% safe via WhatsApp</p></div></div>
      <div class="trust-item"><div class="trust-icon"><i class="fas fa-truck"></i></div><div class="trust-text"><h4>Island-Wide</h4><p>Delivery in 2–4 days</p></div></div>
      <div class="trust-item"><div class="trust-icon"><i class="fas fa-undo-alt"></i></div><div class="trust-text"><h4>Easy Returns</h4><p>7-day return policy</p></div></div>
      <div class="trust-item"><div class="trust-icon"><i class="fas fa-headset"></i></div><div class="trust-text"><h4>Support</h4><p>Mon–Sat, 9am–7pm</p></div></div>
    </div>
  </div>
</div>

<!-- RELATED -->
<?php if (mysqli_num_rows($related) > 0): ?>
<section class="related-section">
  <div class="container">
    <p class="s-eyebrow" style="text-align:center;">You May Also Like</p>
    <h2 class="s-title light" style="text-align:center;">More <?php echo $p['p_category']; ?></h2>
    <div class="related-grid">
      <?php while ($r = mysqli_fetch_assoc($related)): ?>
      <a href="product.php?id=<?php echo $r['id']; ?>" class="related-card" target="_blank">
        <img src="uploads/<?php echo htmlspecialchars($r['p_image']); ?>" alt="<?php echo htmlspecialchars($r['p_name']); ?>">
        <div class="related-card-info">
          <span class="cat-label"><?php echo $r['p_category']; ?></span>
          <h4><?php echo htmlspecialchars($r['p_name']); ?></h4>
          <p>Rs. <?php echo number_format($r['p_price'],2); ?></p>
        </div>
      </a>
      <?php endwhile; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- WISHLIST -->
<div class="wishlist-overlay" id="wishlistOverlay" onclick="closeWishlistOnBg(event)">
  <div class="wishlist-panel">
    <div class="wishlist-header">
      <h3><i class="fas fa-heart"></i> My Wishlist</h3>
      <button onclick="toggleWishlist()"><i class="fas fa-times"></i></button>
    </div>
    <div class="wishlist-body" id="wishlistBody"><p class="empty-msg">Your wishlist is empty.</p></div>
  </div>
</div>

<script src="script.js"></script>
<script>
// Color selection — update WhatsApp message
var baseWA = <?php echo json_encode($wa_link); ?>;
var selectedColor = <?php echo !empty($colors) ? json_encode($colors[0]) : 'null'; ?>;

function selectColor(el) {
    document.querySelectorAll('.color-opt').forEach(function(e){ e.classList.remove('selected'); });
    el.classList.add('selected');
    selectedColor = el.textContent;
    updateWALink();
}
function updateWALink() {
    if (!selectedColor) return;
    var msg = "Hi GLOW Beauty! 👋\n\nI'd like to order:\n\n🛍️ *<?php echo addslashes($p['p_name']); ?>*\n🎨 Shade: " + selectedColor + "\n💰 Rs. <?php echo number_format($p['p_price'],2); ?>\n📦 Category: <?php echo $p['p_category']; ?>\n\nPlease confirm availability & delivery. Thank you!";
    document.getElementById('waBtn').href = "https://wa.me/94785666958?text=" + encodeURIComponent(msg);
}

function updateWishBtn() {
    var list   = JSON.parse(localStorage.getItem('glowWishlist') || '[]');
    var inList = list.some(function(i){ return i.id == <?php echo $p['id']; ?>; });
    var btn    = document.getElementById('wishBtn');
    if (!btn) return;
    btn.classList.toggle('active', inList);
    btn.innerHTML = (inList ? '<i class="fas fa-heart"></i> In Wishlist' : '<i class="fas fa-heart"></i> Add to Wishlist');
}
document.addEventListener('DOMContentLoaded', function(){ updateWishBtn(); updateWishlistCount(); });
</script>
</body>
</html>
