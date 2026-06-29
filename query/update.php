<?php
session_start();
include('../dbcon.php');

if(isset($_POST['updateproduct'])){
    $id=$_POST['id'];
    $name=$_POST['Name'];
    $size = isset($_POST['size']) ? implode(',', $_POST['size']) : '';
    $color = isset($_POST['color']) ? implode(',', $_POST['color']) : '';
    $description=$_POST['description'];
    $category=$_POST['category'];
    $brand=$_POST['brand'];

    $sql="update products set name='$name', size='$size', color='$color', description='$description', category='$category', brand='$brand' where id='$id'";
    $query=mysqli_query($conn,$sql);
    if($query){
        $_SESSION['message']="Product Updated Successfully";
        header('location:../list.php');
    }else{
        $_SESSION['message']="Product Not Updated";
        header('location:../list.php');
    }
}


?>