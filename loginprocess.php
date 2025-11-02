<?php
session_start();
include 'database.php';
include 'header.php';

if(isset($_POST['submit'])) {
    $email=$_POST['loginusername'];
    $password=$_POST['loginpassword'];

    // Use prepared statement to select user
    $stmt = mysqli_prepare($con, "SELECT * FROM credentials WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['passwd'])) {
            echo "<script>alert('login ok')</script>";
            $_SESSION["email"] = $email;

            // Display user details
            echo "<h1>YOUR DETAILS</h1>";
            echo "<table style='border-collapse: collapse; width: 50%;'>";
            echo "<thead>";
            echo "<tr style='background:transparent; color:white;'>";
            echo "<th style='border: 1px solid black; padding: 18px; text-align: left;'>Name</th>";
            echo "<th style='border: 1px solid black; padding: 18px; text-align: left;'>Email</th>";
            echo "<th style='border: 1px solid black; padding: 18px; text-align: left;'>Blood Group</th>";
            echo "<th style='border: 1px solid black; padding: 18px; text-align: left;'>Gender</th>";
            echo "<th style='border: 1px solid black; padding: 18px; text-align: left;'>Phone</th>";
            echo "<th style='border: 1px solid black; padding: 18px; text-align: left;'>State</th>";
            echo "<th style='border: 1px solid black; padding: 18px; text-align: left;'>Area</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
            // Rewind the result set
            mysqli_data_seek($result, 0);
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr style='border: 1px solid black; background-color: transparent;'>";
                echo "<td style='border: 1px solid black; padding: 18px;'>" . $row["name"] . "</td>";
                echo "<td style='border: 1px solid black; padding: 18px;'>" . $row["email"] . "</td>";
                echo "<td style='border: 1px solid black; padding: 18px;'>" . $row["bloodgrp"] . "</td>";
                echo "<td style='border: 1px solid black; padding: 18px;'>" . $row["gender"] . "</td>";
                echo "<td style='border: 1px solid black; padding: 18px;'>" . $row["phone"] . "</td>";
                echo "<td style='border: 1px solid black; padding: 18px;'>" . $row["state"] . "</td>";
                echo "<td style='border: 1px solid black; padding: 18px;'>" . $row["area"] . "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<script>alert('wrong username and password')</script>";
            echo "<script>window.open('index.php','_self')</script>";
        }
    }
    else{
        echo "<script>alert('wrong username and password')</script>";
        echo "<script>window.open('index.php','_self')</script>";
    }
    mysqli_stmt_close($stmt);
    mysqli_close($con);
}

include 'footer.php';
?>
