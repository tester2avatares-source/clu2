<?php
include 'db.php';

session_start();
if(isset($_SESSION['access'])){
 $access= $_SESSION['access'];
  $_SESSION['name'];
   if($access==1)   {
  echo " <script>window.open('control-panel.php','_self');
    </script>";
  }
  if($access==2)  {
  echo " <script>window.open('control-panelt.php','_self');
    </script>";
  }
  if($access==3)  {
  echo " <script>window.open('control-panels.php','_self');
    </script>";
  }
}else {
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign in - Clu-Block.org</title>
    <style>
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background-color: #f0f8ff;
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .header {
            display: flex;
            align-items: center;
            flex-direction: column;
            margin-bottom: 20px;
        }
        .main {
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
            width: 300px;
        }
        h1 {
            color: #ff69b4;
        }
        .logo {
            width: 450px;
            margin-bottom: -50px;
        }
        input[type="text"], input[type="password"], input[type="email"] {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #ff69b4;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #ff1493;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.html" title="home"><img src="imagenes/programar-dark-logo.png" alt="Logo" class="logo"> </a>
        <h1>Have an account already? Sign in</h1>

    </div>
 <div class="main">
    <div class="container">
        <div class="gtranslate_wrapper"></div>
<script>window.gtranslateSettings = {"default_language":"en","languages":["es","en"],"globe_color":"#66aaff","wrapper_selector":".gtranslate_wrapper","alt_flags":{"en":"canada","es":"mexico"},"globe_size":40}</script>
<script src="https://cdn.gtranslate.net/widgets/latest/globe.js" defer></script>
        <form method="post" action="signin.php">
            <input type="email" placeholder="Email" name="username" required autofocus>
            <input type="password" placeholder="Password" name="password" required>
            <div class="text-end pt-4">
                <p class="mb-0"><a href="forgot-password.php" class="text-primary ms-1">Forgot Password?</a></p>
            </div>
            <button type="submit" value="Login">Sing in</button>
        </form>
        <hr style="width: 100%; height: 1px">
        Sign up for an account to track your progress.
        <p class="mb-0"><a href="register.php" class="text-primary ms-1"><b>Create an accoun</b>t</a></p>
    </div>
    <div class="container">
    Enter the 4 letter code your teacher shared with you (example: "ABCD") to join their section.
        <form method="post" action="access-code.php">
            <input type="text" placeholder="Section Code (ABCD)" name="code" required>
            <button type="submit" value="Login">Go</button>
            <hr style="width: 100%; height: 1px">
            Sign up for an account to track your children's progress or manage your classroom.
        <p class="mb-0"><a href="register.php" class="text-primary ms-1"><b>Create an accoun</b>t</a></p>
        </form>
    </div>
  </div>
</body>
</html>

<?php
  }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Consulta para verificar si el nombre de usuario ya existe
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            session_unset();
            session_destroy();
           session_start();
            $_SESSION['username'] = $username;
            $_SESSION['access'] = $row['access'];
             $_SESSION['name'] = $row['name'];
             $_SESSION['iduser'] = $row['id'];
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

        }
    } else {

    }

    mysqli_close($conn);
}
?>
