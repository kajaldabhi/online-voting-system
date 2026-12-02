 <?php
	session_start();
	include 'includes/conn.php';

    //Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

	if(isset($_POST['register'])){
		$firstname = $_POST['firstname'];
		$lastname = $_POST['lastname'];
		$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
		$filename = $_FILES['photo']['name'];
		$email=$_POST['email'];
        
		// Photo Upload Handling
		$photo = '';
		if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
			$target_dir = "uploads/";
			$photo = basename($_FILES["photo"]["name"]);
			$target_file = $target_dir . $photo;
			move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
		}

		// Insert voter data into the database
	    //	$sql = "INSERT INTO voters (firstname, lastname, email, password, photo) VALUES ('$firstname', '$lastname', '$email', '$password', '$photo')";
	
    //generate voters id
    $set = '123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $voter = substr(str_shuffle($set), 0, 15);

    $sql = "INSERT INTO voters (voters_id, password, firstname, lastname, photo,email) VALUES ('$voter', '$password', '$firstname', '$lastname', '$filename','$email')";

    if($conn->query($sql)){
			$_SESSION['success'] = 'Voter registered successfully';

//Load Composer's autoloader
require 'phpmailer\Exception.php';
require 'phpmailer\PHPMailer.php';
require 'phpmailer\SMTP.php';

            
//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

            try {
                //Server settings
                $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
                $mail->isSMTP();                                            //Send using SMTP
                $mail->Host       = 'smtp.gmail.com ';                     //Set the SMTP server to send through
                $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
                $mail->Username   = 'kajaldabhi575@gmail.com';                     //SMTP username
                $mail->Password   = 'scbw wctn dyuc ihax';                               //SMTP password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
                $mail->Port       = 465;                                  //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
           
                // Email Details
            $mail->setFrom('kajaldabhi575@gmail.com', 'Voting System');  // Change sender details
            $mail->addAddress($email, $firstname . ' ' . $lastname); // Send to registered voter

             // Email Content
             $mail->isHTML(true);
             $mail->Subject = 'Your Voter Registration Details';
             $mail->Body    = "
                 <h3>Dear $firstname $lastname,</h3>
                 <p>Thank you for registering as a voter.</p>
                 <p>Your <strong>Voter ID</strong> is: <strong>$voter</strong></p>
                 <p>You can now log in using your email and password.</p>
                 <br>
                 <p>Regards,</p>
                 <p><strong>Voting System Team</strong></p>
             ";
 
             $mail->send();
             echo "Email has been sent to $email";
           
           
            } catch (Exception $e) {
                echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }

            header('location: login.php');
            exit();

		} else {
			$_SESSION['error'] = 'Something went wrong while registering voter';
		}
	}
	else{
		$_SESSION['error'] = 'Fill out the registration form first';
	}

?>

<?php
/*
	session_start();
	include 'includes/conn.php';

	if(isset($_POST['register'])){
		$firstname = $_POST['firstname'];
		$lastname = $_POST['lastname'];
		$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
		$filename = $_FILES['photo']['name'];
		$email=$_POST['email'];
        
		// Photo Upload Handling
		$photo = '';
		if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
			$target_dir = "uploads/";
			$photo = basename($_FILES["photo"]["name"]);
			$target_file = $target_dir . $photo;
			move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
		}

		// Insert voter data into the database
	    //	$sql = "INSERT INTO voters (firstname, lastname, email, password, photo) VALUES ('$firstname', '$lastname', '$email', '$password', '$photo')";
	
    //generate voters id
    $set = '123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $voter = substr(str_shuffle($set), 0, 15);

    $sql = "INSERT INTO voters (voters_id, password, firstname, lastname, photo,email) VALUES ('$voter', '$password', '$firstname', '$lastname', '$filename','$email')";

    if($conn->query($sql)){
			$_SESSION['success'] = 'Voter registered successfully';
            header('location: login.php');


		} else {
			$_SESSION['error'] = 'Something went wrong while registering voter';
		}
	}
	else{
		$_SESSION['error'] = 'Fill out the registration form first';
	}
*/
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter Registration</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2 class="text-center">Voter Registration</h2>
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <form class="form-horizontal" method="POST" action="register.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="firstname" class="col-sm-3 control-label">Firstname</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="firstname" name="firstname" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="lastname" class="col-sm-3 control-label">Lastname</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="lastname" name="lastname" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="col-sm-3 control-label">Password</label>
                        <div class="col-sm-9">
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="photo" class="col-sm-3 control-label">Photo</label>
                        <div class="col-sm-9">
                            <input type="file" id="photo" name="photo">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email" class="col-sm-3 control-label">Email</label>
                        <div class="col-sm-9">
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-9">
                            <button type="submit" class="btn btn-primary" name="register"><i class="fa fa-save"></i> Register</button>
                        </div>
                    </div>
                    </form>
                </form>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>



