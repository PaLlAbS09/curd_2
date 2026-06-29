<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Update Product</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>

<body>
    <?php
    include('dbcon.php');
    $id = $_GET['id'];
    $sql = "select * from products where id='$id'";
    $query = mysqli_query($conn, $sql);
    $rows = mysqli_fetch_assoc($query);
    ?>
    <div class="container">
        <h1 class="mt-4 mb-4">Update Product</h1>

        <form action="./query/update.php" method="post">
            <input type="hidden" name="id" value="<?= $rows['id'] ?>">
            <div class="form-group">
                <label>Name</label>
                <input type="text" class="form-control" name="Name" value="<?= $rows['Name'] ?>">
            </div>

            <div class="form-group">
                <div class="mb-3">
                    <label class="form-label">Size</label>
                    <br>
                    <input type="checkbox" name="size[]" value="XS" <?= $rows['size'] ?>>XS
                    <input type="checkbox" name="size[]" value="S" <?= $rows['size'] ?>>S
                    <input type="checkbox" name="size[]" value="M" <?= $rows['size'] ?>>M
                    <input type="checkbox" name="size[]" value="L" <?= $rows['size'] ?>>L
                    <input type="checkbox" name="size[]" value="XL" <?= $rows['size'] ?>>X
                </div>

                <div class="mb-3">
                    <label class="form-label">color</label>
                    <br>
                    <input type="checkbox" name="color[]" value="Red" <?= $rows['color'] ?>>Red
                    <input type="checkbox" name="color[]" value="Blue" <?= $rows['color'] ?>>Blue
                    <input type="checkbox" name="color[]" value="Green" <?= $rows['color'] ?>>Green
                    <input type="checkbox" name="color[]" value="Yellow" <?= $rows['color'] ?>>Yellow
                    <input type="checkbox" name="color[]" value="Black" <?= $rows['color'] ?>>Black

                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <input type="text" class="form-control" name="description" value="<?= $rows['description'] ?>">
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" class="form-control" name="category" value="<?= $rows['category'] ?>">
            </div>

            <div class="form-group">
                <label>Brand</label>
                <input type="text" class="form-control" name="brand" value="<?= $rows['brand'] ?>">
            </div>

            <button type="submit" class="btn btn-primary" name="updateproduct">Update Product</button>
        </form>
    </div>
</body>

</html>