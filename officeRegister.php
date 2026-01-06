<?php
session_start();
$con = mysqli_connect("localhost","root","","e_doc");
mysqli_set_charset($con, "UTF-8");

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
        isset($_POST['repassword']) && isset($_POST['doctor_name']) &&
        isset($_POST['doctors_category']) && isset($_POST['phone']) && isset($_POST['afm'])&& isset($_POST['address'])&&isset($_POST['email']) ) {

        $username = $_POST['username'];
        $password = $_POST['password'];
        $repassword = $_POST['repassword'];
        $email = $_POST['email'];
        $doctor_name = $_POST['doctor_name'];
        $phone = $_POST['phone'];
        $afm=$_POST['afm'];
        $address=$_POST['address'];
        $doctors_category=$_POST['doctors_category'];
        $host = "localhost";
        $dbUsername = "root";
        $dbPassword = "";
        $dbName = "e_doc";
        $conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);
        $duplicate=mysqli_query($conn,"select * from doctor_registers where email='$email' ");
        $sameUsername=mysqli_query($conn,"select * from doctor_registers as dr,register as r where dr.username='$username' or r.username='$username' ");
        if (mysqli_num_rows($duplicate)>0 || mysqli_num_rows($sameUsername)>0 )
        {
            $_SESSION['varname'] = " username or email exist!! ";
            
        }else{

            if ($conn->connect_error) {
                die('Could not connect to the database.');
            }
            
            else {
                $Select = "SELECT email FROM doctor_registers WHERE email = ? LIMIT 1";
                $Insert = "INSERT INTO doctor_registers(username,password,email,doctor_name,doctors_category,phone,address,afm) values(?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($Select); 
                if ($stmt === FALSE) {
                    echo ("Mysql Error:------------ ");
                }
                
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $stmt->bind_result($resultEmail);
                $stmt->store_result();
                $stmt->fetch();
                $rnum = $stmt->num_rows;
                if ($rnum == 0) {
                    $stmt->close();
                    $stmt = $conn->prepare($Insert);
                    if ($stmt === FALSE) {
                        echo ("Mysql Error: ");
                    }
                    
                   $stmt->bind_param("sssssisi",$username, $password, $email, $doctor_name, $doctors_category,$phone,$address ,$afm);
                    if ($stmt->execute()) {
                        $_SESSION['varname']= "New record inserted sucessfully.";
                        setcookie($cookie_name, "LoggedinDoc", time() + (86400 * 30), "/");
                        setcookie("username", $username, time() + 86400 * 30, "/");
                        header('location: docAppointments.php');
                    }
                    else {
                        echo $stmt->error;
                    }
                }
                else {
                    echo "Someone already registers using this email.";
                    
                }
                $stmt->close();
                $conn->close();
            }



        }
        
    
    }
    else {
        echo "All field are required.";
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
    <script src="js/formValidation.js"></script>
    <title>REGISTER | E-DOC</title>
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

    <div class="container">
        <div class="mb-3">

            <h3 class="text-center">Δημιουργήστε έναν νέο λογαριασμό</h3>
        </div>
        <div class="mb-4 text-center">
            <h5>Θέλετε να κάνετε εγγραφή ως ιδιώτης;</h5>
            <h5>Εγγραφή <a href="register.php">ΕΔΩ</a></h5>
        </div>
        <form method="POST" action="" onsubmit="return checkAllDoctor(event);"  >
            
            <!-- Username input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="usernameField">ΟΝΟΜΑ ΧΡΗΣΤΗ</label>
                <input type="username" name="username" id="usernameField" class="form-control form-rounded" onkeyup='checkUsername()' required/>
                <span id="messageUsername"></span>
            </div>

            <!-- Password input -->
            <div class="form-outline mb-4 col-6 col-md-4 text-center mx-auto">
                <label class="form-label" for="passwordField">ΚΩΔΙΚΟΣ</label>
                <input type="password" name="password" id="passwordField" class="form-control form-rounded" onkeyup='checkPassword()' required/>
                <span id="message"></span>
            </div>

            <!-- Second password input -->
            <div class="form-outline mb-4 col-6 col-md-4 text-center mx-auto">
                <label class="form-label" for="secondPasswordField">ΕΠΑΛΗΘΕΥΣΗ ΚΩΔΙΚΟΥ</label>
                <input type="password" name="repassword" id="secondPasswordField" class="form-control form-rounded"
                    onkeyup='checkPassword2()' required/>
                <span id="message2"></span>
            </div>

            <!-- Email input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="emailField">E-MAIL</label>
                <input type="email" name="email" id="emailField" class="form-control form-rounded" onkeyup='checkEmail()' required/>
                <span id="messageEmail"></span>
            </div>

            <!-- Name input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="nameField">ΟΝΟΜΑ ΙΑΤΡΟΥ</label>
                <input type="name" name="doctor_name" id="nameField" class="form-control form-rounded" required />
            </div>

            <!-- Specialization input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="specializationField">ΕΙΔΙΚΟΤΗΤΑ ΙΑΤΡΟΥ</label>
                <select name="doctors_category"class="form-select form-rounded" id="specializationField" aria-label="Default select example" required>
                    <option selected>Διαλέξτε ειδικότητα</option>
                    <option value="ΠΑΘΟΛΟΓΟΣ">Παθολογικό</option>
                    <option value="ΟΔΟΝΤΙΑΤΡΟΣ">Οδοντιατρείο</option>
                    <option value="ΚΑΡΔΙΟΛΟΓΟΣ">Καρδιολογικό</option>
                    <option value="ΟΦΘΑΛΜΙΑΤΡΟΣ">Οφθαλμιατρείο</option>
                </select>
            </div>

            <!-- Phone input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="phoneField">ΤΗΛΕΦΩΝΟ ΕΠΙΚΟΙΝΩΝΙΑΣ</label>
                <input name="phone" type="phone" id="phoneField" class="form-control form-rounded" onkeyup="checkPhone()" required />
                <span id="messagePhone"></span>
            </div>

            <!-- Address input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="addressField">ΔΙΕΥΘΥΝΣΗ</label>
                <input name="address" type="address" id="addressField" class="form-control form-rounded" required/>
            </div>

            <!-- AFM input -->
            <div class="form-outline mb-4 text-center mb-4 col-6 col-md-4 mx-auto">
                <label class="form-label" for="afmField">ΑΦΜ</label>
                <input name="afm" type="afm" id="afmField" class="form-control form-rounded" onkeyup="checkAfm()" required/>
                <span id="messageAfm"></span>
            </div>

            <!-- Submit button -->
            <div class="text-center">
                <button name="submit" value="Submit" type="submit" class="btn btn-primary btn-block mb-4">ΕΓΓΡΑΦΗ</button>
                <span id="messageLog"></span>
            </div>
            <!-- Login buttons -->
            <div class="text-center">
                <p>Έχετε ήδη λογαριασμό;<br> <a href="login.php">ΣΥΝΔΕΣΗ ΕΔΩ</a></p>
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