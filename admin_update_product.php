<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:login.php');
    exit();
}

if (isset($_POST['update_product'])) {
    $update_p_id = (int)$_POST['update_p_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (float)$_POST['price'];
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $category = (int)$_POST['category'];
    $old_image = $_POST['update_p_image'];

    // Update product details
    $stmt = $conn->prepare("UPDATE `products` SET name = ?, details = ?, price = ?, category = ? WHERE id = ?");
    $stmt->bind_param("ssdii", $name, $details, $price, $category, $update_p_id);
    $stmt->execute();
    $stmt->close();

    // Handle image upload
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = 'uploaded_img/' . $image;

        if ($image_size > 2000000) {
            $message[] = 'Image file size is too large!';
        } else {
            $stmt = $conn->prepare("UPDATE `products` SET image = ? WHERE id = ?");
            $stmt->bind_param("si", $image, $update_p_id);
            $stmt->execute();
            $stmt->close();
            move_uploaded_file($image_tmp_name, $image_folder);
            unlink('uploaded_img/' . $old_image);
        }
    }

    $message[] = 'Product updated successfully!';
}

$category_names = [
    1 => "Invitation",
    2 => "Photography",
    3 => "Videography",
    4 => "Decoration",
    5 => "Flowers",
    6 => "Salon",
    7 => "Wedding Stage"
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body style="background-color:#d7cde3">

<?php @include 'admin_header.php'; ?>

<section class="update-product">

    <?php
    if (isset($_GET['update'])) {
        $update_id = (int)$_GET['update'];
        $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$update_id'") or die('Query failed');
        if (mysqli_num_rows($select_products) > 0) {
            $fetch_products = mysqli_fetch_assoc($select_products);
    ?>
    
    <form action="" method="post" enctype="multipart/form-data">
        <h3>Update Product</h3>
        <img src="uploaded_img/<?php echo htmlspecialchars($fetch_products['image']); ?>" class="image" alt="">
        <input type="hidden" value="<?php echo $fetch_products['id']; ?>" name="update_p_id">
        <input type="hidden" value="<?php echo htmlspecialchars($fetch_products['image']); ?>" name="update_p_image">
        <input type="text" class="box" value="<?php echo htmlspecialchars($fetch_products['name']); ?>" required placeholder="Update product name" name="name">
        <input type="number" min="0" step="0.01" class="box" value="<?php echo $fetch_products['price']; ?>" required placeholder="Update product price" name="price">
        <textarea name="details" class="box" required placeholder="Update product details" cols="30" rows="10"><?php echo htmlspecialchars($fetch_products['details']); ?></textarea>
        
        <select name="category" class="box" required>
            <?php foreach ($category_names as $key => $value) { ?>
                <option value="<?php echo $key; ?>" <?php echo ($fetch_products['category'] == $key) ? 'selected' : ''; ?>><?php echo $value; ?></option>
            <?php } ?>
        </select>

        <input type="file" accept="image/jpg, image/jpeg, image/png" class="box" name="image">
        <input type="submit" value="Update Product" name="update_product" class="btn">
        <a href="admin_products.php" class="option-btn">Go Back</a>
    </form>
    
    <?php
        } else {
            echo '<p class="empty">No product selected for update</p>';
        }
    } else {
        echo '<p class="empty">No update ID provided</p>';
    }
    ?>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>
