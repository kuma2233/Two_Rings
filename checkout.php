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
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shopping Cart</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="margin:0; font-family:Arial, sans-serif; background:#fff0f5; color:#333; font-size:18px;">

<!-- Navbar -->
<div style="background:#ff6699; padding:15px; display:flex; justify-content:space-between; align-items:center;">
   <h2 style="color:white; margin:0; font-size:26px;">2 Rings</h2>
   <div>
      <a href="home.php" style="color:white; margin:0 15px; font-size:20px; text-decoration:none;">Home</a>
      <a href="shop.php" style="color:white; margin:0 15px; font-size:20px; text-decoration:none;">Shop</a>
      <a href="orders.php" style="color:white; margin:0 15px; font-size:20px; text-decoration:none;">Orders</a>
      <a href="account.php" style="color:white; margin:0 15px; font-size:20px; text-decoration:none;">Account</a>
      <a href="cart.php" style="color:white; margin:0 15px; font-size:20px; text-decoration:none;"><i class="fas fa-shopping-cart"></i> Cart</a>
   </div>
</div>

<section style="padding:40px; text-align:center;">
    <h1 style="font-size:30px; color:#e75480; margin-bottom:10px;">Shopping Cart</h1>
    <p style="font-size:20px;"><a href="home.php" style="color:#ff6699; text-decoration:none;">Home</a> / Cart</p>
</section>

<section style="padding:20px; max-width:1200px; margin:auto;">

    <h2 style="font-size:26px; margin-bottom:20px;">Products Added</h2>

    <div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center;">

    <?php
        $grand_total = 0;
        $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
        if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
    ?>
    <div style="background:white; border:1px solid #ddd; padding:20px; width:280px; border-radius:10px; text-align:center; font-size:18px;">
        <a href="cart.php?delete=<?php echo $fetch_cart['id']; ?>" style="color:red; float:right; font-size:20px;" onclick="return confirm('delete this from cart?');"><i class="fas fa-times"></i></a>
        <a href="view_page.php?pid=<?php echo $fetch_cart['pid']; ?>" style="float:left; color:#555; font-size:20px;"><i class="fas fa-eye"></i></a>
        <img src="uploaded_img/<?php echo $fetch_cart['image']; ?>" alt="" style="width:100%; height:200px; object-fit:cover; border-radius:10px; margin-bottom:15px;">
        <div style="font-weight:bold; font-size:20px;"><?php echo $fetch_cart['name']; ?></div>
        <div style="color:#e75480; font-size:20px; margin:10px 0;">Rs<?php echo $fetch_cart['price']; ?>/-</div>
        <form action="" method="post" style="margin:10px 0;">
            <input type="hidden" value="<?php echo $fetch_cart['id']; ?>" name="cart_id">
            <input type="number" min="1" value="<?php echo $fetch_cart['quantity']; ?>" name="cart_quantity" style="width:60px; padding:5px; font-size:18px;">
            <input type="submit" value="Update" name="update_quantity" style="padding:5px 15px; font-size:18px; background:#ff6699; color:white; border:none; border-radius:5px; cursor:pointer;">
        </form>
        <div style="margin-top:10px; font-size:18px;">Sub-total : <span style="color:#e75480;">Rs<?php echo $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']); ?>/-</span></div>
    </div>
    <?php
    $grand_total += $sub_total;
        }
    }else{
        echo '<p style="font-size:20px; text-align:center;">Your cart is empty</p>';
    }
    ?>
    </div>

    <div style="margin-top:30px; text-align:center;">
        <a href="cart.php?delete_all" onclick="return confirm('Delete all from cart?');" style="background:red; padding:12px 25px; color:white; text-decoration:none; font-size:20px; border-radius:5px; margin:5px;">Delete All</a>
    </div>

    <div style="margin-top:30px; text-align:center; font-size:22px;">
        <p>Grand Total : <span style="color:#e75480; font-weight:bold;">Rs<?php echo $grand_total; ?>/-</span></p>
        <a href="shop.php" style="background:#555; padding:12px 25px; color:white; text-decoration:none; font-size:20px; border-radius:5px; margin:5px;">Continue Shopping</a>
        <a href="#" id="checkoutBtn" style="background:#28a745; padding:12px 25px; color:white; text-decoration:none; font-size:20px; border-radius:5px; margin:5px;">Proceed to Checkout</a>
    </div>

</section>

<?php @include 'footer.php'; ?>

<script>
    // Checkout pop-up
    const checkoutBtn = document.getElementById('checkoutBtn');
    checkoutBtn.addEventListener('click', function() {
        alert('Checkout succeeded!');
        // Redirect to actual checkout page after alert
        window.location.href = 'checkout.php';
    });
</script>

</body>
</html>
