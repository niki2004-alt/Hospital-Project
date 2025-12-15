<?php
include_once 'db.php';
if(isset($_POST['save']))
{	 
	$name = $_POST["name"];
	$date_of_barth = $_POST["date_of_barth"];
	$phone_no = $_POST["phone_no"];
	$subject = $_POST["subject"];
	$message = $_POST["message"];
	$sql = "INSERT INTO users (name,date_of_barth,phone_no,subject,message)
	VALUES ('$name','$date_of_barth','$phone_no','$subject','$message')";
echo $sql;
exit();
     
	 if (mysqli_query($conn, $sql)) {
		echo "New record created successfully !";
	 } else {
		echo "Error: " . $sql . "

" . mysqli_error($conn);
	 }
	 mysqli_close($conn);
}
include_once 'contact1.html';
?>