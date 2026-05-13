<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- bootstrap  css-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <h1>Add New Product</h1>

    <div class="container mt-5">
        <form method="post">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control"  name="email" required>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control"  name="phone" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" name="address" required>
                </div>
            </div>
            <button type="submit" name="saved_record" class="btn btn-primary mt-3">Add Product</button>
        </form>
    </div>

    <?php
        include "database.php";

    if(isset($_POST["saved_record"])){
        $getname = $_POST["name"];
        $getemail = $_POST["email"];
        $getphone = $_POST["phone"];
        $getaddress = $_POST["address"];

        //insert data into database
        $sql = "INSERT INTO person (name, email, phone, address) VALUES ('$getname', '$getemail', '$getphone', '$getaddress')";

        //execute query
        $result = mysqli_query($conn, $sql);

        //check if data inserted successfully
        if ($result) {
            echo "<script>      alert('New record created successfully');</script>";
            header("Location: view.php");
             exit();
        } else {
            echo "Error inserting data: ".mysqli_error($conn);
        }
    }

    ?>












    <!-- bootstrap js -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>