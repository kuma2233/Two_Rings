<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>about us</h3>
    <p> <a href="home.php">home</a> / about </p>
</section>

<section class="about">

    <div class="flex">

        <div class="image">
            <img src="../2 rings/uploaded_img/WhatsApp Image 2025-01-30 at 14.24.54_9bbad969.jpg" alt="">
        </div>

        <div class="content">
            <h3>why choose us?</h3>
            <p>We bring your dream wedding to life with personalized services, expert planning, and unparalleled attention to detail.</p>
            <a href="shop.php" class="btn">shop now</a>
        </div>

    </div>

    <div class="flex">

        <div class="content">
            <h3>what we provide?</h3>
            <p>From venue selection to decor, photography, and entertainment, we handle every aspect of your special day to make it unforgettable.</p>
            <a href="contact.php" class="btn">contact us</a>
        </div>

        <div class="image">
            <img src="../2 rings/uploaded_img/WhatsApp Image 2025-01-30 at 14.28.52_644f165d.jpg" alt="">
        </div>

    </div>

    <div class="flex">

        <div class="image">
            <img src="../2 rings/uploaded_img/WhatsApp Image 2025-01-30 at 14.33.12_af843e4a.jpg" alt="">
        </div>

        <div class="content">
            <h3>who we are?</h3>
            <p>We are a dedicated team of wedding planners with years of experience in creating magical and memorable events tailored to your vision.</p>
            <a href="gallery.php" class="btn">gallery</a>
        </div>

    </div>

</section>













<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>