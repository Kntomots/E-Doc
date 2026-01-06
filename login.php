<?php 
ini_set('session.cookie_domain', (strpos($_SERVER['HTTP_HOST'],'.') !== false) ? $_SERVER['HTTP_HOST'] : '');
session_start();
$cookie_name = "userLogin";

?>
<?php
if(isset($_COOKIE[$cookie_name])){
    echo $_COOKIE[$cookie_name];
    echo $_COOKIE['username'];

}
$con = mysqli_connect("localhost","root","","e_doc");
mysqli_set_charset($con, "utf8");
if (isset($_POST['submit'])) {
    if(isset($_POST['username']) && isset($_POST['password'])){
        $username = $_POST['username'];
        $password = $_POST['password'];

        $select = mysqli_query($con, "SELECT * FROM register WHERE username = '$username'  and password ='$password' ");
        $selectDoc=mysqli_query($con, "SELECT * FROM doctor_registers WHERE username = '$username'  and password ='$password' ");
        if(mysqli_num_rows($select)>0) {
            setcookie($cookie_name, "Loggedin", time() + (86400 * 30), "/");
            setcookie("username", $username, time() + 86400 * 30, "/");
            header('location: personalAppointments.php ');
        }else if(mysqli_num_rows($selectDoc)>0){
            setcookie($cookie_name, "LoggedinDoc", time() + (86400 * 30), "/");
            setcookie("username", $username, time() + 86400 * 30, "/");
            header('location: docAppointments.php');
        }else{
            $_SESSION['varname'] = "False username or password";
        }
    }else{
        echo"den mpika";
    }  
}else{
    
}

?>






<!DOCTYPE html>
<html lang="el">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="css/main.css">
    <title>LOGIN | E-DOC</title>
</head>
<body>
    <nav class="navbar navbar-expand-md sticky-top navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="images/e-doc logo.png " alt="..." height="36">
            </a>
            <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse " id="navbarSupportedContent">
                <ul class="navbar-nav  ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="login.php">ΣΥΝΔΕΣΗ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="register.php">ΕΓΓΡΑΦΗ</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php 
   
    
                    if(isset($_SESSION['varname']))
                    {
                        ?>
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong></strong> <?php echo  $_SESSION['varname']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php
                        unset($_SESSION['varname']);
                    }
    ?>

    <div class="container center">
        <div class="mb-3">

            <h3 class="text-center">Συνδεθείτε στον λογαριασμό σας</h3>
        </div>
        <form method="POST">
            <!-- Username input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="usernameField">ΟΝΟΜΑ ΧΡΗΣΤΗ</label>
                <input type="username" name="username" id="usernameField" class="form-control form-rounded"/>
                <span id="messageUsername"></span>
            </div>

            <!-- Password input -->
            <div class="form-outline mb-4 col-6 col-md-4 text-center mx-auto">
                <label class="form-label"  for="passwordField">ΚΩΔΙΚΟΣ</label>
                <input type="password" name="password" id="passwordField" class="form-control form-rounded"/>
            </div>


            <!-- Submit button -->
            <div class="text-center">
                <button type="submit" value="Submit" name="submit" class="btn btn-primary btn-block mb-4 ">ΣΥΝΔΕΣΗ</button>
            </div>
            <!-- Register buttons -->
            <div class="text-center">
                <p>Δεν έχετε λογαριασμό;<br> <a href="register.php">ΕΓΓΡΑΦΗ ΕΔΩ</a></p>
                <button type="button" class="btn btn-link btn-floating mx-1">
                    <i class="fab fa-facebook-f"></i>
                </button>

                <button type="button" class="btn btn-link btn-floating mx-1">
                    <i class="fab fa-google"></i>
                </button>

                <button type="button" class="btn btn-link btn-floating mx-1">
                    <i class="fab fa-twitter"></i>
                </button>

                <button type="button" class="btn btn-link btn-floating mx-1">
                    <i class="fab fa-github"></i>
                </button>
            </div>
        </form>
    </div>
    <footer id="sticky-footer" class="footer">
        <div class="container text-center">
          <small><a href="contact.php" class="text-white">ΕΠΙΚΟΙΝΩΝΗΣΤΕ ΜΑΖΙ ΜΑΣ</a></small>
        </div>
      </footer>





      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>