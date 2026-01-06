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

if(isset($_COOKIE['userLogin'])){
    //echo $_COOKIE['userLogin'];
    //echo $_COOKIE['username'];

}
//checking if the user is not logged in or the user is a doctor then redirects to index.php
if(empty($_COOKIE['userLogin']) || $_COOKIE['userLogin'] == ''){
    header("Location: index.php");
}else if($_COOKIE['userLogin'] == "LoggedinDoc"){
    header("Location: docAppointments.php");
}


$con = mysqli_connect("localhost","root","","e_doc");
mysqli_set_charset($con, "utf8");


if(isset($_POST['save_select'])){
    if(empty($_POST['doctor']) || empty($_POST['daate'])){
        $_SESSION['status'] ="ΚΕΝΗ ΗΜΕΡΟΜΗΝΙΑ Ή ΚΑΤΗΓΟΡΙΑ ΓΙΑΤΡΟΥ";
    }else{
        $_SESSION['status'] ="ΔΕΝ ΥΠΑΡΧΕΙ ΔΙΑΘΕΣΙΜΟΣ ΓΙΑΤΡΟΣ";
    }
    $doctor = $_POST['doctor'];
    $description="";
    $flag=true;
    $daate=$_POST['daate'];  
    $sql = "SELECT username,doctor_name FROM doctor_registers WHERE doctors_category='$doctor'";
    $result = $con->query($sql);
    
    // LOOP TILL END OF DATA
    while($rows=$result->fetch_assoc())
    {
        $sql1="SELECT * FROM appointments WHERE date='$daate' and doctor_username='".$rows['username']."'";
        $result1 = $con->query($sql1);
        if ($result1){
            $row = mysqli_num_rows($result1); 
            if ($row>=3){
                  continue;
              }else{
                   $sql2="INSERT INTO appointments (patient_username,doctor_username,date,description) VALUES ('".$_COOKIE['username']."','".$rows['username']."','$daate','$description')";
                    if (mysqli_query($con, $sql2)) {
                        $_SESSION['status'] ="ΤΟ ΡΑΝΤΕΒΟΥ ΣΑΣ ΕΧΕΙ ΚΑΤΑΧΩΡΗΘΕΙ ΜΕ ΤΟΝ ΓΙΑΤΡΟ: '".$rows['doctor_name']."'";
                        $flag=false;
                    }else{
                        $_SESSION['status'] ="ΔΕΝ ΥΠΑΡΧΕΙ ΔΙΑΘΕΣΙΜΟΣ ΓΙΑΤΡΟΣ";
                        echo "Error: " . $sql2 . "<br>" . $con->error;
                    }
                }
             
        }
        if($flag==false){
            break;
        }
        
    }

        //$sql1="SELECT date FROM appointments WHERE date ='$daate' and doctor_username='".$rows['username']."'";
        /*
        if(mysqli_num_rows($sql1)<=3){
            $sql2="INSERT INTO appointments (patient_username,doctor_username,date,description) VALUES ('".$_COOKIE['username']."','".$rows['username']."','$daate'";
            if ($con->query($sql2) === TRUE) {
                    $_SESSION['status'] ="ΤΟ ΡΑΝΤΕΒΟΥ ΣΑΣ ΕΧΕΙ ΚΑΤΑΧΩΡΗΘΕΙ ΜΕ ΤΟΝ ΓΙΑΤΡΟ: '".$rows['doctor_name']."'";
                    break;
                } else {
                $_SESSION['status'] ="ΔΕΝ ΥΠΑΡΧΕΙ ΔΙΑΘΕΣΙΜΟΣ ΓΙΑΤΡΟΣ";
                echo "Error: " . $sql2 . "<br>" . $con->error;
                }
            
        }
        */

}
        

?>


<!DOCTYPE html>
<html lang="el">

<head>
    
    <meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/main.css">
    <script src="js/formValidation.js?v=1"></script>
    <title>Νέο Ραντεβού | E-DOC</title>
    
</head>

<body>
    
        
            
        
    
    <nav class="navbar navbar-expand-md sticky-top navbar-dark navbar-custom">
        <div class="container-fluid">
            <img clas="navbar-brand" src="images/e-doc logo.png " alt="..." height="36">

            
            <div class="d-flex order-md-1 ms-auto pe-2 menu-half" id="navbarSupportedContent">
                <div class="menu-half">
                    <button type="button" class="btn btn-search">
                        <i class="fa fa-search"></i>
                    </button>
                </div>
                <div class="menu-half">
                    <input class="form-control form-rounded" type="search" placeholder="Αναζήτηση Ιατρείου" aria-label="Search">
                </div>
            </div>  

            <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation"> 
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="personalAppointments.php">ΡΑΝΤΕΒΟΥ</a>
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
                            <li><a class="dropdown-item" href="userSettings.php">ΡΥΘΜΙΣΕΙΣ</a></li>
                            <li><a class="dropdown-item" href="newAppointment.php?loggout=true">ΑΠΟΣΥΝΔΕΣΗ</a></li>
                            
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
            <h3 class="text-center">ΑΝΑΖΗΤΗΣΗ ΡΑΝΤΕΒΟΥ</h3>
        </div>
        <form  method="POST">
            <div id="myDIV">
                <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="usernameField">ΙΑΤΡΕΙΟ</label>
                    <select name="doctor"class="form-select form-rounded" id="specializationField" aria-label="Default select example">
                        <option selected>Διαλέξτε ιατρείο</option>
                        <option value="ΠΑΘΟΛΟΓΟΣ">Παθολογικό</option>
                        <option value="ΟΔΟΝΤΙΑΤΡΟΣ">Οδοντιατρείο</option>
                        <option value="ΚΑΡΔΙΟΛΟΓΟΣ">Καρδιολογικό</option>
                        <option value="ΟΦΘΑΛΜΙΑΤΡΟΣ">Οφθαλμιατρείο</option>
                    </select>
                 </div>
                <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                    <label for="startDate">ΗΜΕΡΟΜΗΝΙΑ</label>
                    <input name="daate" id="startDate" class="form-control form-rounded" type="date" />
                </div>
                <div class="text-center">
                    <button type="submit"  name="save_select"  class="btn btn-primary btn-block mb-4 ">ΑΝΑΖΗΤΗΣΗ</button>
                </div>  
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