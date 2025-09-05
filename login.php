<?php

@include 'config.php';

session_start();

if(isset($_POST['submit'])){

   $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
   $email = mysqli_real_escape_string($conn, $filter_email);
   $filter_pass = filter_var($_POST['pass'], FILTER_SANITIZE_STRING);
   $pass = mysqli_real_escape_string($conn, md5($filter_pass));

   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){
      
      $row = mysqli_fetch_assoc($select_users);

      if($row['user_type'] == 'admin'){

         $_SESSION['admin_name'] = $row['name'];
         $_SESSION['admin_email'] = $row['email'];
         $_SESSION['admin_id'] = $row['id'];
         header('location:admin_page.php');
         exit(); 

      }elseif($row['user_type'] == 'user'){

         $_SESSION['user_name'] = $row['name'];
         $_SESSION['user_email'] = $row['email'];
         $_SESSION['user_id'] = $row['id'];

         // Welcome message
         $_SESSION['welcome_message'] = "Welcome, " . $_SESSION['user_name'] . "!";

         header('location:home.php');
         exit(); 

      }else{
         $message[] = 'No user found!';
      }

   }else{
      $message[] = 'Incorrect email or password!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background-color:#fdecef; font-family: Arial, sans-serif;">

<?php
// Error or status messages
if(isset($message)){
   foreach($message as $message){
      echo '
      <div style="margin:10px auto; width:400px; padding:12px; background:#ffe3eb; color:#b23a48; border:1px solid #ff9aa2; border-radius:6px; text-align:center; font-weight:bold;">
         <span>'.$message.'</span>
         <i class="fas fa-times" style="float:right; cursor:pointer;" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}

// Display welcome message once
if(isset($_SESSION['welcome_message'])){
    echo '<div style="margin:10px auto; width:400px; padding:12px; background:#ffccd5; color:#6d214f; border-radius:6px; text-align:center; font-weight:bold;">' 
        . $_SESSION['welcome_message'] . 
        '<i class="fas fa-times" style="float:right; cursor:pointer;" onclick="this.parentElement.remove();"></i></div>';
    unset($_SESSION['welcome_message']);
}
?>

<section style="display:flex; justify-content:center; align-items:center; height:100vh;">

   <form action="" method="post" 
         style="background:#fff0f5; padding:30px; border-radius:12px; box-shadow:0px 4px 15px rgba(0,0,0,0.1); width:350px; text-align:center;">

      <h3 style="margin-bottom:20px; font-size:22px; color:#b23a48;">Login Now</h3>

      <input type="email" name="email" placeholder="Enter your email" required
         style="width:100%; padding:12px; margin:10px 0; border:1px solid #f8a5c2; border-radius:6px; font-size:14px; background:#fff;">

      <input type="password" name="pass" placeholder="Enter your password" required
         style="width:100%; padding:12px; margin:10px 0; border:1px solid #f8a5c2; border-radius:6px; font-size:14px; background:#fff;">

      <input type="submit" name="submit" value="Login Now"
         style="background:#ff7b9c; color:white; border:none; padding:12px; width:100%; margin:15px 0; border-radius:6px; font-size:16px; cursor:pointer; transition:0.3s;">
      
      <p style="margin-top:15px; font-size:14px; color:#555;">Don't have an account? 
         <a href="register.php" style="color:#ff4d6d; text-decoration:none; font-weight:bold;">Register Now</a></p>
   </form>

</section>

</body>
</html>
