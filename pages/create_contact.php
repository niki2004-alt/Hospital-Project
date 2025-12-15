<?php
	 $name = $_POST['name'];
     $date_of_barth = $_POST['date_of_barth'];
     $phone_no = $_POST['phone_no'];
	 $email = $_POST['email'];
     $subject = $_POST['subject'];
	 $message = $_POST['message'];
	 $sql = "INSERT INTO contacts (name,date_of_barth,phone_no,email,subject,message)
	 VALUES ('$name','$date_of_barth','$phone_no','$email','$subject','$message')";
    
    require_once('db.php');
    $conn->query($sql);
 header("location: contact1.html");
?>