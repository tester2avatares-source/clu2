<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['access'])) {
        $access = $_SESSION['access'];
        $name = $_SESSION['name'];
        $iduser = $_SESSION['iduser'];
        $code=$_SESSION['code'];
  if($access==1){
  ?>
    <select id="link-select" onchange="location = this.value;">
        <option value="#"><?php echo $_SESSION['name']; ?></option>
        <option value="control-panel.php">Control Panel</option>
        <option value="logout.php">Log out</option>
    </select>
  <?php
  } elseif($access==2){
  ?>
    <select id="link-select" onchange="location = this.value;">
        <option value="#"><?php echo $_SESSION['name']; ?></option>
        <option value="control-panelt.php">Control Panel</option>
        <option value="logout.php">Log out</option>
    </select>
  <?php
  } elseif($access==3){
  ?>
    <select id="link-select" onchange="location = this.value;">
        <option value="#"><?php echo $_SESSION['name']; ?></option>
        <option value="control-panels.php">Control Panel</option>
        <option value="logout.php">Log out</option>
    </select>
  <?php
  } else {
    echo " <script>window.open('signin.php'','_self');
      </script>";
  }
}else { ?>
<b><a href="signin.php" title="Log in">Log in</a></b>
<?php
  }

?>
    <style>
        select {
            width: 90%;
            padding: 2px;
            margin: 2px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>