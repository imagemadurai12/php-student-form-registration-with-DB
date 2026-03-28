<?php
include_once('./dbcon.php');
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Student View</title>
</head>

<body>

    <div class="container mt-5">

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Student View Details
                            <a href="index.php" class="btn btn-danger float-end">BACK</a>
                        </h4>
                    </div>
                    <div class="card-body">


                    <?php
                        if(isset($_GET['id']))
                        {
                            $uid=$_GET['id'];
                            // echo $uid;

                            $query="SELECT * FROM students WHERE id='$uid'";
                            // echo $query;

                            $res=mysqli_query($con,$query);

                            $row=mysqli_fetch_array($res);

                            $name=$row['name'];
                            $email=$row['email'];
                            $phone=$row['phone'];
                            $course=$row['course'];
                        }
                        ?>


                        <div class="mb-3">
                            <label>Student Name</label>
                            <p class="form-control">
                               <?= $name; ?>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label>Student Email</label>
                            <p class="form-control">
                                <?= $email; ?>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label>Student Phone</label>
                            <p class="form-control">
                                <?= $phone; ?>
                            </p>
                        </div>
                        <div class="mb-3">
                            <label>Student Course</label>
                            <p class="form-control">
                                <?= $course; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>