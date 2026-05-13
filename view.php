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
    <h1>View Records</h1>
    <div class="container">
        <div class="row">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone NO</th>
                        <th scope="col">Address</th>
                        <th scope="col">Action</th>

                    </tr>
                </thead>

                <?php
                // PHP code to fetch and display records from the database
                include "database.php";
                // Fetch records from the database
                $sql = "SELECT * FROM person";
                // Execute the query
                $result = mysqli_query($conn, $sql);


// Check if there are records and display them in the table
                if (mysqli_num_rows($result) > 0) {
                    // Loop through each record and display it in the table
                    while ($row = mysqli_fetch_assoc($result)) {
                        // name should be same as database column name
                        echo "<tbody>
                    <tr>
                        <th scope='row'>" . $row['id'] . "</th>
                        <td>" . $row['name'] . "</td>
                        <td>" . $row['email'] . "</td>
                        <td>" . $row['phone'] . "</td>
                        <td>" . $row['address'] . "</td>
                        <td><a href='edit.php?id=" . $row['id'] . "' class='btn btn-primary'>Edit</a> 
                        <a href='delete.php?id=" . $row['id'] . "' class='btn btn-danger'>Delete</a>
                        </td>
                    </tr>
                    </tbody>";
                    }
                } else {
                    echo "0 result";
                }

                ?>
            </table>

        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>