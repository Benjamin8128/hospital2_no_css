<?php
include('connect.php');

	$name=$_POST['name'];
    $dob=$_POST['dob'];
    $address=$_POST['address'];
	
    
    



if (isset($_POST["edit"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $dob = mysqli_real_escape_string($db_con, $_POST["dob"]);
    $address = mysqli_real_escape_string($db_con, $_POST["address"]);
    $id = mysqli_real_escape_string($db_con, $_POST["id"]);
    $sqlUpdate = "UPDATE patient SET name = '$name', dob = '$dob', address = '$address' WHERE id='$id'";
    if(mysqli_query($db_con,$sqlUpdate)){
        session_start();
        $_SESSION["update"] = "patient Record Updated Successfully!";
        header("Location:viewpatient.php");
    }else{
        die("Something went wrong");
    }
	}

	

?>