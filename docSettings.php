<?php
ini_set('session.cookie_domain', (strpos($_SERVER['HTTP_HOST'],'.') !== false) ? $_SERVER['HTTP_HOST'] : '');
session_start();

?>

<?php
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
    header("Location: docAppointments.php");
}

$con = mysqli_connect("localhost","root","","e_doc");
mysqli_set_charset($con, "utf8");

if(isset($_POST['save_select']))
{
    $doctor_name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $afm = $_POST['afm'];
    
    if($doctor_name != ""){
        $query = "UPDATE doctor_registers SET doctor_name='$doctor_name'WHERE username='".$_COOKIE['username']."'";
        $query_run = mysqli_query($con, $query);
        if($query_run){
            $_SESSION['status'] = " αλλαξε!! ";
        }
        else{
            $_SESSION['status'] = "δεν αλλαξε.";
        }
    }

    if($specialization != ""){
        if($specialization == 1){
            $specialization = "Παθολογικό";
        }else if($specialization == 2){
            $specialization = "Οδοντιατρείο";
        }else if($specialization == 3){
            $specialization = "Καρδιολογικό";
        }else if($specialization == 4){
            $specialization = "Οφθαλμιατρείο";
        }
        $query = "UPDATE doctor_registers SET doctors_category='$specialization' WHERE username='".$_COOKIE['username']."'";
        $query_run = mysqli_query($con, $query);
        if($query_run){
            $_SESSION['status'] = " αλλαξε!! ";
        }
        else{
            $_SESSION['status'] = "δεν αλλαξε.";
        }
    }
    
    if($phone != ""){
        $query = "UPDATE doctor_registers SET phone='$phone'WHERE username='".$_COOKIE['username']."'";
        $query_run = mysqli_query($con, $query);
        if($query_run){
            $_SESSION['status'] = " αλλαξε!! ";
        }
        else{
            $_SESSION['status'] = "δεν αλλαξε.";
        }
    }

    if($address != ""){
        $query = "UPDATE doctor_registers SET address='$address'WHERE username='".$_COOKIE['username']."'";
        $query_run = mysqli_query($con, $query);
        if($query_run){
            $_SESSION['status'] = " αλλαξε!! ";
        }
        else{
            $_SESSION['status'] = "δεν αλλαξε.";
        }
    }
    
    if($afm != ""){
        $query = "UPDATE doctor_registers SET afm='$afm'WHERE username='".$_COOKIE['username']."'";
        $query_run = mysqli_query($con, $query);
        if($query_run){
            $_SESSION['status'] = " αλλαξε!! ";
        }
        else{
            $_SESSION['status'] = "δεν αλλαξε.";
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
    <link rel="stylesheet" href="css/main.css">
    <script src="js/formValidation.js"></script>
    <title>ΡΥΘΜΙΣΕΙΣ ΙΑΤΡΟΥ | E-DOC</title>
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
                            <li><a class="dropdown-item" href="docSettings.php?loggout=true">ΑΠΟΣΥΝΔΕΣΗ</a></li>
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
            <h2 class="text-center"><svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-gear" viewBox="0 0 16 16">
                <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"/>
                <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z"/>
              </svg> ΡΥΘΜΙΣΕΙΣ</h2>
        </div>
        <form method="POST">
            <!-- Settings -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="nameField">ΟΝΟΜΑ ΙΑΤΡΟΥ</label>
                <input type="name" name='name' id="nameField" class="form-control form-rounded"/>
            </div>

            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="majorField">ΕΙΔΙΚΟΤΗΤΑ ΙΑΤΡΕΙΟΥ</label>
                <select class="form-select form-rounded" name="specialization" id="specializationField" aria-label="Default select example">
                    <option selected>Διαλέξτε ειδικότητα</option>
                    <option value="1">Παθολογικό</option>
                    <option value="2">Οδοντιατρείο</option>
                    <option value="3">Καρδιολογικό</option>
                    <option value="4">Οφθαλμιατρείο</option>
                  </select>
            </div>

            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="phoneField">ΤΗΛΕΦΩΝΟ ΕΠΙΚΟΙΝΩΝΙΑΣ</label>
                <input type="phone" name="phone" id="phoneField" class="form-control form-rounded" onkeyup="checkPhone()"/>
                <span id="messagePhone"></span>
            </div>

            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="addressField">ΟΔΟΣ, ΑΡΙΘΜΟΣ</label>
                <input type="address" name="address" id="addressField" class="form-control form-rounded" />
            </div>

            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="afmField">ΑΦΜ</label>
                <input type="afm" name="afm" id="afmField" class="form-control form-rounded" onkeyup="checkAfm()"/>
                <span id="messageAfm"></span>
            </div>

            <!-- Refresh button -->
            <div class="text-center">
                <button type="submit" name='save_select' class="btn btn-primary btn-block mb-4 ">ΕΝΗΜΕΡΩΗΣΗ</button>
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