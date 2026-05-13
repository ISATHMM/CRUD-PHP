<?php
include "database.php";

$id = $_GET['id'];

$sql = "DELETE FROM person WHERE id=$id";
$result = mysqli_query($conn, $sql);

if ($result) {
    echo "<script>      alert('Record deleted successfully');</script>";
    header("Location: view.php");
     exit();
} else {
    echo "Error deleting data: ".mysqli_error($conn);
}
?>