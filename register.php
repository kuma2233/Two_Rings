<?php

@include 'config.php';

if(isset($_POST['submit'])){

   $filter_name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $name = mysqli_real_escape_string($conn, $filter_name);
   $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
   $email = mysqli_real_escape_string($conn, $filter_email);
   $filter_pass = filter_var($_POST['pass'], FILTER_SANITIZE_STRING);
   $pass = mysqli_real_escape_string($conn, md5($filter_pass));
   $filter_cpass = filter_var($_POST['cpass'], FILTER_SANITIZE_STRING);
   $cpass = mysqli_real_escape_string($conn, md5($filter_cpass));

   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){
      $message[] = 'User already exists!';
   }else{
      if($pass != $cpass){
         $message[] = 'Confirm password not matched!';
      }else{
         mysqli_query($conn, "INSERT INTO `users`(name, email, password) VALUES('$name', '$email', '$pass')") or die('query failed');
         $message[] = 'Registered successfully!';
         header('location:login.php');
      }
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Register</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body style="background-color:#fdecef; font-family: Arial, sans-serif;">

<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div style="margin:10px auto; width:400px; padding:12px; background:#ffe3eb; color:#c0392b; border:1px solid #ff9aa2; border-radius:6px; text-align:center; font-weight:bold;">
         <span>'.$message.'</span>
         <i class="fas fa-times" style="float:right; cursor:pointer;" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<section style="display:flex; justify-content:center; align-items:center; height:100vh;">

   <form action="" method="post" 
         style="background:#fff0f5; padding:30px; border-radius:12px; box-shadow:0px 4px 15px rgba(0,0,0,0.1); width:350px; text-align:center;">

      <h3 style="margin-bottom:20px; font-size:22px; color:#b23a48;">Register Now</h3>

      <input type="text" name="name" placeholder="Enter your username" required
         style="width:100%; padding:12px; margin:10px 0; border:1px solid #f8a5c2; border-radius:6px; font-size:14px; background:#fff;">

      <input type="email" name="email" placeholder="Enter your email" required
         style="width:100%; padding:12px; margin:10px 0; border:1px solid #f8a5c2; border-radius:6px; font-size:14px; background:#fff;">

      <input type="password" name="pass" placeholder="Enter your password" required
         style="width:100%; padding:12px; margin:10px 0; border:1px solid #f8a5c2; border-radius:6px; font-size:14px; background:#fff;">

      <input type="password" name="cpass" placeholder="Confirm your password" required
         style="width:100%; padding:12px; margin:10px 0; border:1px solid #f8a5c2; border-radius:6px; font-size:14px; background:#fff;">

      <input type="submit" name="submit" value="Register Now"
         style="background:#ff7b9c; color:white; border:none; padding:12px; width:100%; margin:15px 0; border-radius:6px; font-size:16px; cursor:pointer; transition:0.3s;">
      
      <p style="margin-top:15px; font-size:14px; color:#555;">Already have an account? 
         <a href="login.php" style="color:#ff4d6d; text-decoration:none; font-weight:bold;">Login Now</a></p>
   </form>

</section>

</body>
</html>
