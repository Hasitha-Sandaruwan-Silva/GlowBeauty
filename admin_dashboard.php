<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include 'db_config.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); exit();
}

// ADD
if (isset($_POST['add_product'])) {
    $name  = mysqli_real_escape_string($conn, trim($_POST['p_name']));
    $price = (float)$_POST['p_price'];
    $cat   = mysqli_real_escape_string($conn, $_POST['p_category']);
    $desc  = mysqli_real_escape_string($conn, trim($_POST['p_description'] ?? ''));
    $cols  = mysqli_real_escape_string($conn, trim($_POST['p_colors'] ?? ''));
    $img   = time() . '_' . basename($_FILES['p_image']['name']);

    if (empty($name) || $price <= 0 || empty($_FILES['p_image']['name'])) {
        $err = "Please fill all required fields.";
    } else {
        $sql = "INSERT INTO products (p_name,p_price,p_category,p_image,p_description,p_colors)
                VALUES ('$name','$price','$cat','$img','$desc','$cols')";
        if (mysqli_query($conn, $sql)) {
            move_uploaded_file($_FILES['p_image']['tmp_name'], "uploads/$img");
            header("Location: admin_dashboard.php?success=1"); exit();
        } else {
            $err = "DB error: " . mysqli_error($conn);
        }
    }
}

// DELETE
if (isset($_GET['delete'])) {
    $id  = (int)$_GET['delete'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT p_image FROM products WHERE id=$id"));
    if ($row) {
        $f = "uploads/" . $row['p_image'];
        if (file_exists($f)) unlink($f);
        mysqli_query($conn, "DELETE FROM products WHERE id=$id");
    }
    header("Location: admin_dashboard.php?deleted=1"); exit();
}

$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM products"))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin | GLOW Beauty</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;1,400&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-body">
<div class="admin-wrap">
  <aside class="admin-sidebar">
    <div class="logo">GLOW <span>Beauty</span></div>
    <nav class="admin-nav">
      <a href="admin_dashboard.php" class="admin-nav-link active"><i class="fas fa-box"></i> Products</a>
      <a href="index.php" class="admin-nav-link" target="_blank"><i class="fas fa-store"></i> View Store</a>
      <a href="logout.php" class="admin-nav-link danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
    <div class="admin-stat"><p>Total Products</p><h2><?php echo $total; ?></h2></div>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar"><h1><i class="fas fa-user-shield"></i> Admin Dashboard</h1></div>

    <!-- ADD FORM -->
    <div class="admin-card">
      <h2><i class="fas fa-plus-circle"></i> Add New Product</h2>
      <?php if (isset($_GET['success'])) echo "<p class='msg-success'><i class='fas fa-check-circle'></i> Product added!</p>"; ?>
      <?php if (isset($_GET['deleted'])) echo "<p class='msg-danger'><i class='fas fa-trash'></i> Product deleted.</p>"; ?>
      <?php if (isset($err)) echo "<p class='msg-danger'>$err</p>"; ?>

      <form method="POST" enctype="multipart/form-data" class="admin-form">
        <div class="form-row">
          <div class="form-group">
            <label>Product Name *</label>
            <input type="text" name="p_name" placeholder="e.g. Rose Glow Serum" required>
          </div>
          <div class="form-group">
            <label>Price (LKR) *</label>
            <input type="number" name="p_price" placeholder="e.g. 2500" min="1" step="0.01" required>
          </div>
          <div class="form-group">
            <label>Category *</label>
            <select name="p_category">
              <option value="Skincare">Skincare</option>
              <option value="Makeup">Makeup</option>
              <option value="Haircare">Haircare</option>
              <option value="Fragrance">Fragrance</option>
            </select>
          </div>
          <div class="form-group">
            <label>Product Image *</label>
            <input type="file" name="p_image" accept="image/*" required>
          </div>
        </div>
        <div class="form-row" style="grid-template-columns:1fr;">
          <div class="form-group">
            <label>Description</label>
            <textarea name="p_description" rows="3" placeholder="Describe the product benefits..."></textarea>
          </div>
        </div>
        <div class="form-row" style="grid-template-columns:1fr;">
          <div class="form-group">
            <label>Color Variants <small style="text-transform:none;color:#555;">(comma separated — leave blank if none)</small></label>
            <input type="text" name="p_colors" placeholder="e.g. Ruby Red, Nude Beige, Berry Pink">
          </div>
        </div>
        <button type="submit" name="add_product" class="btn-save"><i class="fas fa-plus"></i> ADD PRODUCT</button>
      </form>
    </div>

    <!-- TABLE -->
    <div class="admin-card">
      <h2><i class="fas fa-boxes"></i> Current Inventory</h2>
      <div class="table-wrap">
        <table class="admin-table">
          <thead><tr><th>#</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Actions</th></tr></thead>
          <tbody>
          <?php
          $res = $conn->query("SELECT * FROM products ORDER BY id DESC");
          $i = 1;
          if ($res && $res->num_rows > 0):
              while ($row = $res->fetch_assoc()):
          ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><img src="uploads/<?php echo htmlspecialchars($row['p_image']); ?>" width="50" height="50" style="border-radius:8px;object-fit:cover;"></td>
            <td><?php echo htmlspecialchars($row['p_name']); ?></td>
            <td><span class="cat-badge"><?php echo $row['p_category']; ?></span></td>
            <td style="color:#ff69b4;font-weight:600;">Rs. <?php echo number_format($row['p_price'],2); ?></td>
            <td>
              <a href="edit.php?id=<?php echo $row['id']; ?>" class="tbl-btn edit" title="Edit"><i class="fas fa-edit"></i></a>
              <a href="admin_dashboard.php?delete=<?php echo $row['id']; ?>" class="tbl-btn del"
                 onclick="return confirm('Delete this product?')" title="Delete"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <?php endwhile; else: ?>
          <tr><td colspan="6" style="text-align:center;color:#555;padding:28px;">No products yet.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>
</body>
</html>
