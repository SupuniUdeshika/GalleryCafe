<?php

@include 'config.php';

if(isset($_POST['find'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $person = $_POST['person'];
    $date = $_POST['date'];
    $time = $_POST['time'];
}

    $sql = "INSERT INTO `bookingtable`( `name`, `email`, `date`, `time`, `person`) 
    VALUES ('$name','$email','$date','$time','$person')";


if($conn->query($sql)==TRUE){
   
   header('location:customer.php');
   echo "<script> alert('Booking successfully')</script>";
}else{
    echo "<script> alert('error')</script>";
}

$conn->close();


?>