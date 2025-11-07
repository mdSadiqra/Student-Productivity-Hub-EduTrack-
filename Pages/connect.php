<?php
 $Name = $_POST['Name'];
 $Email = $_POST['Email'];
 $Subject = $_POST['Subject'];
 $Message = $_POST['Message'];

//data base connection
 $conn = new mysqli('localhost','root','','edutrackcontactus');
 if ($conn->connect_error) {
 	// code...
 	die('Connection Failed : '.$conn->connect_error);
 }else{
 	$stmt = $conn->prepare("insert into contactus(Name,Email,Subject,Message) value(?,?,?,?)");
 	$stmt->bind_param("ssss",$Name,$Email,$Subject,$Message);
 	$stmt->execute();
 	echo "Form submited successfully......";
 	$stmt->close();
 	$conn->close();
 }

?>