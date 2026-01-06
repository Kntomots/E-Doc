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

$sql = "SELECT doctor_username,date,description,fullName FROM appointments,register where patient_username=username and date< CURDATE() and doctor_username='".$_COOKIE['username']."'";
$resultHistory = $conn->query($sql);

$sql1 = "SELECT doctor_username,date,fullName FROM appointments,register where patient_username=username and date=CURDATE() and doctor_username='".$_COOKIE['username']."'";
$resultToday = $conn->query($sql1);

$sql2 = "SELECT doctor_username,date,fullName FROM appointments,register where patient_username=username and date>CURDATE() and doctor_username='".$_COOKIE['username']."'";
$resultFuture = $conn->query($sql2);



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
    <link rel="stylesheet" href="css/filterAppointments.css">
    <script src="js/appointmentSelector.js"></script>
    <title>ΡΑΝΤΕΒΟΥ ΙΑΤΡΟΥ | E-DOC</title>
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
                            <li><a class="dropdown-item" href="docAppointments.php?loggout=true">ΑΠΟΣΥΝΔΕΣΗ</a></li>
                        </ul>
                    </li>
                </ul>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container w-auto btn-group-vertical text-start mt-5 p-3 side-menu-bg" data-toggle="buttons">
        <button type="button" id="newApp" class="btn-primary form-rounded p-3" onclick="location.href='newDocAppointment.php'"><h3>ΝΕΟ ΡΑΝΤΕΒΟΥ</h3>
        </button>
        <button type="button" id="0" class="btn-primary app-btn mt-3 p-2" onclick="setColor('0')">ΡΑΝΤΕΒΟΥ
            ΣΗΜΕΡΑ</button>
        <button type="button" id="1" class="btn-secondary app-btn mt-3 p-2" onclick="setColor('1')">ΕΠΕΡΧΟΜΕΝΑ
            ΡΑΝΤΕΒΟΥ</button>
        <button type="button" id="2" class="btn-secondary app-btn mt-3 p-2" onclick="setColor('2')">ΙΣΤΟΡΙΚΟ
            ΡΑΝΤΕΒΟΥ</button>
    </div>


    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4 col-xl-3 0card filterDiv show">
                 <?php   // LOOP TILL END OF DATA
                    while($rows=$resultToday->fetch_assoc())
                    {
                ?>
                    <div class="card primary-color order-card custom-card mt-2 mb-2 past-appointment">
                        <div class="card-body">
                            <h5 class="m-b-20"><?php echo$rows['date'];?></h5>
                            <h4 class="text-right"><span><?php echo$rows['fullName'];?></span></h4>
                        </div>
                    </div>

                <?php
                    }
                ?>
            </div>


            <div class="col-md-4 col-xl-3 1card filterDiv">
                    <?php   // LOOP TILL END OF DATA
                        while($rows1=$resultFuture->fetch_assoc())
                        {
                    ?>
                    <div class="card primary-color order-card custom-card mt-2 mb-2 past-appointment">
                        <div class="card-body">
                            <h5 class="m-b-20"><?php echo$rows1['date'];?></h5>
                            <h4 class="text-right"><span><?php echo$rows1['fullName'];?></span></h4>
                        </div>
                    </div>
                    <?php
                        }
                    ?>
            </div>

            <div class="col-md-4 col-xl-3 2card filterDiv">
                <?php   // LOOP TILL END OF DATA
                    while($rows=$resultHistory->fetch_assoc())
                    {
                ?>
                <div class="card primary-color order-card custom-card mt-2 mb-2 past-appointment">
                    <div class="card-body">
                        <h5 class="m-b-20"><?php echo$rows['date'];?></h5>
                        <h4 class="text-right"><span><?php echo$rows['fullName'];?></span></h4>
                        <p class="m-b-0">  <?php echo$rows['description'];?></p>

                       
                    </div>
                </div>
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

</html>