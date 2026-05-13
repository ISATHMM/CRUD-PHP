<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>

    <h1>edit Data</h1>
    <?php
    // PHP code to fetch the record to be edited from the database
    include "database.php";
    // Get the ID of the record to be edited from the URL
    $id = $_GET['id'];
    // Fetch the record from the database based on the ID
    $sql = "SELECT * FROM person WHERE id=$id";
    // Execute the query
    $result = mysqli_query($conn, $sql);
    // Fetch the record as an associative array
    $row = mysqli_fetch_assoc($result);

    //update record in the database
    if (isset($_POST["saved_record"])) {
        //get the updated data from the form
        $getname = $_POST["name"];
        $getemail = $_POST["email"];
        $getphone = $_POST["phone"];
        $getaddress = $_POST["address"];

        //update the record in the database
        $sql = "UPDATE person SET name='$getname', email='$getemail', phone='$getphone', address='$getaddress' WHERE id=$id";

        //execute the query
        $result = mysqli_query($conn, $sql);

        //check if data updated successfully
        if ($result) {
            echo "<script>      alert('Record updated successfully');</script>";
            header("Location: view.php");
             exit();
        } else {
            echo "Error updating data: ".mysqli_error($conn);
        }
    }

    ?>

    <div class="container mt-5">
        <form method="post">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Name</label>
                    <!-- Pre-fill the form fields with the existing data from the database -->
                    <!--name should be same as database column name -->
                    <input type="text" class="form-control" name="name" value="<?php echo $row['name']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <!-- Pre-fill the form fields with the existing data from the database -->
                    <!--name should be same as database column name -->

                    <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>" required>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <!-- Pre-fill the form fields with the existing data from the database -->
                    <!--name should be same as database column name -->

                    <input type="text" class="form-control" name="phone" value="<?php echo $row['phone']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="address" class="form-label">Address</label>
                    <!-- Pre-fill the form fields with the existing data from the database -->
                    <!--name should be same as database column name -->

                    <input type="text" class="form-control" name="address" value="<?php echo $row['address']; ?>"
                        required>
                </div>
            </div>
            <button type="submit" name="saved_record" class="btn btn-primary mt-3">Update Product</button>
        </form>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>