<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `message` WHERE id = '$delete_id'") or die('query failed');
   header('location:admin_contacts.php');
}

$search_term = "";
if(isset($_GET['search'])){
    $search_term = mysqli_real_escape_string($conn, $_GET['search']);
    $search_query = "SELECT * FROM `message` WHERE name LIKE '%$search_term%' OR email LIKE '%$search_term%' OR message LIKE '%$search_term%'";
} else {
    $search_query = "SELECT * FROM `message`";
}

$select_message = mysqli_query($conn, $search_query) or die('query failed');

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>dashboard</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <link rel="stylesheet" href="css/admin_style.css">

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
<body style="background-color:#d7cde3">
   
<?php @include 'admin_header.php'; ?>

<section class="messages">

   <h1 class="title">messages</h1>

    <div class="search-bar">
        <form action="" method="get">
            <input type="text" name="search" placeholder="Search messages..." value="<?php echo $search_term; ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

   <div class="box-container">

      <?php
       if(mysqli_num_rows($select_message) > 0){
          while($fetch_message = mysqli_fetch_assoc($select_message)){
      ?>
      <div class="box">
         <p>user id : <span><?php echo $fetch_message['user_id']; ?></span> </p>
         <p>name : <span><?php echo $fetch_message['name']; ?></span> </p>
         <p>number : <span><?php echo $fetch_message['number']; ?></span> </p>
         <p>email : <span><?php echo $fetch_message['email']; ?></span> </p>
         <p>message : <span><?php echo $fetch_message['message']; ?></span> </p>
         <a href="admin_contacts.php?delete=<?php echo $fetch_message['id']; ?>" onclick="return confirm('delete this message?');" class="delete-btn">delete</a>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">you have no messages!</p>';
      }
      ?>
   </div>

</section>

<script src="js/admin_script.js"></script>

</body>
</html>