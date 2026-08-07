<?php
include("headers.php");
    if($access==1)   {
    echo " <script>window.open('control-panel.php','_self');
        </script>";
    }elseif($access==2)  {
    echo " <script>window.open('control-panelt.php','_self');
        </script>";
    }elseif($access==3)  {

    }else{
   echo " <script>window.open('signin.php','_self');
    </script>";
  }
$level=$_GET['level'];
// Consulta SQL para obtener los datos
$sql = "SELECT * FROM exers WHERE level='$level'";
$result = mysqli_query($conn, $sql);

$sql1 = "SELECT * FROM ravance WHERE iduser='$iduser'";
$result1 = mysqli_query($conn, $sql1);

$array = [];
if (mysqli_num_rows($result1) > 0) {
        $row1 = mysqli_fetch_assoc($result1);
        $a = $row1['reto'];
        if($a==""){
           $a=0;
        }else{
           $array = explode(",", $a);
        }

}else{
  $a=-1;
}

if($level==1){ $l="BEGINNER";}
if($level==2){ $l="INTERMEDIATE";}
if($level==3){ $l="ADVANCED";}
if($row1['level']==1 And $level==1){
    $ultimoIndice = count($array) - 1;
}elseif($row1['level']==2 And $level==1){
    $ultimoIndice =87;
}elseif($row1['level']==2 And $level==2){
    $ultimoIndice = count($array) - 1;
    $ultimoIndice =$ultimoIndice-88;
}elseif($row1['level']==3 And $level==1){
    $ultimoIndice =87;
}elseif($row1['level']==3 And $level==2){
    $ultimoIndice =122;
}elseif($row1['level']==3 And $level==3){
    $ultimoIndice = count($array) - 1;
    $ultimoIndice =$ultimoIndice-122;
}else{
   echo " <script>window.open('control-panels.php','_self');
        </script>";
}
?>

        <!-- My Courses -->
        <section class="my-courses">
            <h2>Challenges Level <?php echo $l; ?> - <?php echo$name; ?> </h2>
            <div class="course-box">
               <div class="grid-container">
                    <?php
                        if (mysqli_num_rows($result) > 0) {
                            $contador = 0;
                            if ($a==0){
                               $ultimoIndice=-1;
                            }
                            $n=1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                    $link_class = "disabled-link";
                                    $img_class = "opacity";
                                    if ($contador <= $ultimoIndice + 1) {
                                            $link_class = "";
                                            $img_class = "";
                                    }
                                    $contador++;

                                    echo '<div class="grid-item">
                                                <a href="' . $row['link'] . '" class="' . $link_class . '">
                                                <img src="' . $row['img'] . '" class="' . $img_class . '" width="100px" style="border-radius: 10px;">
                                                <p style="margin-left: 16px; margin-right: 16px; margin-top: 1px; margin-bottom: 7px;">
                                                ' . $row['reto'].' '. $n . '</p>
                                                </a>
                                           </div>';
                            $n++;
                            }
                        }
                    ?>
                </div>
            </div>
        </section>
<?php include("footer.php"); ?>