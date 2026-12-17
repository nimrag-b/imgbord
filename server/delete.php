<?php
$target_dir = "uploads/";

$target_file = $target_dir . "/" . htmlspecialchars($_POST["fname"]);

if(file_exists($target_file) && is_writable($target_file)){
	if(str_starts_with(realpath($target_file), realpath($target_dir))){
		unlink($target_file);
	}
}

header("Location: gallery.php");
?>
