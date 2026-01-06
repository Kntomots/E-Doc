<?php
session_start();
$con = mysqli_connect("localhost","root","","e_doc");
mysqli_set_charset($con, "utf8");

//checking if the user is not logged in and if not redirects to index.php
if(!empty($_COOKIE['userLogin'])){
    if( $_COOKIE['userLogin'] == "LoggedinDoc"){
        header('Location: docAppointments.php');
        die();
    }else if( $_COOKIE['userLogin'] == "Loggedin"){
        header('Location: personalAppointment.php');
        die();
    } 
}

if (isset($_POST['submit'])) {
    if (isset($_POST['username']) && isset($_POST['password']) &&
        isset($_POST['repassword']) && isset($_POST['email']) &&
        isset($_POST['fullName']) && isset($_POST['phone']) && isset($_POST['amka'])) {

        $username = $_POST['username'];
        $password = $_POST['password'];
        $repassword = $_POST['repassword'];
        $email = $_POST['email'];
        $fullName = $_POST['fullName'];
        $phone = $_POST['phone'];
        $amka=$_POST['amka'];
        $host = "localhost";
        $dbUsername = "root";
        $dbPassword = "";
        $dbName = "e_doc";
        $conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);
        $duplicate=mysqli_query($conn,"select * from register where email='$email' ");
        $sameUsername=mysqli_query($conn,"select * from doctor_registers as dr,register as r where r.username='$username' or dr.username='$username' ");
        $duplicateResult=mysqli_num_rows($duplicate);
        $sameUsernameResult=mysqli_num_rows($sameUsername);
        if ($duplicateResult>0 || $sameUsernameResult>0 )
        {
            $_SESSION['varname'] = " username or email exist!! ";
            
            
        }else{

            if ($conn->connect_error) {
                die('Could not connect to the database.');
            }
            else {
                $Select = "SELECT email FROM register WHERE email = ? LIMIT 1";
                $Insert = "INSERT INTO register(username, password, repassword, email, fullName, phone,amka) values(?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($Select);
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $stmt->bind_result($resultEmail);
                $stmt->store_result();
                $stmt->fetch();
                $rnum = $stmt->num_rows;
                if ($rnum == 0) {
                    $stmt->close();
                    $stmt = $conn->prepare($Insert);
                    $stmt->bind_param("sssssii",$username, $password, $repassword, $email, $fullName, $phone,$amka);
                    if ($stmt->execute()) {
                        
                        $_SESSION['varname']= "New record inserted sucessfully.";
                        setcookie($cookie_name, "Loggedin", time() + (86400 * 30), "/");
                        setcookie("username", $username, time() + 86400 * 30, "/");
                        header('location: personalAppointments.php ');
                    }
                    else {
                        echo $stmt->error;
                    }
                }
                else {
                    //echo "Someone already registers using this email.";
                    
                }
                $stmt->close();
                $conn->close();
            }
        
        }
        


    }else {
            echo "All fields are required.";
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

    <script src="js/formValidation.js"></script>
    <link rel="stylesheet" href="css/main.css">
    <title>REGISTER | E-DOC</title>

</head>

<body>

    
    <nav class="navbar navbar-expand-md sticky-top navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.html">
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

    <div class="container">
        <div class="mb-3">

            <h3 class="text-center">Δημιουργήστε έναν νέο λογαριασμό</h3>
        </div>
        <div class="mb-4 text-center">
            <h5>Θέλετε να κατωχυρώσετε το ιατρέιο σας;</h5>
            <h5>Εγγραφή <a href="officeRegister.php">ΕΔΩ</a></h5>
        </div>
        <form  method="POST" action="" onsubmit="return checkAll(event);"  id="submitBtn"   >

        

            <!-- Username input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="usernameField">ΟΝΟΜΑ ΧΡΗΣΤΗ</label>
                
                <input type="text" id="usernameField" class="form-control form-rounded" onkeyup='checkUsername();' name="username" required />
                <span id="messageUsername"></span>
            </div>

            <!-- Password input -->
            <div class="form-outline mb-4 col-6 col-md-4 text-center mx-auto">
                <label class="form-label" for="passwordField" >ΚΩΔΙΚΟΣ</label>
                <input type="password" id="passwordField" class="form-control form-rounded"
                    onkeyup='checkPassword();' name="password" required />
                <span id="message" value="echo $name1;" ></span>
            </div>

            <!-- Second password input -->
            <div class="form-outline mb-4 col-6 col-md-4 text-center mx-auto">
                <label class="form-label" for="secondPasswordField">ΕΠΑΛΗΘΕΥΣΗ ΚΩΔΙΚΟΥ</label>
                <input type="password" id="secondPasswordField" class="form-control form-rounded"
                    onkeyup='checkPassword2();' name="repassword" required />
                <span id="message2"></span>
            </div>


            <!-- Email input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="emailField">E-MAIL</label>
                <input type="email" id="emailField" class="form-control form-rounded" onkeyup='checkEmail();' name="email" required />
                <span id="messageEmail"></span>
            </div>

            <!-- Name input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="nameField">ΟΝΟΜΑΤΕΠΩΝΥΜΟ</label>
                <input type="name" id="nameField" class="form-control form-rounded" name="fullName" required/>
            </div>

            <!-- Phone input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="phoneField">ΤΗΛΕΦΩΝΟ ΕΠΙΚΟΙΝΩΝΙΑΣ</label>
                <input type="phone" id="phoneField" class="form-control form-rounded" onkeyup='checkPhone();' name="phone" required/>
                <span id="messagePhone"></span>
            </div>

            <!-- AMKA input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="amkaField" >ΑΜΚΑ</label>
                <input type="amka" id="amkaField" class="form-control form-rounded" onkeyup='checkAmka();' name="amka" required/>
                <span id="messageAmka"></span>
            </div>
            

            <!-- Submit button -->
            <div class="text-center">
            <button  type="submit"  value="Submit" name="submit" class="btn btn-primary btn-block mb-4">ΕΓΓΡΑΦΗ</button>
            <span id="messageLog"></span>
            </div>
            <!-- Login buttons -->
            <div class="text-center">
                <p>Έχετε ήδη λογαριασμό;<br> <a href="login.php">ΣΥΝΔΕΣΗ ΕΔΩ</a> </p>
            </div>
           
        </form>
       
        <br>
    </div>
    <footer id="sticky-footer" class="footer">
        <div class="container text-center">
            <small><a href="contact.php" class="text-white">ΕΠΙΚΟΙΝΩΝΗΣΤΕ ΜΑΖΙ ΜΑΣ</a></small>
        </div>
    </footer>
   
</body>

</html>