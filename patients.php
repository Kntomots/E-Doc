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
    header("Location: personalAppointments.php");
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
    <title>ΑΣΘΕΝΕΙΣ | E-DOC</title>
</head>

<body>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "e_doc";
$arr=array();

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
mysqli_set_charset($conn, "utf8");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT DISTINCT fullName FROM register,appointments WHERE username=patient_username and doctor_username='".$_COOKIE['username']."'";
$result = $conn->query($sql);


$conn->close();
?>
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
            </div>
            <div class="collapse navbar-collapse order-md-2 " id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            ΠΡΟΦΙΛ
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item" href="docSettings.php">ΡΥΘΜΙΣΕΙΣ</a></li>
                            <li><a class="dropdown-item" href="patients.php?loggout=true">ΑΠΟΣΥΝΔΕΣΗ</a></li>
                        </ul>
                    </li>
                </ul>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container p-4">
        <div class="d-flex justify-content-center ms-auto p-4 ">
            <div class="">
                <button type="button" class="btn search-dark">
                    <i class="fa fa-search"></i>
                </button>
            </div>
            <div class="">
                <input class="form-control form-rounded" type="search" placeholder="Αναζήτηση Ασθενή" aria-label="Search">
            </div>
        </div>  


        <div class="container p-3 mb-2 col-md-8 patient-card ">
            <div class="text-center">
                <?php   // LOOP TILL END OF DATA
                    while($rows=$result->fetch_assoc())
                    {
                ?>
                    <button type="button" class="btn btn-primary btn-block m-2 patient-btn"><?php echo$rows['fullName'];?></button>
                    <br>
                <?php
                    }
                ?>
            </div>
        </div>
    </div>
    <br>
    <footer id="sticky-footer" class="footer">
        <div class="container text-center">
          <small><a href="contact.php" class="text-white">ΕΠΙΚΟΙΝΩΝΗΣΤΕ ΜΑΖΙ ΜΑΣ</a></small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>