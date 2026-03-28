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

    <title>Student Edit</title>
</head>

<body>

    <div class="container mt-5">


        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Student Edit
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

                            $id=$row['id'];
                            $name=$row['name'];
                            $email=$row['email'];
                            $phone=$row['phone'];
                            $course=$row['course'];
                            // echo $name.$email.$phone.$course;
                    }

                    ?>


                        <form action="new-code.php" method="POST">
                            <input type="hidden" name="student_id" value="<?= $id; ?>">

                            <div class="mb-3">
                                <label>Student Name</label>
                                <input type="text" name="name" class="form-control" value="<?=  $name; ?>">
                            </div>
                            <div class="mb-3">
                                <label>Student Email</label>
                                <input type="email" name="email" class="form-control" value="<?= $email; ?>">
                            </div>
                            <div class="mb-3">
                                <label>Student Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?= $phone; ?>">
                            </div>
                            <div class="mb-3">
                                <label>Student Course</label>
                                <input type="text" name="course" class="form-control" value="<?= $course; ?>">
                            </div>
                            <div class="mb-3">
                                <button type="submit" name="update_student" class="btn btn-primary">
                                    Update Student
                                </button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>