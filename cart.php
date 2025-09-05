<?php
@include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];
if(!isset($user_id)){
   header('location:login.php');
};
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$delete_id'") or die('query failed');
    header('location:cart.php');
}
if(isset($_GET['delete_all'])){
    mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
    header('location:cart.php');
};
if(isset($_POST['update_quantity'])){
    $cart_id = $_POST['cart_id'];
    $cart_quantity = $_POST['cart_quantity'];
    mysqli_query($conn, "UPDATE `cart` SET quantity = '$cart_quantity' WHERE id = '$cart_id'") or die('query failed');
    $message[] = 'cart quantity updated!';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shopping Cart</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="margin:0;font-family:Arial, sans-serif;background:#fffafc;">

<!-- NAVBAR -->
<nav style="background:#ffb6c1; padding:15px 30px; display:flex; align-items:center; justify-content:space-between; box-shadow:0 4px 10px rgba(0,0,0,0.1); position:sticky; top:0; z-index:100;">
    <div style="font-size:22px; font-weight:bold; color:#fff;">2Rings</div>
    <ul style="list-style:none; display:flex; gap:20px; margin:0; padding:0;">
        <li><a href="home.php" style="color:#fff; text-decoration:none; font-weight:bold;">Home</a></li>
        <li><a href="shop.php" style="color:#fff; text-decoration:none; font-weight:bold;">Shop</a></li>
        <li><a href="gallery.php" style="color:#fff; text-decoration:none; font-weight:bold;">Gallery</a></li>
        <li><a href="contact.php" style="color:#fff; text-decoration:none; font-weight:bold;">Contact</a></li>
        <li><a href="orders.php" style="color:#fff; text-decoration:none; font-weight:bold;">Orders</a></li>
    </ul>
    <div>
        <a href="cart.php" style="color:#fff; margin-right:15px; font-size:18px;"><i class="fas fa-shopping-cart"></i></a>
        <a href="account.php" style="color:#fff; font-size:18px;"><i class="fas fa-user"></i></a>
    </div>
</nav>

<!-- PAGE HEADING -->
<section style="text-align:center; padding:30px; background:#ffe4ec;">
    <h2 style="margin:0; font-size:28px; color:#444;">Shopping Cart</h2>
    <p style="color:#666;"> <a href="home.php" style="color:#ff6699; text-decoration:none;">Home</a> / Cart </p>
</section>

<!-- CART SECTION -->
<section style="max-width:1200px; margin:30px auto; padding:20px;">

    <h1 style="text-align:center; font-size:24px; color:#444; margin-bottom:20px;">Products Added</h1>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:20px;">
    <?php
        $grand_total = 0;
        $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
        if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
    ?>
    <div style="background:#fff; border-radius:12px; padding:20px; box-shadow:0 4px 12px rgba(0,0,0,0.1); text-align:center;">
        <a href="cart.php?delete=<?php echo $fetch_cart['id']; ?>" style="float:right; color:red; font-size:18px;" onclick="return confirm('delete this from cart?');"><i class="fas fa-times"></i></a>
        <img src="uploaded_img/<?php echo $fetch_cart['image']; ?>" alt="" style="width:100%; height:180px; object-fit:cover; border-radius:10px; margin-bottom:10px;">
        <div style="font-weight:bold; font-size:18px; color:#444;"><?php echo $fetch_cart['name']; ?></div>
        <div style="color:#ff6699; font-size:16px; margin:5px 0;">Rs<?php echo $fetch_cart['price']; ?>/-</div>
        <form action="" method="post" style="margin-top:10px;">
            <input type="hidden" value="<?php echo $fetch_cart['id']; ?>" name="cart_id">
            <input type="number" min="1" value="<?php echo $fetch_cart['quantity']; ?>" name="cart_quantity" style="width:60px; padding:5px; border:1px solid #ccc; border-radius:5px; text-align:center;">
            <input type="submit" value="Update" name="update_quantity" style="background:#ff6699; border:none; color:#fff; padding:6px 12px; border-radius:6px; cursor:pointer; margin-top:5px;">
        </form>
        <div style="margin-top:10px; color:#444;">Sub-total : <span style="font-weight:bold; color:#ff3366;">Rs<?php echo $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']); ?>/-</span></div>
    </div>
    <?php
    $grand_total += $sub_total;
        }
    }else{
        echo '<p style="text-align:center; color:#666;">Your cart is empty</p>';
    }
    ?>
    </div>

    <div style="text-align:center; margin-top:20px;">
        <a href="cart.php?delete_all" style="background:#ff4d6d; color:#fff; padding:10px 20px; border-radius:6px; text-decoration:none; margin-right:10px;" onclick="return confirm('delete all from cart?');">Delete All</a>
    </div>

    <div style="text-align:center; margin-top:20px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
        <p style="font-size:20px; color:#444;">Grand Total : <span style="font-weight:bold; color:#ff3366;">Rs<?php echo $grand_total; ?>/-</span></p>
        <a href="shop.php" style="background:#ccc; color:#444; padding:10px 20px; border-radius:6px; text-decoration:none; margin-right:10px;">Continue Shopping</a>
        <a href="checkout.php" style="background:#ff6699; color:#fff; padding:10px 20px; border-radius:6px; text-decoration:none; <?php echo ($grand_total > 1)?'':'pointer-events:none; opacity:0.5;' ?>">Proceed to Checkout</a>
    </div>

</section>

</body>
</html>
