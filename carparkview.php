<?php
@include 'config.php';


?>








<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Reservations</title>
<!--boostrap link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="./assets/tablestyle.css">
</head>
<body>


<div class="container">
        <h1>Admin - View Reservations</h1>
<table class="table table-warning">
  <thead>
    <tr>
      <th scope="col"><h4>Id</h4></th>
      <th scope="col"><h4>Name</h4></th>
      <th scope="col"><h4>Contact</h4></th>
      <th scope="col"><h4>Date</h4></th>
      <th scope="col"><h4>Time</h4></th>
      <th scope="col"><h4>Model</h4></th>
      
      

      
    </tr>
  </thead>
  <tbody>


    <?php

$sql = "SELECT `id`, `name`, `phoneNo`, `date`, `time`, `vehical` FROM `car_park`";
$result = mysqli_query($conn,$sql);

if ($result) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)){
        $id=$row['id'];
        $name=$row['name'];
        $contact=$row['phoneNo'];
        $date=$row['date'];
        $time=$row['time'];
        $model=$row['vehical'];
        

        echo '<tr>
                <th scope="row"></h5>'.$id.'</h5></th>
                <td><h5>'.$name.'</h5></td>
                <td><h5>'.$contact.'</h5></td>
                <td><h5>'.$date.'</h5></td>
                <td><h5>'.$time.'</h5></td>
                <td><h5>'.$model.'</h5></td>
                <td><h5><button>Accept</button> <button class="reject">Reject</button></h5></td>
            </tr>';
        }
    }


    ?>

    </div>




    <script>
function acceptReservation(id) {
    if (confirm("Are you sure you want to accept this reservation?")) {
        window.location.href = "accept.php?id=" + id;
    }
}

function rejectReservation(id) {
    if (confirm("Are you sure you want to reject this reservation?")) {
        window.location.href = "reject.php?id=" + id;
    }
}
</script>





    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
</body>
</html>