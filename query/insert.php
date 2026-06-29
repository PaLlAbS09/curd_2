<?php
session_start();
include "../dbcon.php";


if(isset($_POST['addproduct'])){
    $name = $_POST['name'];
    $size = implode(", ", $_POST['size']); 
    $color = implode(", ", $_POST['color']); 
    $description = $_POST['description'];
    $category = $_POST['category'];
    $brand = $_POST['brand'];

    $sql = "INSERT INTO products(name,size,color,description,category,brand ) VALUES ('$name','$size','$color','$description','$category','$brand')";
    if(mysqli_query($conn,$sql)){

        $_SESSION['message'] = "Product Added Successfully";
        header("location:../list.php");
    }else{
        echo "Error: " . mysqli_error($conn);
    }
}


?>