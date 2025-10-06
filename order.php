<?php

@include 'config.php';

if(isset($_POST['Oder'])){

    $name = $_POST['Name'];
    $email = $_POST['Email'];
    $date = $_POST['Date'];
    $time = $_POST['Time'];
    $food = $_POST['Food'];
}

    $sql = "INSERT INTO `orderfood`(`name`, `Email`, `date`, `time`, `food`) 
    VALUES ('$name','$email','$date','$time','$food')";


if($conn->query($sql)==TRUE){
   
   header('location:customer.php');
   $succes[] = 'Your reservation place!';
}else{
    echo "<script> alert('error')</script>";
}

$conn->close();


?>