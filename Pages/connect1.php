<?php
 $Name = $_POST['Name'];
 $Email = $_POST['Email'];
 $Number = $_POST['Number'];
 $Choice = $_POST['Choice'];
 $Message = $_POST['Message'];

//data base connection
 $conn = new mysqli('localhost','root','','edutrackcontactus');
 if ($conn->connect_error) {
 	// code...
 	die('Connection Failed : '.$conn->connect_error);
 }else{
 	$stmt = $conn->prepare("insert into quote(Name,Email,Number,Choice,Message) value(?,?,?,?,?)");
 	$stmt->bind_param("ssiss",$Name,$Email,$Number,$Choice,$Message);
 	$stmt->execute();
 	echo "Form submited successfully......";
 	$stmt->close();
 	$conn->close();
 }

?>