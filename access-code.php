<?php
include("headers.php");
$code=$_POST['code'];
?>
<style>
.formulario { display: none; }
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
         <!-- Create a section -->
        <section class="create-section">
            <h2>Welcome Choose your name</h2>
            <div class="new-section">
                <table id="userTable" class="display">
        <tbody>
 <?php
        $result = mysqli_query($conn, "SELECT * FROM rusers WHERE code='$code'");
while ($row = mysqli_fetch_assoc($result)) {
    $code = $row['code']; // Define the $code variable
    echo "<tr>
            <td><button class='create-button' onclick=\"toggleForm('formulario{$row['id']}')\">{$row['name']} {$row['sname']}</button></td>
            <td>
                <div class='formulario' id='formulario{$row['id']}'>
                    <form action='access-codef.php' method='post'>
                        <input name='password' type='password' id='password{$row['id']}'>
                        <input type='hidden' name='id' value='{$row['id']}'>
                        <input type='hidden' name='code' value='{$code}'>
                        <button type='submit' name='action' value='signin'>Sign in</button>
                    </form>
                </div>
            </td>
        </tr>";
        }
        ?>

            </tbody>
    </table>


            </div>
        </section>


    </main>
    <script>
                function toggleForm(formId) {
                        var form = document.getElementById(formId);
                        form.style.display = (form.style.display === "none" || form.style.display === "") ? "block" : "none";
                }

    </script>
<?php include("footer.php"); ?>