<?php
$path = "uploads";
$files = [];
$total = 0;
if(file_exists($path)){
$raw_files = scandir($path);
$raw_files = array_diff(scandir($path), array('.', '..'));
foreach($raw_files as $file){
	if(!is_dir($file)){
		$files[$file] = filemtime($path. "/". $file);
	}

}
arsort($files);
$files = array_keys($files);
$total = count($files);
}


date_default_timezone_set("Europe/London");

?>

<!DOCTYPE html>
<html>
	<body>
		<h1>imgbord.com</h1>
		<br>

		<a href="./account.php">Account</a>
		<a href="./login.php">Login</a>
		<a href="./register.php">Register</a>
		<a href="./gallery.php">Gallery</a>



		<?php 
			if($_GET['error']){
				echo "<h2>";
				$err = $_GET['error'];
				if($err == "captchafailed"){
					echo "Captcha failed. Please try again.";
				}
				else if($err == "nofile"){
					echo "No file provided. Please try again.";
				}
				else if($err == "invalidfile"){
					echo "Invalid Image. Please try again.";
				}
				else if($err == "filetoobig"){
					echo "The file is too big. Please try again.";
				}
				else if($err == "invalidformat"){
					echo "This file format is not supported. Please try again.";
				}
				else{
					echo "Could not complete upload.";
				}

				echo "</h2>";
			}
		?>
		<form action="upload_global.php?ref=index.php" method="post" enctype="multipart/form-data">
		Select image to upload:
		<input type="file" name="fileToUpload" id="fileToUpload"/>

		<div>

			<h2>Type the text in the image to prove you are not a robot</h2>
			<div style='margin:15px'>
				<img src="captcha.php">
			</div>
			<input type="text" name="input"/>
		</div>

		    

		<input type="submit" value="Upload Image" name="submit"/>
		</form>

		<?php echo "<h2>Image Count: ".$total. "</h2>"; ?>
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
