<?php
include 'db.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $code=$_POST['code'];
    $iduser=$_POST['id'];
    $password = $_POST['password'];
    // Consulta para verificar si el nombre de usuario ya existe
    $sql = "SELECT * FROM rusers WHERE id='$iduser'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if ($password == $row['password']) {
            session_unset();
            session_destroy();
           session_start();

           $_SESSION['access'] = $row['access'];
             $_SESSION['name'] = $row['name'];
             $_SESSION['iduser'] = $row['id'];
             $_SESSION['code'] = $row['code'];
             if($_SESSION['access']=='1')
              {
                  echo " <script>window.open('control-panel.php','_self');
      </script>";
              }
              if($_SESSION['access']=='2')
              {
              echo " <script>window.open('control-panelt.php','_self');
      </script>";
              }
               if($_SESSION['access']=='3')
              {
                echo " <script>window.open('control-panels.php','_self');
      </script>";
              }
        } else {
           echo " <script>window.open('signin.php','_self');
      </script>";
        }
    } else {
    echo " <script>window.open('signin.php','_self');
      </script>";
    }

    mysqli_close($conn);
}

?>