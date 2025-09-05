<?php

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

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    header('location:login.php');
    exit;
}

if (isset($_POST['add_to_wishlist'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];

    $check_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE name = ? AND user_id = ?");
    $check_wishlist->bind_param("si", $product_name, $user_id);
    $check_wishlist->execute();
    $result_wishlist = $check_wishlist->get_result();

    $check_cart = $conn->prepare("SELECT * FROM cart WHERE name = ? AND user_id = ?");
    $check_cart->bind_param("si", $product_name, $user_id);
    $check_cart->execute();
    $result_cart = $check_cart->get_result();

    if ($result_wishlist->num_rows > 0) {
        $message[] = 'Already added to wishlist';
    } elseif ($result_cart->num_rows > 0) {
        $message[] = 'Already added to cart';
    } else {
        $insert_wishlist = $conn->prepare("INSERT INTO wishlist (user_id, pid, name, price, image) VALUES (?, ?, ?, ?, ?)");
        $insert_wishlist->bind_param("iisss", $user_id, $product_id, $product_name, $product_price, $product_image);
        $insert_wishlist->execute();
        $message[] = 'Product added to wishlist';
    }
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = $_POST['product_quantity'];

    $check_cart = $conn->prepare("SELECT * FROM cart WHERE name = ? AND user_id = ?");
    $check_cart->bind_param("si", $product_name, $user_id);
    $check_cart->execute();
    $result_cart = $check_cart->get_result();

    if ($result_cart->num_rows > 0) {
        $message[] = 'Already added to cart';
    } else {
        $check_wishlist = $conn->prepare("SELECT * FROM wishlist WHERE name = ? AND user_id = ?");
        $check_wishlist->bind_param("si", $product_name, $user_id);
        $check_wishlist->execute();
        $result_wishlist = $check_wishlist->get_result();

        if ($result_wishlist->num_rows > 0) {
            $delete_wishlist = $conn->prepare("DELETE FROM wishlist WHERE name = ? AND user_id = ?");
            $delete_wishlist->bind_param("si", $product_name, $user_id);
            $delete_wishlist->execute();
        }

        $insert_cart = $conn->prepare("INSERT INTO cart (user_id, pid, name, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");
        $insert_cart->bind_param("iissis", $user_id, $product_id, $product_name, $product_price, $product_quantity, $product_image);
        $insert_cart->execute();
        $message[] = 'Product added to cart';
    }
}
if(isset($_GET['search'])){
   $search_term = "%{$_GET['search']}%";
   $search_stmt = $conn->prepare("SELECT * FROM `products` WHERE name LIKE ?");
   $search_stmt->bind_param("s", $search_term);
   $search_stmt->execute();
   $result_products = $search_stmt->get_result();
} else {
   $result_products = $conn->query("SELECT * FROM `products`");
}

?>

<!DOCTYPE html>



<html lang="en">



<head>



<meta charset="UTF-8">



<meta http-equiv="X-UA-Compatible" content="IE=edge">



<meta name="viewport" content="width=device-width, initial-scale=1.0">



<title>shop</title>







<!-- font awesome cdn link -->



<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">







<!-- custom admin css file link -->



<link rel="stylesheet" href="css/style.css">







<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
          .search-bar {
            width: 30%; /* Reduced width to 30% */
            margin-bottom: 20px;
            margin-left: auto; /* Right align */
            margin-right: 150px; /* Important for right alignment */
            display: flex;
        }

        .search-bar form {
            display: flex;
            width: 100%;
        }

        .search-bar input[type="text"] {
            flex-grow: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px 0 0 5px;
            font-size: 16px;
        }

        .search-bar button {
            background-color: #e84393; /* Your desired color */
            color: white;
            padding: 8px 12px; /* Reduced padding for smaller button */
            border: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
            font-size: 14px;  /* Slightly smaller font size */
            display: flex; /* Use flexbox for alignment */
            align-items: center; /* Vertically center the icon */
            justify-content: center; /* Horizontally center the icon */
        }

        .search-bar button:hover {
            background-color: #d1347f; /* A slightly darker shade on hover */
        }

        .search-bar button i {
            margin-left: 0; /* Remove default margin */
            font-size: 14px; /* Adjust icon size as needed */
        }

        .empty {
            text-align: center;
            color: #777;
            font-style: italic;
            margin-top: 20px;
        }
    </style>

</head>
<body>
    <?php @include 'header.php'; ?>

    <section class="heading">
        <h3>Our Shop</h3>
        <p><a href="home.php">Home</a> / Shop</p>
        <div class="search-bar">
    <form action="" method="get">
        <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($_GET['search'] ?? '', ENT_QUOTES); ?>">
        <button type="submit"><i class="fas fa-search"></i></button>
    </form>
</div>

    </section>

    <section class="products">
        <?php
        foreach ($category_names as $category_id => $category_name) {
            echo "<h1 class='title' id='" . strtolower(str_replace(' ', '-', $category_name)) . "'>" . $category_name . "</h1>";
            echo "<div class='box-container'>";

            $select_products = $conn->prepare("SELECT * FROM products WHERE category = ?");
            $select_products->bind_param("i", $category_id);
            $select_products->execute();
            $result_products = $select_products->get_result();

            if ($result_products->num_rows > 0) {
                while ($fetch_products = $result_products->fetch_assoc()) {
                    echo "<form action='' method='POST' class='box'>
                        <a href='view_page.php?pid={$fetch_products['id']}' class='fas fa-eye'></a>
                        <div class='price'>Rs {$fetch_products['price']} /-</div>
                        <img src='uploaded_img/{$fetch_products['image']}' alt='' class='image'>
                        <div class='name'>{$fetch_products['name']}</div>
                        <input type='number' name='product_quantity' value='1' min='1' class='qty'>
                        <input type='hidden' name='product_id' value='{$fetch_products['id']}'>
                        <input type='hidden' name='product_name' value='{$fetch_products['name']}'>
                        <input type='hidden' name='product_price' value='{$fetch_products['price']}'>
                        <input type='hidden' name='product_image' value='{$fetch_products['image']}'>
                        <input type='submit' value='Add to Wishlist' name='add_to_wishlist' class='option-btn'>
                        <input type='submit' value='Add to Cart' name='add_to_cart' class='btn'>
                    </form>";
                }
            } else {
                echo "<p class='empty'>No products available in this category.</p>";
            }
            echo "</div>";
        }
        ?>
    </section>

    <?php @include 'footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>
