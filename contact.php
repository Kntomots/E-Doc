<?php

session_start(); 

?>
<?php 
$conn = mysqli_connect('localhost','root','','e_doc');
mysqli_set_charset($conn, "utf8");

 
if(!$conn)
{
	die(mysqli_error());
}
 
if(isset($_POST['submit']))
{
    $successMsg = "2) ΧΩΡΙΣ ΜΗΝΥΜΑ.";
    if(isset($_POST['content']) && !empty($_POST['content'])){
    $content=$_POST['content'];
	$sql = "INSERT into contactus (username,problem) values ('".$_COOKIE['username']."','$content')";
	$rs = mysqli_query($conn, $sql);
	$affectedRows = mysqli_affected_rows($conn);
    if($affectedRows == 1)
	{
		$successMsg = "2) Η ΕΓΓΡΑΦΗ ΕΧΕΙ ΑΠΟΘΗΚΕΥΤΕΙ ΜΕ ΕΠΙΤΥΧΙΑ";
	}

    }
        
    

	
	

    $message = '1) ΔΕΝ ΕΧΕΙ ΥΠΟΒΛΗΘΕΙ ΚΑΠΟΙΟ ΑΡΧΕΙΟ.'; 

  if (isset($_FILES['uploadedFile']) && $_FILES['uploadedFile']['error'] === UPLOAD_ERR_OK)
  {
    // uploaded file details
    $fileTmpPath = $_FILES['uploadedFile']['tmp_name'];
    $fileName = $_FILES['uploadedFile']['name'];
    $fileSize = $_FILES['uploadedFile']['size'];
    $fileType = $_FILES['uploadedFile']['type'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));
    // removing extra spaces
    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
    // file extensions allowed
    $allowedfileExtensions = array('jpg', 'gif', 'png', 'zip', 'txt', 'xls', 'doc');

    if (in_array($fileExtension, $allowedfileExtensions))
    {
      // directory where file will be moved
      $uploadFileDir = 'C:\wamp64\www\ContactUs\/';
      $dest_path = $uploadFileDir . $newFileName;
      if(move_uploaded_file($fileTmpPath, $dest_path)) 
      {
        $message = '1) ΤΟ ΑΡΧΕΙΟ ΕΧΕΙ ΥΠΟΒΛΗΘΕΙ.';
      }
      else 
      {
        $message = '1) ΠΡΟΒΛΗΜΑ ΚΑΤΑ ΤΗΝ ΥΠΟΒΟΛΗ ΤΟΥ ΑΡΧΕΙΟΥ ΣΤΗΝ ΔΙΕΥΘΥΝΣΗ ΠΡΟΟΡΙΣΜΟΥ. ΒΕΒΑΙΩΣΟΥ ΟΤΙ Ο SERVER ΕΧΕΙ ΠΡΟΣΒΑΣΗ ΝΑ ΓΡΑΨΕΙ ΣΤΟ ΑΝΤΙΣΤΟΙΧΟ PATH.';
      }
    }
    else
    {
      $message = '1) ΔΕΝ ΕΙΝΑΙ ΑΠΟΔΕΧΤΗ Η ΥΠΟΒΟΛΗ ΤΟΥ ΑΝΤΙΣΤΟΙΧΟΥ ΑΡΧΕΙΟΥ. ΟΙ ΚΑΤΑΛΗΞΕΙΣ ΠΟΥ ΕΠΙΤΡΕΠΟΝΤΑΙ ΕΙΝΑΙ:' . implode(',', $allowedfileExtensions);
    }
  }
    $_SESSION['message'] = $message;
    $_SESSION['message1'] = $successMsg;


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
    <title>ΕΠΙΚΟΙΝΩΝΙΑ | E-DOC</title>
</head>

<body>


    <nav class="navbar navbar-expand-md sticky-top navbar-dark navbar-custom">
        <div class="container-fluid">
            <a href="index.php"><img clas="navbar-brand" src="images/e-doc logo.png " alt="..." height="36"></a>
            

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
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            ΠΡΟΦΙΛ
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item" href="docSettings.php">ΡΥΘΜΙΣΕΙΣ</a></li>
                            <li><a class="dropdown-item" href="login.php">ΑΠΟΣΥΝΔΕΣΗ</a></li>
                        </ul>
                    </li>
                </ul>
                </ul>
            </div>
        </div>
    </nav>

    <?php 
   if(isset($_SESSION['message']) && isset($_SESSION['message1']))
    {
       ?>
           <div class="alert alert-warning alert-dismissible fade show" role="alert">
           <strong></strong> <?php echo  $_SESSION['message'];?><br><?php echo  $_SESSION['message1']; ?>
           <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
           </div>
       <?php
       unset($_SESSION['message']);
    }
    ?>
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="mt-5">

            <h3 class="text-center">ΕΠΙΚΟΙΝΩΝΗΣΤΕ ΜΑΖΙ ΜΑΣ</h3>
        </div>
        <div class="mt-3">
            <p style="font-size:150%;" class="text-center">Αναφέρετε το πρόβλημα που αντιμετωπήσατε στην πλατφόρμα μας 
            </p>
        </div>
        <div class="textareaContact form-group w-50 text-center" >
            <label ><h6>Μήνυμα</h6></label>
            <textarea rows="10" name="content" style="height:10;" type="text" class="form-control text-center form-rounded " id="costact-field" placeholder="Πληκτρολογήστε εδώ..."></textarea>
        </div>
        <div class="text-center mt-5">
            <label><h6>Screenshots</h6></label>
            <br>    
            <input type="file" name="uploadedFile" />
        </div>
        <div class="text-center mt-5">
            <button type="submit" value="Submit" name="submit" class="btn btn-primary btn-block mb-4">ΑΠΟΣΤΟΛΗ</button>
        </div>

    </form>            
        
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