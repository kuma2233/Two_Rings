<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:login.php');
    exit();
}

if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (float) $_POST['price']; // Ensuring it's treated as a float
    $details = mysqli_real_escape_string($conn, $_POST['details']);
    $category = (int) $_POST['category']; // Ensuring it's treated as an integer

    // Image Upload Handling
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['image']['name'];
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = 'uploaded_img/' . $image;

        // Check if product name already exists
        $select_product_name = mysqli_query($conn, "SELECT name FROM `products` WHERE name = '$name'") or die(mysqli_error($conn));

        if (mysqli_num_rows($select_product_name) > 0) {
            $message[] = 'Product name already exists!';
        } else {
            // Check image size before proceeding (Max: 2MB)
            if ($image_size > 2000000) {
                $message[] = 'Image size is too large!';
            } else {
                // Prepare the statement
                $stmt = $conn->prepare("INSERT INTO `products` (name, details, price, image, category) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("ssdsi", $name, $details, $price, $image, $category);

                if ($stmt->execute()) {
                    move_uploaded_file($image_tmp_name, $image_folder);
                    $message[] = 'Product added successfully!';
                } else {
                    $message[] = 'Failed to add product!';
                }

                $stmt->close();
            }
        }
    } else {
        $message[] = 'Image upload failed!';
    }
}

// Category mapping
$category_names = [
    1 => "Invitation",
    2 => "Photography",
    3 => "Videography",
    4 => "Decoration",
    5 => "Flowers",
    6 => "Salon",
    7 => "Wedding Stage"
];

if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];

    // Get image name before deleting product
    $select_delete_image = mysqli_query($conn, "SELECT image FROM `products` WHERE id = '$delete_id'") or die(mysqli_error($conn));
    $fetch_delete_image = mysqli_fetch_assoc($select_delete_image);

    if ($fetch_delete_image) {
        unlink('uploaded_img/' . $fetch_delete_image['image']);
    }

    // Delete from products, wishlist, and cart
    mysqli_query($conn, "DELETE FROM `products` WHERE id = '$delete_id'") or die(mysqli_error($conn));
    mysqli_query($conn, "DELETE FROM `wishlist` WHERE pid = '$delete_id'") or die(mysqli_error($conn));
    mysqli_query($conn, "DELETE FROM `cart` WHERE pid = '$delete_id'") or die(mysqli_error($conn));

    header('location:admin_products.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body style="background-color:#d7cde3">
   
<?php @include 'admin_header.php'; ?>

<section class="add-products">
    <form action="" method="POST" enctype="multipart/form-data">
        <h3>Add New Product</h3>
        <input type="text" class="box" required placeholder="Enter product name" name="name">
        <input type="number" min="0" step="0.01" class="box" required placeholder="Enter product price" name="price">
        <textarea name="details" class="box" required placeholder="Enter product details" cols="30" rows="10"></textarea>
        <input type="file" accept="image/jpg, image/jpeg, image/png" required class="box" name="image">

        <select name="category" class="box" required>
            <?php foreach ($category_names as $key => $value) { ?>
                <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
            <?php } ?>
        </select> <br><br>

        <input type="submit" value="Add Product" name="add_product" class="btn">
    </form>
</section>

<section class="show-products">
    <div class="box-container">
        <?php
        $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die(mysqli_error($conn));

        if (mysqli_num_rows($select_products) > 0) {
            while ($fetch_products = mysqli_fetch_assoc($select_products)) {
                ?>
                <div class="box">
                    <div class="price">Rs <?php echo number_format($fetch_products['price']); ?>/-</div>
                    <img class="image" src="uploaded_img/<?php echo htmlspecialchars($fetch_products['image']); ?>" alt="">
                    <div class="name"><?php echo htmlspecialchars($fetch_products['name']); ?></div>
                    <div class="details"><?php echo htmlspecialchars($fetch_products['details']); ?></div>
                    <div class="category">Category: <?php echo $category_names[$fetch_products['category']] ?? 'Unknown'; ?></div>
                    <a href="admin_update_product.php?update=<?php echo $fetch_products['id']; ?>" class="option-btn">Update</a>
                    <a href="admin_products.php?delete=<?php echo $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('Delete this product?');">Delete</a>
                </div>
                <?php
            }
        } else {
            echo '<p class="empty">No products added yet!</p>';
        }
        ?>
    </div>
</section>

<script src="js/admin_script.js"></script>

</body>
</html>
