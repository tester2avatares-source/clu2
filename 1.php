<?php
include("header.php");
    if($access==1)   {

    }elseif($access==2)  {
    echo " <script>window.open('control-panelt.php','_self');
        </script>";
    }elseif($access==3)  {
    echo " <script>window.open('control-panels.php','_self');
        </script>";
    }else{
   echo " <script>window.open('signin.php','_self');
    </script>";
  }
$sql = "SELECT * FROM level WHERE iduser='$iduser'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0);
$row = mysqli_fetch_assoc($result);
?>
        <link rel="stylesheet" href="assets/css/styles.min.css">      <!-- My Courses -->
        <section class="my-courses">
            <h2>My Courses</h2>
            <div class="course-box">
                <div class="row">
                    <div class="col-md-12">
                            <b>Choose your level and start programming </b>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                        <div class="card border-0 shadow-none" style="background: url(&quot;assets/img/bg.png&quot;) center / contain no-repeat;">
                            <a href="lessons.php?level=1"><div class="card-body"><img class="img-fluid" data-bss-hover-animate="rubberBand" src="assets/img/1.png" alt="BEGGINER">
                                <h4 class="text-nowrap fw-bold text-center card-title">BEGGINER</h4></a>
                                <hr style="height: 2px">
                                    <p><a href="certificado.php?level=1" class="<?php if($row['level']>=1){}else{ echo "disabled-link";} ?>" target="_blank"><b>See Certificate</b></a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" data-aos="fade-up" data-aos-delay="150">
                        <div class="card border-0 shadow-none" style="background: url(&quot;assets/img/bg.png&quot;) center / contain no-repeat;">
                             <a href="lessons.php?level=2" class="<?php if($row['level']>=1){}else{ echo "disabled-link";} ?>">
                                 <div class="card-body"><img class="img-fluid" data-bss-hover-animate="jello" src="assets/img/2.png" alt="INTERMEDIATE">
                                <h4 class="text-nowrap fw-bold text-center card-title">INTERMEDIATE</h4></a>
                                <hr style="height: 2px">
                                 <p><a href="certificado.php?level=2" class="<?php if($row['level']>=2){}else{ echo "disabled-link";} ?>" target="_blank"><b>See Certificate</b></a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                        <div class="card border-0 shadow-none" style="background: url(&quot;assets/img/bg.png&quot;) center / contain no-repeat;">
                             <a href="lessons.php?level=3" class="<?php if($row['level']>=2){}else{ echo "disabled-link";} ?>">
                                 <div class="card-body"><img class="img-fluid" data-bss-hover-animate="flash" src="assets/img/3.png" alt="ADVANCED">
                                <h4 class="text-nowrap fw-bold text-center card-title">ADVANCED</h4></a>
                                <hr style="height: 2px">
                                <p><a href="certificado.php?level=3" class="<?php if($row['level']>=3){}else{ echo "disabled-link";} ?>" target="_blank"><b>See Certificate</b></a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" data-aos="fade-up" data-aos-delay="250">
                        <div class="card border-0 shadow-none" style="background: url(&quot;assets/img/bg.png&quot;) center / contain no-repeat;">
                             <a href="https://py.clu-block.org" class="<?php if($row['level']>="p"){}else{ echo "disabled-link";} ?>">
                                 <div class="card-body"><img class="img-fluid" data-bss-hover-animate="tada" src="assets/img/4.png" alt="Python-PRO">
                                <h4 class="text-nowrap fw-bold text-center card-title">Python-PRO</h4> </a>
                                <hr style="height: 2px">
                                 <p><a href="certificado.php?level=3" class="<?php if($row['level']>="p"){}else{ echo "disabled-link";} ?>" target="_blank"><b>See Certificate</b></a></p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

         <script src="assets/js/script.min.js"></script>
<?php include("footer.php"); ?>