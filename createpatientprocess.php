<?php
include('connect.php');

	$name=$_POST['name'];
    $dob=$_POST['dob'];
    $address=$_POST['address'];
	
   
    

if (isset($_POST["create"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $dob = mysqli_real_escape_string($db_con, $_POST["dob"]);
    $address = mysqli_real_escape_string($db_con, $_POST["address"]);

	
    $sqlInsert = "INSERT INTO patient(name , dob , address) VALUES ('$name','$dob','$address')";
    if(mysqli_query($db_con,$sqlInsert)){
        session_start();
        $_SESSION["create"] = "patient Added Successfully!";
        header("Location:viewadmin.php");
    }else{
        die("Something went wrong");
    }
}


    


?>