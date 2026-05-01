<?php
$con = mysqli_connect("localhost", "root", "", "crud_db");
$del = $_GET["del"];
$stm = "DELETE FROM users WHERE id='$del'";
if (mysqli_query($con, $stm)) {
    echo "<script>location.replace('index.php')</script>";

} else {
    echo "ERROR IN" . $con->error;
}
?>