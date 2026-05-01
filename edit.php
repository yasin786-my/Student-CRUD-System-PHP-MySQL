<?php
$con = mysqli_connect("localhost", "root", "", "crud_db");
$edit = $_GET["edit"];
$stm = "SELECT * FROM users WHERE id='$edit'";
$result = mysqli_query($con, $stm);
$row = mysqli_fetch_array($result);

if (isset($_POST["submit"])) {
    $name = $_POST["name"];
    $address = $_POST["address"];
    $mobile = $_POST["mobile"];
    $stm = "UPDATE  users SET name='$name', address='$address', mobile='$mobile' WHERE id = '$edit'";
    if (mysqli_query($con, $stm)) {
        echo "<script>location.replace('index.php')</script>";

    } else {
        echo "ERROR IN" . $con->error;
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student CRUD | EDIT</title>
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
                        <form action="edit.php?edit=<?php echo $edit; ?>" method="post">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" placeholder="Enter Name" class="form-control"
                                    value="<?php echo $row['name'] ?>" name="name" id="name">
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" placeholder="Enter Address" class="form-control"
                                    value="<?php echo $row['address'] ?>" name="address" id="address">
                            </div>
                            <div class="mb-3">
                                <label for="mobile" class="form-label">Mobile</label>
                                <input type="text" placeholder="Enter Mobile" class="form-control"
                                    value="<?php echo $row['mobile'] ?>" name="mobile" id="mobile">
                            </div>
                            <button type="submit" class="btn btn-primary " name="submit" value="form">Submit</button>
                        </form>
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