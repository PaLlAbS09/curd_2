
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Product List</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>



<div class="container">
    <h3>All Products</h3>
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['message']; ?>
           <?php unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>
    <a href="add.php" class="btn btn-info"> Add Product</a>
    

    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Name</th>
      <th scope="col">Size</th>
      <th scope="col">Color</th>
      <th scope="col">Description</th>
      <th scope="col">Category</th>
      <th scope="col">Brand</th>
    </tr>
  </thead>
 <tbody> 

      <?php
      include('dbcon.php');
      $sql="select * from products";
      $query=mysqli_query($conn,$sql);
      if(mysqli_num_rows($query)==0){
        echo "<tr><td colspan='10' class='text-center'>No Records Found</td></tr>";
      }
      ?>
      <?php 
      $index = 1; 
      while($rows=mysqli_fetch_assoc($query)) {?>
        
      <tr>
        <td><?= $index ++ ?></td>
        <td><?= $rows['Name']?></td>
        <td><?= $rows['size']?></td>
        <td><?= $rows['color']?></td>
        <td><?= $rows['description']?></td>
        <td><?= $rows['category']?></td>
        <td><?= $rows['brand']?></td>
        <td><a href='edit.php?id=<?= $rows['id'] ?>' class="btn btn-primary">Update</a></td>
        <td><a href='./query/delete.php?id=<?= $rows['id'] ?>' class="btn btn-danger">Delete</a></td>
      </tr>
      
      <?php } ?>
    </tbody>
</table>
   
</div>


</body>


</body>
</html>