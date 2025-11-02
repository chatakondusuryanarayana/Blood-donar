<?php
session_start();
include 'database.php';
if(isset($_POST['submit'])) {
    $name=$_POST['regsitername'];
    $email=$_POST['registeremail'];
    $number=$_POST['registernumber'];
    $password=$_POST['registerpassword'];
    $bloodgroup=$_POST['registerbloodgroup'];
    $gender=$_POST['registergender'];
    $birthdate=$_POST['registerbirthdate'];
    $weight=$_POST['registerweight'];
    $state=$_POST['registerstate'];
    $zipcode=$_POST['registerzipcode'];
    $district=$_POST['registerdistrict'];
    $area=$_POST['registerarea'];
    $landmarks=$_POST['registerlandmarks'];

    // Use prepared statement to check if email exists
    $stmt = mysqli_prepare($con, "SELECT email FROM credentials WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        echo "<script>alert('This email address is already registered')</script>";
        echo "<script>window.open('registration.php','_self')</script>";
    } else {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Use prepared statement to insert new user
        $stmt = mysqli_prepare($con, "INSERT INTO credentials(name,email,phone,passwd,bloodgrp,gender,birthdate,weight,state,zipcode,district,area,landmark) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "sssssssssssss", $name, $email, $number, $hashed_password, $bloodgroup, $gender, $birthdate, $weight, $state, $zipcode, $district, $area, $landmarks);

        if(mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Registration Successfull')</script>";
            $_SESSION["email"] = $email;
            header('location:signupsuccess.php');
        } else {
            echo "Error:".mysqli_error($con);
        }
    }
    mysqli_stmt_close($stmt);
    mysqli_close($con);
}
?>