<?php

@include 'config.php';

if(isset($_POST['park'])){

    $name = $_POST['Name'];
    $contact = $_POST['Contact'];
    $date = $_POST['Date'];
    $time = $_POST['Time'];
    $model = $_POST['Model'];
}

    $sql = "INSERT INTO `car_park`(`name`, `phoneNo`, `date`, `time`, `vehical`) 
    VALUES ('$name','$contact','$date','$time','$model')";


if($conn->query($sql)==TRUE){
   
   header('location:customer.php');
   $succes[] = 'Your account has been created!';

}else{
    echo "<script> alert('error')</script>";
}

$conn->close();


?>