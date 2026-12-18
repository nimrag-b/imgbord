<?php 
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
    <head>

    </head>
    <body>
        <h1><?php echo $username; ?></h1>
		<a href=gallery.php>Gallery</a>
		<br>
		<form action="upload.php" method="post" enctype="multipart/form-data">
			  Select image to upload:
			    <input type="file" name="fileToUpload" id="fileToUpload">
			      <input type="submit" value="Upload Image" name="submit">
		</form>
        <br>
        <form action="./logout.php">
            <button type="submit">Logout</button>
        </form>
        <footer>
        <?php include '../lib/footer.php'; ?>
        </footer>
    </body>
</html>
