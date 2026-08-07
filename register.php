<?php
include 'db.php';
session_start();
$c=0;
if ($_SERVER["REQUEST_METHOD"] == "POST") {

$username = $_POST['username'];

$sql2 = "SELECT username FROM users WHERE username='$username'";
$result2 = mysqli_query($conn, $sql2);
if (mysqli_num_rows($result2) > 0) {
    // output data of each row
   $c=1;
}else{

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $name = $_POST['name'];
    $sname = $_POST['sname'];
    $age = $_POST['age'];
    $sexo = $_POST['sexo'];
    $pais = $_POST['pais'];
    $school = $_POST['school'];
    $access = $_POST['access'];

    $sql = "INSERT INTO users (username, password, name, sname, age, sexo, pais, school, access)
    VALUES ('$username', '$password', '$name','$sname', '$age', '$sexo', '$pais', '$school', '$access')";

    if (mysqli_query($conn, $sql)) {
           $iduser = mysqli_insert_id($conn);
           $level=0;
           $sql = "INSERT INTO level (iduser, level) VALUES ('$iduser', '$level')";
           if (mysqli_query($conn, $sql)) {
               $level=1;
               $sql = "INSERT INTO avance (iduser, level) VALUES ('$iduser', '$level')";
               if (mysqli_query($conn, $sql)) {
                 echo " <script>window.open('signin.php','_self');
                 </script>";
               } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
               }
           }
    }

    $conn->close();
    }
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
            margin-bottom: 0px;
        }
        .main {
            display: flex;
            justify-content: center;
            gap: 20px;
        }
        .container {
            background: #fff;
            padding: 5px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: center;
            width: 350px;
        }
        h1 {
            color: #ff69b4;
        }
        .logo {
            width: 450px;
            margin-bottom: -50px;
        }
        input[type="text"], input[type="password"], input[type="email"], select {
            width: 80%;
            padding: 8px;
            margin: 2px 0;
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
            margin-top: 20px;
        }
        button:hover {
            background-color: #ff1493;
        }
        .tab { display: none; }
        .content { display: none; }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.html" title="home"><img src="imagenes/programar-dark-logo.png" alt="Logo" class="logo"></a>
        <h1>Sign up for Clu-Block.org</h1>
    </div>
 <div class="main">
    <div class="container">
        <div class="gtranslate_wrapper"></div>
<script>window.gtranslateSettings = {"default_language":"en","languages":["es","en"],"globe_color":"#66aaff","wrapper_selector":".gtranslate_wrapper","alt_flags":{"en":"canada","es":"mexico"},"globe_size":40}</script>
<script src="https://cdn.gtranslate.net/widgets/latest/globe.js" defer></script>
        <form method="post" action="register.php" id="regForm">
            <?php
                if($c=="1"){
                    echo "El email ya esta registrado";
                }
            ?>
            <!-- Primera etapa -->
        <div class="tab">
            <input type="email" placeholder="Email" name="username" required autofocus>
            <input type="text" placeholder="First name" name="name" required>
            <input  type="text" placeholder="Second name" name="sname" required>
            <select  name="age" required>
            <option value="">Age</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
            <option value="13">13</option>
            <option value="14">14</option>
            <option value="15">15</option>
            <option value="16">16</option>
            <option value="17">17</option>
            <option value="18">18</option>
            <option value="19">19</option>
            <option value="20">20</option>
            <option value="21 +">21 +</option>
            </select>
            <select  name="sexo" size="1" required>
            <option value="">Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
            </select>
            <input  type="text" placeholder="Country" name="pais" required>
            </div>
        <!-- Segunda etapa -->
        <div class="tab">
            Account Type:
           <label>
                <input type="radio" name="access" value="1" onclick="showContent('content1')" required> Student
            </label>
            <label>
                <input type="radio" name="access" value="2" onclick="showContent('content2')" required> Teacher
            </label>
            <div id="content1" class="content">
                <h5>Explore all of our courses and activities, plus:
                    <li>Save your progress and projects</li>
                    <li>Earn a certificate by level</li>
                </h5>

            </div>
            <div id="content2" class="content">
               <h5> Everything students have access to, plus:
                    <li>Create classroom sections</li>
                    <li>Assign and track student work</li>
                    <li>We want to bring computing to all students</li>
               </h5>
            </div><hr style="height: 1px">
            <input  type="text" placeholder="School Name" name="school" required>
            <input  type="password" placeholder="Password" name="password" required>
            <h6><input name="terms" type="checkbox" value="accept" required>I have read and accept the <a href="terms.html" target="_blank">terms and conditions of use</a> </h6>
             <button type="submit" value="singup">Sing up</button>
            </div>
        <!-- Botones de navegación -->
<div style="overflow:auto;">
    <div style="float:right;">
        <button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
        <button type="button" id="nextBtn" onclick="nextPrev(1)">Next</button>
    </div>
</div>

</form>
<script>
var currentTab = 0;
showTab(currentTab);

function showTab(n) {
    var x = document.getElementsByClassName("tab");
    x[n].style.display = "block";
    document.getElementById("prevBtn").style.display = n == 0 ? "none" : "inline";
    document.getElementById("nextBtn").style.display = n == (x.length - 1) ? "none" : "inline";
    document.getElementById("nextBtn").innerHTML = n == (x.length - 2) ? "Next" : "Next";
}

function nextPrev(n) {
    var x = document.getElementsByClassName("tab");
    if (n == 1 && !validateForm()) return false;
    x[currentTab].style.display = "none";
    currentTab += n;
    if (currentTab >= x.length) {
        document.getElementById("regForm").submit();
        return false;
    }
    showTab(currentTab);
}

function validateForm() {
    var x, y, i, valid = true;
    x = document.getElementsByClassName("tab");
    y = x[currentTab].getElementsByTagName("input");
    for (i = 0; i < y.length; i++) {
        if (y[i].value == "") {
            y[i].className += " invalid";
            valid = false;
        }
    }
    return valid;
}
</script>

    <script>
        function showContent(contentId) {
            var contents = document.getElementsByClassName("content");
            for (var i = 0; i < contents.length; i++) {
                contents[i].style.display = "none";
            }
            document.getElementById(contentId).style.display = "block";
        }
    </script>
    </div>
    </div>
  </body>

</html>