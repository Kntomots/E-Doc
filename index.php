<?php session_start();

//checking if the user is not logged in and if not redirects to index.php
if(!empty($_COOKIE['userLogin'])){
    if( $_COOKIE['userLogin'] == "LoggedinDoc"){
        header('Location: docAppointments.php');
        die();
    }else if( $_COOKIE['userLogin'] == "Loggedin"){
        header('Location: personalAppointments.php');
        die();
    } 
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/main.css">

    <title>ΑΡΧΙΚΗ | E-DOC</title>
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



    <div class="container">
        <div class="bg-light p-5 rounded-lg m-3">
            <h1 class="display-4">Καλώς ήρθατε στο E-DOC, το δικό σας προσωπικό ηλεκτρονικό ιατρείο</h1>
            <hr>
            <p class="lead">Το E-DOC είναι μια ηλεκτρονική πλατφόρμα με σκοπό τη διασύνδεση γιατρών και ασθενών για μια
                πιο εύκολη διαχείρηση των ιατρικών σας αναγκών.</p>
            <div class="d-grid gap-2 col-10 col-sm-8 col-md-6 col-lg-4 col-xl-3 col-xxl-2 mx-auto">
                <a class="btn btn-primary btn-lg" href="register.php" role="button"> ΕΓΓΡΑΦΗ ΣΤΗΝ ΠΛΑΤΦΟΡΜΑ</a>
            </div>
        </div>
    </div>


    <footer id="sticky-footer" class="footer">
        <div class="container text-center">
          <small><a href="contact.php" class="text-white">ΕΠΙΚΟΙΝΩΝΗΣΤΕ ΜΑΖΙ ΜΑΣ</a></small>
        </div>
      </footer>
</body>

</html>