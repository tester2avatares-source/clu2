<?php
include 'db.php';
session_start();

if (isset($_SESSION['access'])) {
        $access = $_SESSION['access'];
        $name = $_SESSION['name'];
        $iduser = $_SESSION['iduser'];
        $code=$_SESSION['code'];
}else {
  $code=$_POST['code'];  
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clu-Block.org</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min2.css">  
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="styles31.css">
    <style>
    .disabled-link {
            pointer-events: none;
            color: #5D4654;
            text-decoration: none;
    }
    .opacity {
            opacity: 0.5;
    }
    .grid-container {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 10px; /* Espacio entre columnas */
    }
    .grid-item {
        background-color: #eeeeee;
        padding: 10px 0px 0px 0px;
        text-align: center;
        border-radius: 8px;
    }
    input[type="password"] {
            width: 20%;
            padding: 8px;
            margin: 2px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
</style>
</head>
<body>
    <!-- Header Bar -->
    <header>
        <div class="logo">
            <a href="ini.php"><img src="imagenes/pblogo-whiteborder.png" alt="Clu-Block Logo"></a>
        </div>
        <div class="nav">
                 <a href="#">Welcome to Classroom <?php echo $code; ?> have fun and learn</a>
        </div>
             <div class="user">
                 <div class="gtranslate_wrapper"></div>
                    <script>window.gtranslateSettings = {"default_language":"en","languages":["es","en"],"globe_color":"#66aaff","wrapper_selector":".gtranslate_wrapper","alt_flags":{"en":"canada","es":"mexico"},"globe_size":36}</script>
                    <script src="https://cdn.gtranslate.net/widgets/latest/globe.js" defer></script>
            </div>
            <div class="user">
            <?php include("logins.php"); ?>
        </div>
    </header>

    <!-- Main Content -->
  <main>
        <div class="container">