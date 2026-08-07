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

$sql = "SELECT * FROM rusers WHERE code='$code' AND iduser='$iduser'";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style id="layout">
body { display:inline-block; position:relative; min-width:100%; }
body,div,iframe,img,li,object,p,ul,input,form { margin:0; padding:0; -moz-box-sizing:border-box; box-sizing:border-box; }
.paper { position:relative; -moz-box-sizing:content-box; box-sizing:content-box; margin:0; padding:0; width:960px;}
</style>
<meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body class="global ctt">
    <div id="paper" class="ctr global paper">
<?php
echo "<table style='border-size: 1px; border-color: #cccccc; border-collapse: collapse'>";

$count = 0;
     if (mysqli_num_rows($result) > 0) {
        // output data of each row
        while($row = mysqli_fetch_assoc($result)) {
                $idusers=$row['id'];
 if ($count % 3 == 0) {
        echo "<tr>";
    }
    echo "<td style='position: relative; width: 351px; height: 208px;'>";
    echo "<img src='id.svg' style='width: 100%; height: 100%;'>";
    // Nombre
    echo "<div style='position: absolute; top: 108px; left: 168px;'><span style='font-family: Verdana; font-size: 10pt;'>" . $row['name'] . "</span></div>";
    echo "<div style='position: absolute; top: 125px; left: 168px;'><span style='font-family: Verdana; font-size: 10pt;'>" . $row['sname'] . "</span></div>";
    // Código
    echo "<div style='position: absolute; top: 46%; left: 66px; transform: translateY(-46%); '><b><span style='font-family: Verdana; font-size: 16pt;'>" . $row['code'] . "</span></b></div>";
    // Contraseña
    echo "<div style='position: absolute; bottom: 53px; right: 65px;'><b><span style='font-family: Verdana; font-size: 11pt;'>" . $row['password'] . "</span></b></div>";
    echo "</td>";

    $count++;
    if ($count % 3 == 0) {
        echo "</tr>";
    }
}

if ($count % 3 != 0) {
    echo "</tr>";
}
  }
echo "</table>";
?>
    </div>
</body>
</html>