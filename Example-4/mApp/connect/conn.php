<?php
	$hostname = "localhost";
	$username = "root"; 
	$password = "12345678"; 
	$database = "mappdb";

	$conn =  new mysqli($hostname, $username, $password, $database) or trigger_error(mysql_error(),E_USER_ERROR);

	mysqli_query($conn, "SET NAMES 'utf8' ");

	if ($conn->connect_error) {
	  die("Connection failed: " . $conn->connect_error);
	}
?>