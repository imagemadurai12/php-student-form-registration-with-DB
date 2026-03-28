<?php
session_start();
include_once('./dbcon.php');

// INSERT
if(isset($_POST['save_student']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $course=$_POST['course'];
    $status="active";
    
    $query="INSERT INTO students (name,email,phone,course,status) VALUES ('$name','$email','$phone','$course','$status')";
    echo $query;
    
    $res=mysqli_query($con,$query);
    
    if($res)
    {
        $_SESSION['message']='inserted successfully';
        header('Location:./student-create.php');
    }
    else{
        $_SESSION['message']='Not Inserted';
        header('Location:./student-create.php');
    }
    
    
}


// EDIT
if(isset($_POST['update_student']))
{
    $id=$_POST['student_id'];
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $course=$_POST['course'];
    
    $query="UPDATE students SET name='$name',email='$email',phone='$phone',course='$course' WHERE id='$id'";
    echo $query;
    
    $res=mysqli_query($con,$query);
    
    if($res)
    {
        $_SESSION['message']='Record Updated successfully';
        header('Location:./index.php');
    }
    else{
        $_SESSION['message']='Record not Updated';
        header('Location:./index.php');
    }
    
    
}



// DELETE
if(isset($_POST['delete_student']))
{   
    // echo "Wroking";
    $id=$_POST['student_id'];
    $status="inactive";
    
    $query="UPDATE students SET status='$status' WHERE id='$id'";
    echo $query;
    
    $res=mysqli_query($con,$query);
    
    if($res)
    {
        $_SESSION['message']='Record Deleted successfully';
        header('Location:./index.php');
    }
    else{
        $_SESSION['message']='Record not Deleted';
        header('Location:./index.php');
    }
    
    
}




?>