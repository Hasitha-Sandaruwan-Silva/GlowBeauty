<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include 'db_config.php';

// Auth Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); 
    exit();
}


if (!isset($_GET['id'])) { 
    header("Location: admin_dashboard.php"); 
    exit(); 
}

$id = (int)$_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($res);

if (!$row) { 
    header("Location: admin_dashboard.php"); 
    exit(); 
}


if (isset($_POST['update_product'])) {
    $name  = mysqli_real_escape_string($conn, trim($_POST['p_name']));
    $price = (float)$_POST['p_price'];
    $cat   = mysqli_real_escape_string($conn, $_POST['p_category']);
    $desc  = mysqli_real_escape_string($conn, trim($_POST['p_description'] ?? ''));
    $cols  = mysqli_real_escape_string($conn, trim($_POST['p_colors'] ?? ''));
    $pid   = (int)$_POST['p_id'];


    if (!empty($_FILES['p_image']['name'])) {
        $img = time() . '_' . basename($_FILES['p_image']['name']);
        move_uploaded_file($_FILES['p_image']['tmp_name'], "uploads/$img");
        $sql = "UPDATE products SET p_name='$name', p_price='$price', p_category='$cat', p_image='$img', p_description='$desc', p_colors='$cols' WHERE id=$pid";
    } else {
        $sql = "UPDATE products SET p_name='$name', p_price='$price', p_category='$cat', p_description='$desc', p_colors='$cols' WHERE id=$pid";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: admin_dashboard.php?success=1"); 
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Product | GLOW Beauty</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-body edit-page">

    <div class="edit-box">
        <h2><i class="fas fa-edit"></i> Edit Product</h2>
        
        <form method="POST" enctype="multipart/form-data" class="admin-form">
            <input type="hidden" name="p_id" value="<?= $row['id'] ?>">

            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="p_name" value="<?= htmlspecialchars($row['p_name']) ?>" required>
            </div>

            <div class="form-group">
                <label>Price (LKR) *</label>
                <input type="number" name="p_price" value="<?= $row['p_price'] ?>" min="1" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Category *</label>
                <select name="p_category">
                    <?php 
                    $categories = ['Skincare', 'Makeup', 'Haircare', 'Fragrance'];
                    foreach ($categories as $c): 
                        $selected = ($row['p_category'] == $c) ? 'selected' : '';
                    ?>
                        <option value="<?= $c ?>" <?= $selected ?>><?= $c ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="p_description" rows="3"><?= htmlspecialchars($row['p_description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Color Variants <small>(comma separated)</small></label>
                <input type="text" name="p_colors" value="<?= htmlspecialchars($row['p_colors'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Current Image</label>
                <div class="current-img-preview">
                    <img src="uploads/<?= htmlspecialchars($row['p_image']) ?>" alt="Product">
                </div>
            </div>

            <div class="form-group">
                <label>Change Image <small>(optional)</small></label>
                <input type="file" name="p_image" accept="image/*">
            </div>

            <button type="submit" name="update_product" class="btn-save full-width">
                <i class="fas fa-save"></i> SAVE CHANGES
            </button>
            
            <a href="admin_dashboard.php" class="back-link">← Cancel</a>
        </form>
    </div>

</body>
</html>