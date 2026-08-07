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

$sql = "SELECT * FROM rusers WHERE code='$code' AND iduser='$iduser'";
$result = mysqli_query($conn, $sql);

?>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.js"></script>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 10px;
            text-align: left;
            word-break: break-all;
        }
        .col1, .col2 {
            width: 70px;
        }
        .col3 {
            width: 45px;
        }
        .col5 {
            width: 60px;
        }
        .col4 {
            width: calc(100% - 245px); /* Resto del ancho */
        }
    </style>
     <script>
        function printPage(level, userId, code) {
            var printWindow = window.open(`certificadost.php?level=${level}&idcod=${userId}&code=${code}`, '_blank');
            printWindow.onload = function() {
                printWindow.print();
            };
        }
    </script>
         <!-- Create a section -->
        <section class="create-section">
            <h2>Manage Students Classroom Code: <?php echo $code; ?></h2>
            <b><p style="text-align: center">
                <a href="id.php?code=<?php echo $code; ?>" target="_blank"><button class="create-button">Print ID list</button></a></p> </b>
            <div class="new-section">
                <table id="userTable" class="display">
    <thead>
        <tr>
            <th class="col1">Name</th>
            <th class="col2">Second Name</th>
            <th class="col3">Level</th>
            <th class="col4">Challenges completed</th>
            <th class="col5">Print certificate</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $idusers = $row['id'];
                $sql1 = "SELECT * FROM ravance WHERE iduser='$idusers'";
                $result1 = mysqli_query($conn, $sql1);
                if (mysqli_num_rows($result1) > 0) {
                    $row1 = mysqli_fetch_assoc($result1);
                    $b = count(explode(',', $row1['reto']));
                    $c = ($row1['reto']=="") ? "" : implode(',', range(1, $b));
        ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['sname']; ?></td>
            <td><?php echo $row1['level']; ?></td>
            <td><?php echo $c ?></td>
            <td>
                <a href="#" onclick="printPage(1, '<?php echo $idusers; ?>', '<?php echo $code; ?>'); return false;" class="<?php echo ($row1['level']>=2) ? '' : 'disabled-link'; ?>"><button class="create-button">L-1</button></a>
                <a href="#" onclick="printPage(2, '<?php echo $idusers; ?>', '<?php echo $code; ?>'); return false;" class="<?php echo ($row1['level']>=3) ? '' : 'disabled-link'; ?>"><button class="create-button">L-2</button></a>
                <a href="#" onclick="printPage(3, '<?php echo $idusers; ?>', '<?php echo $code; ?>'); return false;" class="<?php echo ($row1['level']==3) ? '' : 'disabled-link'; ?>"><button class="create-button">L-3</button></a>
            </td>
        </tr>
        <?php
                }
            }
        }
        ?>
    </tbody>
</table>

            </div>
        </section>
     <script>
        $(document).ready(function() {
            $('#userTable').DataTable();

        });
    </script>
<?php include("footer.php"); ?>