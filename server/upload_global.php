<?php

session_start();

$original_page = $_GET['ref'];

if (isset($_POST['input']) && strlen($_POST['input']) > 0){
    // If the captcha is valid
    if ($_POST['input'] != $_SESSION['captcha']){

        header("Location: ". $original_page ."?error=captchafailed");
        exit();
    }

}


$target_dir = "uploads/";

if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

$uploadOk = 1;



if(isset($_POST["submit"])) {
  if ($_FILES["fileToUpload"]["error"] !== UPLOAD_ERR_OK) {
        header("Location: ". $original_page ."?error=nofile");
        exit();
    }
  $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
  if($check !== false) {
      //echo "File is an image - " . $check["mime"] . ".";
      $uploadOk = 1;
    } else {
        header("Location: ". $original_page ."?error=invalidfile");
        exit();
        $uploadOk = 0;
      }
}

$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// Check file size
	if ($_FILES["fileToUpload"]["size"] > 5000000) {
    header("Location: ". $original_page ."?error=filetoobig");
    exit();
	  $uploadOk = 0;
	}

// Allow certain file formats
 if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
 && $imageFileType != "gif" ) {
   
    header("Location: ". $original_page ."?error=invalidformat");
    exit();
     $uploadOk = 0;
 }

if ($uploadOk == 0){
	//echo "there was an error uploading.";
    header("Location: ". $original_page ."?error=unknown");
    exit();
}
else{
	if(move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)){
		//echo "the file ". htmlspecialchars(basename($_FILES["fileToUpload"]["name"])). " has been uploaded.";
		//header("Location: displayimg.php?src=uploads/".htmlspecialchars(basename($_FILES["fileToUpload"]["name"])));
		header("Location: ". $original_page ."?captcha=success");
        exit();
	}
	else{
		 
		//echo "file err: there was an error uploading.";
        header("Location: ". $original_page ."?error=uploaderror");
        exit();
	}
}

?>
