<?php

session_start();
if (!isset($_SESSION['username'])) {
    echo "User not logged in";
    exit();
}
$username = $_SESSION['username'];

$target_dir = "uploads/". $username . "/";

if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

$uploadOk = 1;



if(isset($_POST["submit"])) {
  if ($_FILES["fileToUpload"]["error"] !== UPLOAD_ERR_OK) {
      echo "Sorry, no file was uploaded, or the file is too large.";
      exit;
    }
  $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
  if($check !== false) {
      //echo "File is an image - " . $check["mime"] . ".";
      $uploadOk = 1;
    } else {
        echo "File is not an image.";
        $uploadOk = 0;
      }
}

$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Check file size
	if ($_FILES["fileToUpload"]["size"] > 5000000) {
	  echo "Sorry, your file is too large.";
	  $uploadOk = 0;
	}

// Allow certain file formats
 if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
 && $imageFileType != "gif" ) {
   echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
     $uploadOk = 0;
 }

if ($uploadOk == 0){
	echo "there was an error uploading.";

}
else{
	if(move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)){
		//echo "the file ". htmlspecialchars(basename($_FILES["fileToUpload"]["name"])). " has been uploaded.";
		//header("Location: displayimg.php?src=uploads/".htmlspecialchars(basename($_FILES["fileToUpload"]["name"])));
		header("Location: gallery.php");
	}
	else{
		 
		echo "file err: there was an error uploading.";
	}
}

?>
