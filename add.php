<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Add New Product</h4>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">product-record</p>

                        <form action="./query/insert.php" method="post">

                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control">

                            </div>

                            <div class="mb-3">
                                <label class="form-label">size</label>
                                <br>
                                <input type="checkbox" name="size[]" value="XS"> XS
                                <input type="checkbox" name="size[]" value="S"> S
                                <input type="checkbox" name="size[]" value="M"> M
                                <input type="checkbox" name="size[]" value="L"> L
                                <input type="checkbox" name="size[]" value="XL"> XL
                            </div>

                            <div class="mb-3">
                                <label class="form-label">color</label>
                                <br>
                                <input type="checkbox" name="color[]" value="Red"> Red
                                <input type="checkbox" name="color[]" value="Blue"> Blue
                                <input type="checkbox" name="color[]" value="Green"> Green
                                <input type="checkbox" name="color[]" value="Yellow"> Yellow
                                <input type="checkbox" name="color[]" value="Black"> Black

                            </div>

                            <div class="mb-3">
                                <label class="form-label">description</label>
                                <input type="text" name="description" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">category</label>
                                <input type="text" name="category" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">brand</label>
                                <input type="text" name="brand" class="form-control">
                            </div>

                            <div class="mt-4">
                                <button type="submit" name="addproduct" class="btn btn-primary">Add</button>
                                <a href="" class="btn btn-secondary ms-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>