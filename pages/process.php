<?php
$servername='localhost';
$username='root';
$password='';
$dbname = "hospital";
try {
    $name = $_POST['name'];
     $date_of_barth = $_POST['date_of_barth'];
     $phone_no = $_POST['phone'];
	 $email = $_POST['email'];
     $subject = $_POST['subject'];
	 $message = $_POST['message'];

    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    /* set the PDO error mode to exception */
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "INSERT INTO users (name,date_of_barth,phone_no,email,subject,message)
	 VALUES ('$name','$date_of_barth','$phone_no','$email','$subject','$message')";
    $conn->exec($sql);
    echo "New record created successfully";
    }
catch(PDOException $e)
    {

    	echo $sql . "<br>" . $e->getMessage();
    }

$conn = null;
?>