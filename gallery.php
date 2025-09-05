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
   <title>Gallery</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

   <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            text-align: center;
        }
        .gallery-container {
            max-width: 1000px;
            margin: auto;
            padding: 20px;
        }
        .album {
            margin-bottom: 30px;
            padding: 20px;
            background:rgb(231, 169, 200);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        .album h2 {
            color:black;
        }
        .album-thumbnails {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }
        .album-thumbnails img {
            width: 150px;
            height: 150px;
            margin: 10px;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .album-thumbnails img:hover {
            transform: scale(1.1);
        }
        .full-image {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
        }
        .full-image img {
            max-width: 90%;
            max-height: 90%;
            border-radius: 10px;
        }
        .close-btn {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 30px;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>
   
<?php @include 'header.php'; ?>

<div class="gallery-container">
        <div class="album">
            <h2>Gayan & Dinithi</h2>
            <div class="album-thumbnails">
                <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>
        
        <div class="album">
            <h2>Kavindu & Hiruni</h2>
            <div class="album-thumbnails">
               <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>

        <div class="album">
            <h2>Ashen & Himaya</h2>
            <div class="album-thumbnails">
                <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>

        <div class="album">
            <h2>Dasun & Tharushi</h2>
            <div class="album-thumbnails">
                <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>

        <div class="album">
            <h2>Nipuna & Umesha</h2>
            <div class="album-thumbnails">
                <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>

        <div class="album">
            <h2>Binuka & Harini</h2>
            <div class="album-thumbnails">
                <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>

        <div class="album">
            <h2>Manjula & Dasuni</h2>
            <div class="album-thumbnails">
                <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>

        <div class="album">
            <h2>Heshan & Samalka</h2>
            <div class="album-thumbnails">
                <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
        </div>

        <div class="album">
            <h2>Hashen & Vinudi</h2>
            <div class="album-thumbnails">
                <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>

        <div class="album">
            <h2>Dilshan & Prakashi</h2>
            <div class="album-thumbnails">
                <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>

        <div class="album">
            <h2>Janod & Samadi</h2>
            <div class="album-thumbnails">
               <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>

        <div class="album">
            <h2>Manoj & Sithmi</h2>
            <div class="album-thumbnails">
                <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>

        <div class="album">
            <h2>Rashmika & Thushini</h2>
            <div class="album-thumbnails">
                <img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>

        <div class="album">
            <h2>Kaveesh & Adithya </h2>
            <div class="album-thumbnails">
                <<img src="images\decor1.jpg" alt="Beach Wedding 1" onclick="showImage(this)">
                <img src="images\decor2.jpg" alt="Beach Wedding 2" onclick="showImage(this)">
                <img src="images\decor3.jpg" alt="Beach Wedding 3" onclick="showImage(this)">
                <img src="images\decor4.jpg" alt="Beach Wedding 4" onclick="showImage(this)">
            </div>
        </div>
    </div>

    <div class="full-image" id="fullImage">
        <span class="close-btn" onclick="closeImage()">&times;</span>
        <img id="expandedImg" src="">
    </div>

    <script>
        function showImage(imgElement) {
            document.getElementById("expandedImg").src = imgElement.src;
            document.getElementById("fullImage").style.display = "flex";
        }
        function closeImage() {
            document.getElementById("fullImage").style.display = "none";
        }
    </script>









<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>