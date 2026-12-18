<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];


$path = "uploads/" . $username;
$files = [];
$total = 0;
if(file_exists($path)){
$raw_files = scandir($path);
$raw_files = array_diff(scandir($path), array('.', '..'));
foreach($raw_files as $file){
	$files[$file] = filemtime($path. "/". $file);
}
arsort($files);
$files = array_keys($files);
$total = count($files);
}


date_default_timezone_set("Europe/London");

?>
<!DOCTYPE html>

<html>
<head>
<title>Gallery</title>
</head>
<body>
<h1>imgbord.com</h1>

<form action="upload.php" method="post" enctype="multipart/form-data">
		Select image to upload:
		<input type="file" name="fileToUpload" id="fileToUpload">
		<input type="submit" value="Upload Image" name="submit">
</form>

<?php echo "<h2>Image Count: ".$total. "</h2>"; ?>
<a href="/">Home</a>
<a href="./account.php">Account</a>
<ul>
<?php
foreach($files as $img){
	?>
	<li>
	<h3> <?php echo $img; ?> </h3> 
	<h4>( <?php echo date(DATE_RFC2822, filemtime($path. "/". $img)); ?> )</h4> 
	<img loading="lazy" src= <?php echo $path. "/". $img; ?> >
	
	<form action="delete.php" method="post">
	<button name="fname" value= <?php echo $img; ?> >Delete</button>  	
	</form>


	</li>
	<?php
}
?>
</ul>

	<footer>
	<?php include '../lib/footer.php'; ?>
	</footer>
</body>
</html>
