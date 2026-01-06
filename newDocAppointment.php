<?php 
ini_set('session.cookie_domain', (strpos($_SERVER['HTTP_HOST'],'.') !== false) ? $_SERVER['HTTP_HOST'] : '');
session_start();


function loggout(){
    setcookie("userLogin", "", time() - 3600, "/");
    setcookie("username", "", time() - 3600, "/");
    header("location: login.php"); 
}
if(isset($_GET['loggout'])){
    loggout();    
}

//checking if the user is not logged in or the user is a doctor then redirects to index.php
if(empty($_COOKIE['userLogin']) || $_COOKIE['userLogin'] == ''){
    header("Location: index.php");
}else if($_COOKIE['userLogin'] == "Loggedin"){
    header("Location: newAppointment.php");
}

$con = mysqli_connect("localhost","root","","e_doc");
mysqli_set_charset($con, "utf8");

if(isset($_POST['save_select']))
{
    if(empty($_POST['patient_username']) || empty($_POST['date'])){
        $_SESSION['status'] ="ΚΕΝΗ ΗΜΕΡΟΜΗΝΙΑ Ή ΌΝΟΜΑ ΧΡΉΣΤΗ";
    }else{
        $patient_username = $_POST['patient_username'];
        $date=$_POST['date'];  
        $sql1="SELECT * FROM appointments WHERE date='$date' and doctor_username='".$_COOKIE['username']."'";
        $result1 = $con->query($sql1);
        if ($result1){
            $row = mysqli_num_rows($result1); 
            if ($row>=3){
                $_SESSION['status'] ="Η ΣΥΓΚΕΚΡΙΜΕΝΗ ΗΜΕΡΑ ΕΙΝΑΙ ΓΕΜΑΤΗ";;
            }else{
                $query = "INSERT INTO appointments (patient_username,doctor_username,date,description) VALUES ('$patient_username','".$_COOKIE['username']."','$date','')";
                $query_run = mysqli_query($con, $query);
                if($query_run)
                {
                    $_SESSION['status'] = " ΤΟ ΡΑΝΤΕΒΟΥ ΣΑΣ ΕΧΕΙ ΚΑΤΑΧΩΡΗΘΕΙ ΜΕ ΕΠΙΤΥΧΙΑ!! ";
                }else{
                    $_SESSION['status'] = " ΣΦΑΛΜΑ ΚΑΤΑ ΤΗΝ ΕΓΓΡΑΦΗ ";
                }
                
            }
        }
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/main.css">
    <script src="js/formValidation.js"></script>
    <title>Νέο Ραντεβού | E-DOC</title>
</head>

<body>
    <nav class="navbar navbar-expand-md sticky-top navbar-dark navbar-custom">
        <div class="container-fluid">
            <img clas="navbar-brand" src="images/e-doc logo.png " alt="..." height="36">

            <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="docAppointments.php">ΡΑΝΤΕΒΟΥ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="patients.php">ΑΣΘΕΝΕΙΣ</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            ΠΡΟΦΙΛ
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item" href="docSettings.php">ΡΥΘΜΙΣΕΙΣ</a></li>
                            <li><a class="dropdown-item" href="newDocAppointment.php?loggout=true">ΑΠΟΣΥΝΔΕΣΗ</a></li>
                        </ul>
                    </li>
                </ul>
                </ul>
            </div>
        </div>
    </nav>
    <?php 
        if(isset($_SESSION['status']))
        {
            ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong></strong> <?php echo $_SESSION['status']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php
                unset($_SESSION['status']);
        }
    ?>


    <div class="container center">
        <div class="mb-3">
            <h3 class="text-center">ΚΑΤΑΧΩΡΗΣΗ ΝΕΟΥ ΡΑΝΤΕΒΟΥ</h3>
        </div>
        <form method="POST">
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label for="name">ΟΝΟΜΑ ΧΡΗΣΤΗ ΑΣΘΕΝΗ</label>
                <input id="usernameField" name="patient_username" class="form-control form-rounded" type="text" onkeyup="checkUsername()" />
                <span id="messageUsername"></span>
            </div>
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label for="startDate">ΗΜΕΡΟΜΗΝΙΑ</label>
                <input id="startDate" name="date" class="form-control form-rounded" type="date" />
            </div>
            <div class="text-center">
                <button type="submit" name="save_select" value="Submit" class="btn btn-primary btn-block mb-4 ">ΚΑΤΑΧΩΡΗΣΗ</button>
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