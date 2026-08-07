<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    // Verificar el token y actualizar la contraseña
    $sql = "SELECT email FROM resets WHERE token='$token' LIMIT 1";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $email = $row['email'];
        "UPDATE MyGuests SET lastname='Doe' WHERE id=2";
        $sql = "UPDATE users SET password='$new_password' WHERE username='$email'";
        if ($conn->query($sql) === TRUE) {
            $sql = "DELETE FROM resets WHERE token='$token'";
            $conn->query($sql);
            echo " <script>window.open('index.php','_self');
        </script>";
        } else {
            echo "Error updating password.";
        }
    } else {
        echo "Invalid Token.";
    }

    $conn->close();
} else {
    $token = $_GET['token'];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign up - Clu-Block.org</title>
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
        <h1>New password</h1>

    </div>
 <div class="main">
        <div class="container">
        <div class="gtranslate_wrapper"></div>
<script>window.gtranslateSettings = {"default_language":"en","languages":["es","en"],"globe_color":"#66aaff","wrapper_selector":".gtranslate_wrapper","alt_flags":{"en":"canada","es":"mexico"},"globe_size":40}</script>
<script src="https://cdn.gtranslate.net/widgets/latest/globe.js" defer></script>
                        <form class="login100-form validate-form" method="post" action="reset.php">
    <?php
    echo '
        <input type="hidden" name="token" value="'. $token .'">
        <input class="input100 border-start-0 form-control ms-0" type="password" id="new_password" name="new_password" placeholder="Password" required>
        <div class="container-login100-form-btn">
        <button type="submit" value="Reset password">Reset password</button>
    </form>';
}

?>
 </div>
    </div>

</body>

</html>