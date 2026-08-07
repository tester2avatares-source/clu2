<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $token = bin2hex(random_bytes(50)); // Generar un token único

    // Guardar el token en la base de datos junto con el correo electrónico

    $sql = "INSERT INTO resets (email, token) VALUES ('$email', '$token')";
    if ($conn->query($sql) === TRUE) {
        // Enviar el correo electrónico
        $to = $email;
        $subject = "Reset password";
        $message = "Click the link below to reset your password: ";
        $message .= "https://clu-block.org/reset.php?token=" . $token;
        $headers = "From: no-reply@clu-block.org";

        if (mail($to, $subject, $message, $headers)) {
            echo "Verification email sent. Don't forget to check your trash folder";
        } else {
            echo "Error sending email.";
        }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }





    mysqli_close($conn);
}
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
        <h1>Forgot Password</h1>

    </div>
 <div class="main">
        <div class="container">
        <div class="gtranslate_wrapper"></div>
<script>window.gtranslateSettings = {"default_language":"en","languages":["es","en"],"globe_color":"#66aaff","wrapper_selector":".gtranslate_wrapper","alt_flags":{"en":"canada","es":"mexico"},"globe_size":40}</script>
<script src="https://cdn.gtranslate.net/widgets/latest/globe.js" defer></script>
            <form  method="post" action="forgot-password.php">
                    <input type="email" placeholder="Email" name="email" required autofocus>
                    <button type="submit" value="Reset password">Reset password</button>
            </form>
        </div>
    </div>

</body>

</html>