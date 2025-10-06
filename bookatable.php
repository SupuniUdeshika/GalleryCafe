<?php

@include 'config.php';

if(isset($_POST['find'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $person = $_POST['person'];
}

    $sql = "INSERT INTO `tableview`(`id`, `name`, `email`, `date`, `time`, `person`) 
    VALUES ('$name','$email','$date','$time','$person')";


if($conn->query($sql)==TRUE){
   
   header('location:user_page.php');
   echo "<script> alert('Booking successfully')</script>";
}else{
    echo "<script> alert('error')</script>";
}

$conn->close();


?>