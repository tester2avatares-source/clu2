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
function generarCadenaAleatoria($longitud) {
    $caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $cadenaAleatoria = '';
    for ($i = 0; $i < $longitud; $i++) {
        $cadenaAleatoria .= $caracteres[rand(0, strlen($caracteres) - 1)];
    }
    return $cadenaAleatoria;
 }

$cadenaAleatoria = generarCadenaAleatoria(4);


if ($_SERVER["REQUEST_METHOD"] == "POST") {

$code= $_POST['code'];

$sql2 = "SELECT code FROM rooms WHERE code='$code'";
$result2 = mysqli_query($conn, $sql2);
if (mysqli_num_rows($result2) > 0) {
    // output data of each row
  $code = generarCadenaAleatoria(4);
}else{

    $name = $_POST['name'];
    $grado = $_POST['grado'];
    $school = $_POST['school'];

    $sql = "INSERT INTO rooms (iduser, name, code, grado, school)
    VALUES ('$iduser', '$name','$code', '$grado', '$school')";

     if (mysqli_query($conn, $sql)) {
         echo " <script>window.open('control-panelt.php','_self');
         </script>";
       } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
       }

    $conn->close();
    }
}
?>
     <style>
        input[type="text"], input[type="password"], input[type="email"], select {
            width: 50%;
            padding: 8px;
            margin: 2px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>
          <!-- Create a section -->
        <section class="create-section">
            <h2>Set up your class sections</h2>
            <div class="new-section">
                <p>Don't forget to write down your Access Code:</p>
<button class="create-button"><?php echo $cadenaAleatoria; ?></button>
            </div>
        </section>

    <div class="container">
        To start teaching with Code.org, first create one or more class sections. If you need more, you can create them later.
        <form method="post" action="registerclass.php">
            <input type="text" placeholder="Class Name" name="name" required autofocus>
            <select  name="grado" required>
            <option value="">Grade</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
            <option value="Other">Other</option>
            </select>
            <input  type="text" placeholder="School Name" name="school" required>
            <input type="hidden" name="code" value="<?php echo $cadenaAleatoria; ?>"> <br>
            <h5><input name="terms" type="checkbox" value="accept" required> I have read and accept the <a href="terms.html" target="_blank">terms and conditions of use</a> </h5>
            <br>
             <button type="submit" value="singup">Finish creating sections</button>

    </form>
    </div>

<?php include("footer.php"); ?>