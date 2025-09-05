<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login - 2Rings</title>

   <!-- Font Awesome CDN Link -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom CSS File Link -->
   <link rel="stylesheet" href="css/style.css">

   <style>
      :root {
         --pink: #e84393;
         --white: #fff;
         --light-color: #666;
         --black: #333;
         --box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
      }

      body {
         background-color: #fbf0f0;
         font-family: 'Poppins', sans-serif;
         color: var(--black);
         line-height: 1.6;
      }

      .header {
         position: sticky;
         top: 0;
         left: 0;
         right: 0;
         background-color: var(--white);
         z-index: 1000;
         box-shadow: var(--box-shadow);
         padding: 1.5rem 2rem;
         text-align: center;
      }

      .header .logo {
         font-size: 2.5rem;
         color: var(--pink);
         font-weight: 700;
      }

      .message {
         position: fixed;
         top: 2rem;
         right: 2rem;
         background-color: var(--white);
         padding: 1rem 2rem;
         border-left: 0.5rem solid var(--pink);
         box-shadow: var(--box-shadow);
         z-index: 1000;
         display: flex;
         align-items: center;
         justify-content: space-between;
         animation: fadeIn 0.5s ease;
      }

      .message span {
         font-size: 1.6rem;
         color: var(--black);
      }

      .message i {
         font-size: 2rem;
         color: var(--light-color);
         cursor: pointer;
         margin-left: 1rem;
      }

      .message i:hover {
         color: var(--pink);
      }

     
      
      .homee {
            height: 70vh; 
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 5rem 2rem;
            background: linear-gradient(rgba(255, 255, 255, 0.7), rgba(255, 255, 255, 0.7)), 
                        url('images/photo_7.jpg') no-repeat center center/cover;
            background-color: #f8f9fa; /* Fallback color */
        }

      .homee .content {
         max-width: 800px;
         margin: 0 auto;
      }

      .homee .content h3 {
         font-size: 4rem;
         color: var(--pink);
         margin-bottom: 1rem;
      }

      .homee .content p {
         font-size: 1.8rem;
         color: var(--light-color);
         margin-bottom: 2rem;
      }

      .homee .content .btn {
         display: inline-block;
         padding: 1rem 2rem;
         font-size: 1.6rem;
         color: var(--white);
         background-color: var(--pink);
         border-radius: 0.5rem;
         text-transform: uppercase;
         transition: background-color 0.3s ease;
      }

      .homee .content .btn:hover {
         background-color: #d6336c;
      }

      .home-contact {

         padding: 5rem 0;
         text-align: center;
         background-color: var(--white);
      }

      .home-contact .content {
         max-width: 800px;
         margin: 0 auto;
      }

      .home-contact .content h3 {
         font-size: 2.5rem;
         color: var(--black);
         margin-bottom: 2rem;
      }

      .home-contact .content .btn {
         display: inline-block;
         padding: 1rem 2rem;
         font-size: 1.6rem;
         color: var(--white);
         background-color: var(--pink);
         border-radius: 0.5rem;
         text-transform: uppercase;
         transition: background-color 0.3s ease;
      }

      .home-contact .content .btn:hover {
         background-color: #d6336c;
      }
   </style>

</head>
<body>

<!-- Header Section -->
<header class="header">
   <div class="logo">2Rings</div>
</header>

<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<section class="homee">
   <div class="content">
      <h3>Weddings</h3>
      <p>Your love, your story—perfectly planned.</p>
      
   </div>
</section>

<section class="home-contact">
   <div class="content">
      <h3>Join with us to access exclusive wedding products, special discounts, and a seamless shopping experience. Save your favorite items, and receive personalized recommendations for flowers, invitations, decorations, and more. Enjoy hassle-free shopping with easy checkout and exclusive member offers!</h3>
      <a href="login.php" class="btn">Login</a>
   </div>
</section>

</body>

<?php @include 'footer.php'; ?>

</html>