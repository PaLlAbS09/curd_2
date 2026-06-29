<?php
session_start();
include('../dbcon.php');

$id = $_GET['id'];
$sql = "delete from products where id='$id'";
$query = mysqli_query($conn, $sql);
if ($query) {
    $_SESSION['message'] = "Product Deleted Successfully";
    header("location:../list.php");
} else {
    $_SESSION['message'] = "Product Not Deleted";
}
