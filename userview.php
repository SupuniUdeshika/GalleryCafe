<?php
@include 'config.php';


?>








<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Reservations</title>


     <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" 
  integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" 
  crossorigin="anonymous" referrerpolicy="no-referrer" />
  
<!--boostrap link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="stylesheet" href="./assets/tablestyle.css">
</head>
<body>

<div class="container">

            <?php
            if(isset($_GET['msg'])) {
                $msg = $_GET['msg'];
                echo'
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                '.$msg.'
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';
            }


            ?>      




            <li class="nav-item">
                <a href="loginSignup.php" class="navbar-link" data-nav-link>Sign up & login</a>
              </li>
            <div class="header-btn-group mx-3">
              <button class="search-btn" onclick="location.href='loginSignup.php'" aria-label="Search" data-search-btn>
                <ion-icon name="person-outline"></ion-icon> 

            </div>
        <h1>Admin - View Reservations</h1>
        <button class="btn btn-hover" onclick="location.href='admin.php' ">Logout</button>
<table class="table table-warning">
  <thead>
    <tr>
      <th scope="col"><h4>Id</h4></th>
      <th scope="col"><h4>Name</h4></th>
      <th scope="col"><h4>Email</h4></th>
      <th scope="col"><h4>Password</h4></th>
      <th scope="col"><h4>Designation</h4></th>
      
      

      
    </tr>
  </thead>
  <tbody>


    <?php

$sql = "SELECT * FROM `user_form`";
$result = mysqli_query($conn, $sql);



    while ($row = mysqli_fetch_assoc($result)){

        ?>


       <tr>
                <th><h5><?php echo $row['ID'] ?></h5></th>
                <td><h5><?php echo $row['name'] ?></h5></td>
                <td><h5><?php echo $row['email'] ?></h5></td>
                <td><h5><?php echo $row['password'] ?></h5></td>
                <td><h5><?php echo $row['user_type'] ?></h5></td>

                <td>
                <a href="updateuser.php?id=<?php echo $row["ID"] ?>" class="link-dark"><i class="fa-solid fa-pen-to-square fs-5 me-3"></i></a>
                <a href="deleteuser.php?id=<?php echo $row["ID"] ?>" class="link-dark"><i class="fa-solid fa-trash fs-5"></i></a>
            </td>
            </tr>

        <?php
       
        }
    


    ?>

</tbody>
</table>







    <!--icon link-->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>


    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->


</body>
</html>