<?php
$path = "uploads";
$files = [];
$raw_files = scandir($path);
$raw_files = array_diff(scandir($path), array('.', '..'));
foreach($raw_files as $file){
	$files[$file] = filemtime($path. "/". $file);
}
arsort($files);
$files = array_keys($files);
$total = count($files);

date_default_timezone_set("Europe/London");

?>
<!DOCTYPE html>

<html>
<head>
<title>Gallery</title>
</head>
<body>
<h1>imgbord.com</h1>
<?php echo "<h2>Image Count: ".$total. "</h2>"; ?>
<a href=/>Home</a>
<ul>
<?php
foreach($files as $img){
	echo "<li>";
	echo "<h3>". $img. "</h3> <h4>(". date(DATE_RFC2822, filemtime($path. "/". $img)). ")</h4> <img src=uploads/". $img. "> ";
	?>
	<form action="delete.php" method="post">
	<button name="fname" value= <?php echo $img; ?> >Delete</button>  	
		    </form>
	<?php

	echo "</li>";
}
?>
</ul>

	<footer>
	<?php include '../lib/footer.php'; ?>
	</footer>
</body>
</html>
