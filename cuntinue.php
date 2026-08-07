<?php
include 'db.php';
session_start();
if(isset($_SESSION['access'])){
    $access= $_SESSION['access'];
    $name=$_SESSION['name'];
    $iduser = $_SESSION['iduser'];
}else {
   echo " <script>window.open('.','_self');
   </script>";
}

$lista=[201,202,203,204,205,206,207,208,209,210,211,212,213,214,215,216,217,218,219,220,221,222,223,224,225,226,227,228,229,230,231,
232,233,234,235,236,237,238,239,240,241,242,243,244,245,246,247,248,249,250,251,252,253,254,202101,202102,2021001,2021002,2021003,
2021004,2021005,2021006,2021007,2021008,2021101,2021102,2021103,2021104,2021105,2021106,2021107,2021108,2021201,2021202,2021203,2021204,
2021205,2021206,2021207,2021301,2021302,2021303,2021304,2021305,2021306,2021307,2021308,2021309,1001,1046,1002,1003,1004,1005,1006,1007,
1008,1009,1010,1011,1012,1013,1014,1038,1039,1040,1041,1015,1018,1016,1017,1042,1043,1044,1045,1019,1020,1021,1022,1023,1024,1025,1026,1027,
1028,1029,1030,1031,1032,1033,1034,1035,1036,1037,1130,1131,1132,1133,1134,1135,1136];
function generarID($longitud = 6) {
    $caracteres = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $idc = '';
    for ($i = 0; $i < $longitud; $i++) {
        $idc .= $caracteres[rand(0, strlen($caracteres) - 1)];
    }
    return $idc;
}

if (isset($_COOKIE['fullUrl'])) {
    $previousPage = $_COOKIE['fullUrl'];
    $url = $previousPage;
    preg_match("/desafio\/(\d+)/", $url, $matches);
    if (isset($matches[1])) {
        $numero = $matches[1];
        // Encuentra el índice del número $n en la lista $lista
        $in = array_search($numero, $lista);
        if ($in !== false && isset($lista[$in + 1])) {
            $nreto = $lista[$in + 1];
        }
    }
        if (isset($_SESSION['code'])) {
           if ($numero=="201"){
                $sql2 = "SELECT * FROM ravance WHERE iduser='$iduser'";
                $result2 = mysqli_query($conn, $sql2);
                if (mysqli_num_rows($result2) > 0) {
                    $row2 = mysqli_fetch_assoc($result2);
                     if ($row2['reto']=="" OR $row2['reto']==NULL){
                         $sql = "UPDATE ravance SET reto='$numero' WHERE iduser='$iduser'";
                         if (mysqli_query($conn, $sql)) {
                              echo " <script>window.open('challenges.html#/desafio/".$nreto."','_self');
                                </script>";
                        }
                    }
                }
            }

            $sql1 = "SELECT * FROM ravance WHERE iduser='$iduser'";
            $result1 = mysqli_query($conn, $sql1);
            if (mysqli_num_rows($result1) > 0) {
                $row1 = mysqli_fetch_assoc($result1);
                $id= $row1['id'];
                $a=$row1['reto'];
                $array = explode(",", $a);
                $b=0;
                foreach($array as $value) {
                    if ($value==$numero){
                        $b=1;
                    }
                }
                // Añade los nuevos valores a la variable original
                if ($b==0){
                    if ($numero=="1046"){
                       $a .= "," . $numero.",1002";
                       $sql = "UPDATE ravance SET reto='$a' WHERE id='$id'";
                       if (mysqli_query($conn, $sql)) {
                          echo " <script>window.open('challenges.html#/desafio/".$nreto."','_self');
                                </script>";
                       }
                    }elseif ($numero=="1002"){
                          echo " <script>window.open('challenges.html#/desafio/".$nreto."','_self');
                                </script>";
                    }else{
                        $a .= "," . $numero;
                        $sql = "UPDATE ravance SET reto='$a' WHERE id='$id'";
                        if (mysqli_query($conn, $sql)) {
                            if ($numero=="2021309"){
                                $sql3 = "SELECT * FROM rlevel WHERE iduser='$iduser'";
                                $result3 = mysqli_query($conn, $sql3);
                                if (mysqli_num_rows($result3) > 0) {
                                    $row3 = mysqli_fetch_assoc($result3);
                                    if($row3["level"]=="0"){
                                       $idc = generarID();
                                       $sql = "UPDATE rlevel SET level='1', c='$idc' WHERE id='$id'";
                                       if (mysqli_query($conn, $sql)) {
                                           $sql = "UPDATE ravance SET level='2' WHERE id='$id'";
                                           if (mysqli_query($conn, $sql)) {}
                                       }
                                    }
                                }
                            }
                            if ($numero=="1025"){
                            $sql3 = "SELECT * FROM rlevel WHERE iduser='$iduser'";
                            $result3 = mysqli_query($conn, $sql3);
                                if (mysqli_num_rows($result3) > 0) {
                                    $row3 = mysqli_fetch_assoc($result3);
                                    if($row3["level"]=="1"){
                                       $idc = generarID();
                                       $sql = "UPDATE rlevel SET level='2', ce='$idc' WHERE id='$id'";
                                       if (mysqli_query($conn, $sql)) {
                                           $sql = "UPDATE ravance SET level='3' WHERE id='$id'";
                                           if (mysqli_query($conn, $sql)) {}
                                       }
                                    }
                                }
                            }
                            if ($numero=="1135"){
                            $sql3 = "SELECT * FROM rlevel WHERE iduser='$iduser'";
                            $result3 = mysqli_query($conn, $sql3);
                                if (mysqli_num_rows($result3) > 0) {
                                    $row3 = mysqli_fetch_assoc($result3);
                                    if($row3["level"]=="2"){
                                       $idc = generarID();
                                       $sql = "UPDATE rlevel SET level='3', cer='$idc' WHERE id='$id'";
                                       if (mysqli_query($conn, $sql)) {
                                           $sql = "UPDATE ravance SET level='3' WHERE id='$id'";
                                           if (mysqli_query($conn, $sql)) {}
                                       }
                                    }
                                }
                            }
                              echo " <script>window.open('challenges.html#/desafio/".$nreto."','_self');
                                    </script>";
                        } else {}
                    }
                }else{
                     echo " <script>window.open('challenges.html#/desafio/".$nreto."','_self');
                                </script>";
                }
            } else {}
        }else{
            if ($numero=="201"){
                $sql2 = "SELECT * FROM avance WHERE iduser='$iduser'";
                $result2 = mysqli_query($conn, $sql2);
                if (mysqli_num_rows($result2) > 0) {
                    $row2 = mysqli_fetch_assoc($result2);
                     if ($row2['reto']=="" OR $row2['reto']==NULL){
                         $sql = "UPDATE avance SET reto='$numero' WHERE iduser='$iduser'";
                         if (mysqli_query($conn, $sql)) {
                               echo " <script>window.open('challenges.html#/desafio/".$nreto."','_self');
                                </script>";
                        }
                    }
                }
            }

            $sql1 = "SELECT * FROM avance WHERE iduser='$iduser'";
            $result1 = mysqli_query($conn, $sql1);
            if (mysqli_num_rows($result1) > 0) {
                $row1 = mysqli_fetch_assoc($result1);
                $id= $row1['id'];
                $a=$row1['reto'];
                $array = explode(",", $a);
                $b=0;
                foreach($array as $value) {
                    if ($value==$numero){
                        $b=1;
                    }
                }
                // Añade los nuevos valores a la variable original
                if ($b==0){
                    if ($numero=="1046"){
                       $a .= "," . $numero.",1002";
                       $sql = "UPDATE ravance SET reto='$a' WHERE id='$id'";
                       if (mysqli_query($conn, $sql)) {
                          echo " <script>window.open('challenges.html#/desafio/".$nreto."','_self');
                                </script>";
                       }
                    }elseif ($numero=="1002"){
                          echo " <script>window.open('challenges.html#/desafio/".$nreto."','_self');
                                </script>";
                    }else{
                        $a .= "," . $numero;
                        $sql = "UPDATE avance SET reto='$a' WHERE id='$id'";
                        if (mysqli_query($conn, $sql)) {
                            if ($numero=="2021309"){
                                $sql3 = "SELECT * FROM level WHERE iduser='$iduser'";
                                $result3 = mysqli_query($conn, $sql3);
                                if (mysqli_num_rows($result3) > 0) {
                                    $row3 = mysqli_fetch_assoc($result3);
                                    if($row3["level"]=="0"){
                                       $idc = generarID();
                                       $sql = "UPDATE level SET level='1', c='$idc' WHERE id='$id'";
                                       if (mysqli_query($conn, $sql)) {
                                           $sql = "UPDATE avance SET level='2' WHERE id='$id'";
                                           if (mysqli_query($conn, $sql)) {}
                                       }
                                    }
                                }
                            }
                            if ($numero=="1025"){
                            $sql3 = "SELECT * FROM level WHERE iduser='$iduser'";
                            $result3 = mysqli_query($conn, $sql3);
                                if (mysqli_num_rows($result3) > 0) {
                                    $row3 = mysqli_fetch_assoc($result3);
                                    if($row3["level"]=="1"){
                                       $idc = generarID();
                                       $sql = "UPDATE level SET level='2', ce='$idc' WHERE id='$id'";
                                       if (mysqli_query($conn, $sql)) {
                                           $sql = "UPDATE avance SET level='3' WHERE id='$id'";
                                           if (mysqli_query($conn, $sql)) {}
                                       }
                                    }
                                }
                            }
                            if ($numero=="1135"){
                            $sql3 = "SELECT * FROM level WHERE iduser='$iduser'";
                            $result3 = mysqli_query($conn, $sql3);
                                if (mysqli_num_rows($result3) > 0) {
                                    $row3 = mysqli_fetch_assoc($result3);
                                    if($row3["level"]=="2"){
                                       $idc = generarID();
                                       $sql = "UPDATE level SET level='3', cer='$idc' WHERE id='$id'";
                                       if (mysqli_query($conn, $sql)) {
                                           $sql = "UPDATE avance SET level='3' WHERE id='$id'";
                                           if (mysqli_query($conn, $sql)) {}
                                       }
                                    }
                                }
                            }
                            echo " <script>window.open('challenges.html#/desafio/".$nreto."','_self');
                                    </script>";
                        } else {}
                    }
                }else{
                     echo " <script>window.open('challenges.html#/desafio/".$nreto."','_self');
                                </script>";
                }
            } else {}
        }
}
?>