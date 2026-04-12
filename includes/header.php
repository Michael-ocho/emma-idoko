<?php

$currentPage = basename($_SERVER['REQUEST_URI']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emmanuel Idoko Portfolio</title>
    <meta property="og:title" content="Emmanuel Idoko Portfolio">
    <meta property="og:image" content="images/face.png">
    <meta property="og:description" content="This website is Emmanuel Idoko's portfolio">
    <meta property="og:type" content="website">
    <meta property="og:url" content="">
    <link rel="icon" href="images/face.png">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/about.css">
    <link rel="stylesheet" href="css/services.css">
    <script src="https://kit.fontawesome.com/87f4eb642d.js" crossorigin="anonymous"></script>
</head>

<body>
<header>
    <div id="mobileHeader" align='center'>My Portfolio</div>
    <nav class='nav1'>
        <ul>
            <a id='name' href="index.php" style='text-decoration:none; color:black;'>Emmanuel Idoko</a>

            <li>
                <a href="index.php" <?php if($currentPage === 'index.php'){?> style='background-color:white; color:black; padding:3px; border-radius:4px;'<?php }?>>Home</a>
            </li>
            <li>
                <a href="about.php" <?php if($currentPage === 'about.php'){?> style='background-color:white; color:black; padding:3px; border-radius:4px;'<?php }?>>About</a>
            </li>
            <li>
                <a href="services.php" <?php if($currentPage === 'services.php'){?> style='background-color:white; color:black; padding:3px; border-radius:4px;'<?php }?>>Services</a>
            </li>
            <li>
                <!-- <a href="" id="contact" style="background-color: orangered;">Contact Me</a> -->
                 <a href="">
                    <button style="background-color: green; color:white; border-radius:5px; padding:5px; border:none;">Contact Me <i class="fa-brands fa-whatsapp"></i> </button>
                 </a>
            </li>
            
            <!-- <span style='float:right; margin-right:2%'>Menu</span> -->
        </ul>
    </nav>
</header>