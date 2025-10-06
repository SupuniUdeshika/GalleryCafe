<?php
@include 'config.php';

if(isset($_POST['submit'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = md5($_POST['password']);
    $cpass = md5($_POST['cpassword']);
    $user_type = $_POST['user_type'];



$select = " SELECT * FROM user_form WHERE email = '$email' && password = '$pass' ";

$result = mysqli_query($conn, $select);

if(mysqli_num_rows($result) > 0){

    $error[] = 'user already exist!';

}else{

   if($pass != $cpass){
      $error[] = 'password!';
   }else{
      $insert = "INSERT INTO user_form (name, email, password, user_type) VALUES('$name','$email','$pass','$user_type')";
      mysqli_query($conn, $insert);
      $succes[] = 'Your account has been created!';
      
   }
}

};

?>


<?php
@include 'config.php';

session_start();

if(isset($_POST['log'])){


    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = md5($_POST['password']);

$select = " SELECT * FROM user_form WHERE email = '$email' && password = '$pass' ";

$result = mysqli_query($conn, $select);

if(mysqli_num_rows($result) > 0){

    

        $row = mysqli_fetch_array($result);
  
        if($row['user_type'] == 'admin'){
  
           $_SESSION['admin_name'] = $row['name'];
           header('location:admin.php');
  
        }if($row['user_type'] == 'staff'){
  
            $_SESSION['staff_name'] = $row['name'];
            header('location:staff.php');
   
         }elseif($row['user_type'] == 'customer'){
  
           $_SESSION['user_name'] = $row['name'];
           header('location:customer.php');
  
        }
       
     }else{
        $error[] = 'incorrect email or password!';
     }

};

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>signin-signup</title>

    <!-- Link to font -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!--sweet alert -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <!-- Link to CSS -->
    <link rel="stylesheet" href="ls.css">

    <script src="https://kit.fontawesome.com/64d58efce2.js"crossorigin="anonymous"></script>

</head>
<body>
    <!--Login Page-->
    <div class="container">
        <div class="signin-signup">
            <form action="" method="post" class="sign-in-form">
                <h2 class="title">Sign in</h2>


                <?php
                        if(isset($error)){
                        foreach($error as $error){
                        echo '<span class="error-msg">'.$error.'</span>';
                             };
                        };
                    ?>



                    <?php
                        if(isset($succes)){
                        foreach($succes as $succes){
                        echo '<script>
                            swal("thank you!", "You account has been created");</script>';
                             };
                        };
                    ?>

                <!-- Username and Password Field -->
                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="email" name="email" required placeholder="Email">
                </div>

                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" required placeholder="Password">
                </div>

                <!-- Login Button -->
                <input type="submit" name="log" value="Login" class="btn">

                <!-- Social Media Icons -->
                <p class="social-text">Or Sign in with social platform</p>
                <div class="social-media">
                    <a href="#" class="social-icon">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-linkedin-in"></i>
                    </a>

                </div>

                <p class="account-text">Don't have an Account? <a href="#" id="sign-up-btn2">Sign up</a></p>

            </form>

            <!-- Sign up form starting -->
            <form action="" method="post" name ="register" class="sign-up-form" onsubmit="return validateForm()">
                <h2 class="title">Sign up</h2>

               

                <!-- Username,Email and Password Field -->
                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" required placeholder="Username" required>
                </div>

                <div class="input-field">
                    <i class="fas fa-envelope"></i>
                    <input type="text" name="email"required placeholder="Email" required>
                </div>

                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" required placeholder="Password" required>
                </div>

                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="cpassword" required placeholder="Confirm Password" required>
                </div>

                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <select name="user_type" required>

                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                        <option value="customer">Customer</option>

                    </select>

                </div>

                <p class="error" id="pwd_err"></p>

                <!-- Sign up Button -->
                <input type="submit" name="submit" value="Sign up" class="btn">

                <!-- Social Media Icons -->
                <p class="social-text">Or Sign in with social platform</p>
                <div class="social-media">
                    <a href="#" class="social-icon">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="" class="social-icon">
                        <i class="fab fa-linkedin-in"></i>
                    </a>

                </div>

                <p class="account-text">Already have an Account? <a href="#" id="sign-in-btn2">Sign in</a></p>

            </form>

        </div>

        <!-- Sign in/ Left Panel -->
        <div class="panels-container">
            <div class="panel left-panel">
                <div class="content">
                    <h3>Member of The Gallery Cafe?</h3>
                    <p>Create your account to unlock special offers, 
                        save your favorite dishes, and reserve your table easily.</p>
                    <button class="btn" id="sign-in-btn">Sign in</button>
                </div>
                <img src="undraw_special_event_-4-aj8.svg" alt="" class="image">
            </div>

        <!-- Sign up/ Right Panel -->
            <div class="panel right-panel">
                <div class="content">
                    <h3>New to The Gallery Cafe?</h3>
                    <p>Create your account to unlock special offers, 
                        save your favorite dishes, 
                        and reserve your table easily.</p>
                        <button class="btn" id="sign-up-btn">Sign up</button>
                </div>
                <img src="undraw_coffee_time_e8cw.svg" alt="" class="image">
            </div>
        </div>  
    </div>

    <script src="app.js"></script>

    <script>
        function validateForm() {
            const username = document.forms["register"]["name"].value;
            const email = document.forms["register"]["email"].value;
            const password = document.forms["register"]["password"].value;
            const confirmPassword = document.forms["register"]["cpassword"].value;
            const userType = document.forms["register"]["user_type"].value;
            let valid = true;

            if (username === "") {
                document.getElementById("result").innerHTML = "Username is required.";
                valid = false;
            } else if (email === "") {
                document.getElementById("result").innerHTML = "Email is required.";
                valid = false;
            } else if (password === "") {
                document.getElementById("result").innerHTML = "Password is required.";
                valid = false;
            } else if (confirmPassword === "") {
                document.getElementById("result").innerHTML = "Confirm Password is required.";
                valid = false;
            } else if (password !== confirmPassword) {
                document.getElementById("pwd_err").innerHTML = "Passwords do not match.";
                valid = false;
            } else if (userType === "") {
                document.getElementById("result").innerHTML = "User Type is required.";
                valid = false;
            } else {
                document.getElementById("result").innerHTML = "Validation successful!";
                document.getElementById("pwd_err").innerHTML = "";
            }

            return valid;
        }
    </script>
    
</body>
</html>