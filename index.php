<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container ">
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header display-1">
                        Student CRUD APP
                    </div>
                    <div class="card-body">
                        <a href="add.php" class="btn btn-success">Add New</a>
                        <br><br>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">S.no</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Address</th>
                                    <th scope="col">Mobile</th>
                                    <th scope="col">Option</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $con = mysqli_connect("localhost", "root", "", "crud_db");
                                $run = mysqli_query($con, "SELECT * FROM USERS");

                                $uid = 1;
                                while ($row = mysqli_fetch_array($run)) {

                                    ?>
                                    <tr>

                                        <td><?php echo $uid; ?></td>
                                        <td><?php echo $row['name']; ?></td>
                                        <td><?php echo $row['address']; ?></td>
                                        <td><?php echo $row['mobile']; ?></td>
                                        <td>
                                            <a class="btn btn-success"
                                                href="edit.php?edit=<?php echo $row['id'] ?>">Edit</a>
                                            <a class="btn btn-danger"
                                                href="delete.php?del=<?php echo $row['id'] ?>">Delete</a>
                                        </td>
                                    </tr>
                                    <?php $uid++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>