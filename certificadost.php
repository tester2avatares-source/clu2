<?php
include 'db.php';
session_start();
if(isset($_SESSION['access'])){
    $access= $_SESSION['access'];
    $name=$_SESSION['name'];
    $iduser = $_SESSION['iduser'];
}else {
}

    if($access==1)   {
      echo " <script>window.open('control-panel.php','_self');
        </script>";
    }elseif($access==2)  {

    }elseif($access==3)  {
       echo " <script>window.open('control-panels.php','_self');
        </script>";
    }else{
   echo " <script>window.open('signin.php','_self');
    </script>";
  }
$code=$_GET['code'];
$idusers=$_GET['idcod'];
$idlevel=$_GET["level"];
$sql = "SELECT * FROM rusers WHERE id='$idusers'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0);
$row = mysqli_fetch_assoc($result);
$sql2 = "SELECT * FROM rlevel WHERE iduser='$idusers'";
$result2 = mysqli_query($conn, $sql2);
if (mysqli_num_rows($result2) > 0);
$row2 = mysqli_fetch_assoc($result2);
if ($row2['level']==1 AND $idlevel==1){
    $l="BEGINNER Course";
    $cert=$row2['c'];
}
elseif ($row2['level']==2 AND ($idlevel==1 OR $idlevel==2)){
    if($idlevel==1){
    $l="BEGINNER Course";
    $cert=$row2['c'];
}
    else if ($idlevel==2){
        $l="INTERMEDIATE Course";
        $cert=$row2['ce'];
    }
}
elseif ($row2['level']==3 AND ($idlevel==1 OR $idlevel==2 OR $idlevel==3)){
    if($idlevel==1){
    $l="BEGINNER Course";
    $cert=$row2['c'];
}
    else if ($idlevel==2){
        $l="INTERMEDIATE Course";
        $cert=$row2['ce'];
    }
    else if ($idlevel==3){
        $l="ADVANCED Course";
         $cert=$row2['cer'];
    }
}else{
       $cert="NULL";
       $row['name'] ="NULL";
       $row['sname'] ="NULL";
       $l="NULL";
}

$sql3 = "SELECT school FROM rooms WHERE code='$code'";
$result3 = mysqli_query($conn, $sql3);
if (mysqli_num_rows($result3) > 0);
$row3 = mysqli_fetch_assoc($result3);

include('phpqrcode/qrlib.php');

// URL to encode in the QR code
$url = 'https://clu-block.org/certificatest.php?cerid='.$cert;

// Start output buffering
ob_start();
QRcode::png($url, null, QR_ECLEVEL_L, 4); // Generate QR code
$imageData = ob_get_contents(); // Get the output
ob_end_clean(); // Clean the output buffer

// Convert to base64
$base64 = base64_encode($imageData);
$qrCodeUrl = 'data:image/png;base64,' . $base64;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Clu-Block.org</title>
<meta name="generator" content="Antenna 8.1">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" type="text/css" href="antenna.css" id="css">
<style id="layout">
.abs {position:absolute}
#paper { height:694px; }
#pict630mltiu { left:0px; top:43px; width:960px; height:651px; }
#text670wkjkz { left:807px; top:56px; width:113px; height:27px; }
#text672jgxxe { left:431px; top:284px; width:489px; height:54px; }
#text673oburm { left:446px; top:388px; width:474px; height:37px; }
#text673obura { left:446px; top:478px; width:474px; height:30px; }
#qr-container { left:55px; top:588px; width:70px; height:70px;
            width: 70px; /* Set a specific width */
            margin: auto; /* Center the QR code */
}
@page {
            size: landscape;
        }
</style>
<meta name="viewport" content="width=device-width,initial-scale=1">
</head>
</head>
<body class="global ctt">
<div id="paper" class="ctr global paper"><div id="lays456iqzak">

<?php

    echo "<div id='pict630mltiu' class='hid abs'><img id='pict630mltiui' class='fil' src='certificate.svg'>
</div>";
    // Nombre
    echo "<div id='text670wkjkz' class='aut abs'><b>CB-" . $cert . "</b></div>";
    echo "<div id='text672jgxxe' class='aut abs'>
 <div style='text-align: center;'><b><span style='font-size: 36px;'>" . $row['name'] ." ". $row['sname'] ."</span></b></div></div>";
    // Código
    echo "<div id='text673oburm' class='aut abs'>
 <div style='text-align: center;'><b><span style='font-size: 24px;'>" . $l . "</span></b></div></div>";
   echo "<div id='text673obura' class='aut abs'>
 <div style='text-align: center;'><b><span style='font-size: 18px;'>" . $row3['school'] . "</span></b></div></div>";
 echo "<div id='qr-container' class='abs'><img src='".$qrCodeUrl."' width='70' height='70'></div>";
?>
    </div>
</body>
</html>