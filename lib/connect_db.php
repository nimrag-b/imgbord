<?php
$servername = "localhost";
$username = "imgbord_admin";
$password = "AuntiesWoodenLeg69";
$dbname = "users";

$con = new mysqli($servername, $username, $password, $dbname);
if($con->connect_error){
	die("Connection failed: ". $con->connect_error);
}
?>
