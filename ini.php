<?php
session_start();
if(isset($_SESSION['access'])){
 $access= $_SESSION['access'];
 $name = $_SESSION['name'];
  if($access==1)   {
  echo " <script>window.open('control-panel.php','_self');
    </script>";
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

}else{
     echo " <script>window.open('index.html','_self');
    </script>";
}

?>
