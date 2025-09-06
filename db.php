<?php 
    $con = mysqli_connect('localhost','root','','rdbms_crud');

    if(!$con){
        die("Connection failed: " . mysqli_connect_error());
    }

    // Create Table
    $create_table = "CREATE TABLE IF NOT EXISTS students(
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        enroll_no VARCHAR(15) UNIQUE,
        degree TEXT,
        pre_degree TEXT,
        pre_school TEXT,
        mo_no VARCHAR(10),
        hostel BOOLEAN
    )";

    mysqli_query($con, $create_table);
   
   
?>
