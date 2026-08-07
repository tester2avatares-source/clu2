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
$code=$_GET['code'];
$c=0;
if ($_SERVER["REQUEST_METHOD"] == "POST") {

$nameal = $_POST['name'];
$snameal = $_POST['sname'];

$sql2 = "SELECT name,sname,code FROM rusers WHERE name='$nameal' AND sname='$snameal' AND code='$code'";
$result2 = mysqli_query($conn, $sql2);
if (mysqli_num_rows($result2) > 0) {
    // output data of each row
   $c=1;
}else{
    $age = $_POST['age'];
    $sexo = $_POST['sexo'];
    $accessal=3;
    function generarCadenaAleatoria($longitud) {
    $caracteres = '1234567890zxcvbnmasdfghjklqwertyuiop';
    $cadenaAleatoria = '';
    for ($i = 0; $i < $longitud; $i++) {
            $cadenaAleatoria .= $caracteres[rand(0, strlen($caracteres) - 1)];
        }
        return $cadenaAleatoria;
     }
    $cadenaAleatoria = generarCadenaAleatoria(4);
    $password =$cadenaAleatoria;
    $sql = "INSERT INTO rusers (name, sname, age, sexo, password, code, iduser, access)
    VALUES ('$nameal','$snameal', '$age', '$sexo', '$password', '$code', '$iduser', '$accessal')";

    if (mysqli_query($conn, $sql)) {
           $iduseral = mysqli_insert_id($conn);
           $level=0;
           $sql = "INSERT INTO rlevel (iduser, level, code) VALUES ('$iduseral', '$level', '$code')";
           if (mysqli_query($conn, $sql)) {
               $level=1;
               $sql = "INSERT INTO ravance (iduser, level, code) VALUES ('$iduseral', '$level', '$code')";
               if (mysqli_query($conn, $sql)) {
                 echo " <script>window.open('manage-students.php?code=". $code."','_self');
                 </script>";
               } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
               }
           }
    }

    $conn->close();
    }
}

$sql1 = "SELECT * FROM rooms WHERE iduser='$iduser'";
$result1 = mysqli_query($conn, $sql1);
?>
    <style>
        input[type="text"], input[type="password"], input[type="email"], select {
            width: 90%;
            padding: 8px;
            margin: 2px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
        <!-- Create a section -->
             <section class="create-section">
    <h1>Manage Students Classroom Code: <?php echo $code; ?></h1>
    <b><p style="text-align: center"><a href="id.php?code=<?php echo $code; ?>" target="_blank">Print ID list</a></p> </b>

      <?php
                if($c=="1"){
                    echo "<b>Student is already registered</b>";
                }
            ?>
    <table id="userTable" class="display">
        <thead>
            <tr>
                <th>Name</th>
                <th>Second Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Password</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr><form action='manage-students.php?code=<?php echo $code; ?>' method='post'>
                <td ><input type="text" name="name" placeholder="First Name" required></td>
                <td ><input type="text" name="sname" placeholder="Second Name" required></td>
                <td ><select  name="age" required>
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
                </td>
                <td ><select  name="sexo" size="1" required>
                    <option value="">Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                    </select>
                </td>
                <td><input type="text" name="password" placeholder="Auto-generated" readonly="readonly"></td>
                <td>
                    <button type='submit' name='action' value='add'>Add</button>
                </td>
                </form>
            </tr>
          <?php
            $result = mysqli_query($conn, "SELECT * FROM rusers WHERE code='$code'");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['sname']}</td>
                        <td>{$row['age']}</td>
                        <td>{$row['sexo']}</td>
                        <td>{$row['password']}</td>
                        <td>
                                <form action='process.php' method='post' style='display:inline;'>
                                    <input type='hidden' name='id' value='{$row['id']}'>
                                    <button type='submit' name='action' value='edit' disabled>Edit</button>
                                </form>
                        </td>
                    </tr>";
            }
            ?>
        </tbody>
    </table>
</section>
    <script>
        $(document).ready(function() {
            $('#userTable').DataTable();

        });
    </script>
<?php include("footer.php"); ?>