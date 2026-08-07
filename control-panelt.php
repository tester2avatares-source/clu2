<?php
include("header.php");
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
$sql = "SELECT * FROM level WHERE iduser='$iduser'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0);
$row = mysqli_fetch_assoc($result);

$sql1 = "SELECT * FROM rooms WHERE iduser='$iduser'";
$result1 = mysqli_query($conn, $sql1);
?>

         <!-- Create a section -->
        <section class="create-section">
            <h2>Create a Classroom</h2>
            <div class="new-section">
                <p>Add a new classroom section to start assigning courses and seeing your student progress.</p>
                <a href="registerclass.php"><button class="create-button">Create a Classroom</button></a>
            </div>
        </section>

        <!-- Classroom Sections -->
        <section class="classroom-sections">
            <h2>Classroom Sections</h2>
            <table>
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Grade</th>
                        <th>School</th>
                        <th>Students</th>
                        <th>Login Info</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    if (mysqli_num_rows($result1) > 0) {
                        while ($row1 = mysqli_fetch_assoc($result1)) {
                ?>
                    <tr>
                        <td><a href="classroom.php?code=<?php echo $row1['code']; ?>"><button class=""><?php echo $row1['name']; ?></button></a></td>
                        <td><?php echo $row1['grado']; ?></td>
                        <td><?php echo $row1['school']; ?></td>
                        <td><a href="manage-students.php?code=<?php echo $row1['code']; ?>"><button class="add-students">Add students</button></a></td>
                        <td><a href="classroom.php?code=<?php echo $row1['code']; ?>"><button class=""><?php echo $row1['code']; ?></button></a></td>
                    </tr>
                <?php }} ?>
                </tbody>
            </table>
        </section>

        <link rel="stylesheet" href="assets/css/styles.min.css"> <!-- My Courses -->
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
                            <a href="lessonst.php?level=1"><div class="card-body"><img class="img-fluid" data-bss-hover-animate="rubberBand" src="assets/img/1.png" alt="BEGGINER">
                                <h4 class="text-nowrap fw-bold text-center card-title">BEGGINER</h4></a>
                                <hr style="height: 2px">
                                    <p><a href="certificadot.php?level=1" class="<?php if($row['level']>=1){}else{ echo "disabled-link";} ?>" target="_blank"><b>See Certificate</b></a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" data-aos="fade-up" data-aos-delay="150">
                        <div class="card border-0 shadow-none" style="background: url(&quot;assets/img/bg.png&quot;) center / contain no-repeat;">
                             <a href="lessonst.php?level=2" class="<?php if($row['level']>=1){}else{ echo "disabled-link";} ?>">
                                 <div class="card-body"><img class="img-fluid" data-bss-hover-animate="jello" src="assets/img/2.png" alt="INTERMEDIATE">
                                <h4 class="text-nowrap fw-bold text-center card-title">INTERMEDIATE</h4></a>
                                <hr style="height: 2px">
                                 <p><a href="certificadot.php?level=2" class="<?php if($row['level']>=2){}else{ echo "disabled-link";} ?>" target="_blank"><b>See Certificate</b></a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                        <div class="card border-0 shadow-none" style="background: url(&quot;assets/img/bg.png&quot;) center / contain no-repeat;">
                             <a href="lessonst.php?level=3" class="<?php if($row['level']>=2){}else{ echo "disabled-link";} ?>">
                                 <div class="card-body"><img class="img-fluid" data-bss-hover-animate="flash" src="assets/img/3.png" alt="ADVANCED">
                                <h4 class="text-nowrap fw-bold text-center card-title">ADVANCED</h4></a>
                                <hr style="height: 2px">
                                <p><a href="certificadot.php?level=3" class="<?php if($row['level']>=3){}else{ echo "disabled-link";} ?>" target="_blank"><b>See Certificate</b></a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" data-aos="fade-up" data-aos-delay="250">
                        <div class="card border-0 shadow-none" style="background: url(&quot;assets/img/bg.png&quot;) center / contain no-repeat;">
                             <a href="py">
                                 <div class="card-body"><img class="img-fluid" data-bss-hover-animate="tada" src="assets/img/4.png" alt="Python-PRO">
                                <h4 class="text-nowrap fw-bold text-center card-title">Python-PRO</h4> </a>
                                <hr style="height: 2px">
                                 <p><a href="certificadot.php?level=py" class="<?php if($row['level']>="py"){}else{ echo "disabled-link";} ?>" target="_blank"><b>See Certificate</b></a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<?php include("footer.php"); ?>