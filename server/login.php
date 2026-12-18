<?php

session_start();
if (isset($_SESSION['username'])) {
    header("Location: account.php");
    exit();
}

include_once '../lib/connect_db.php';

$message = "";
$message_colour = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $checkUsername = $con->prepare("SELECT password FROM userdata where username = ?");
    $checkUsername->bind_param("s", $username);
    $checkUsername->execute();
    $checkUsername->store_result();
    

    if($checkUsername->num_rows == 0){

        $message = "Account '". $username . "' does not exist";
        $message_colour = "#a31f1f";
    }
    else{
        $checkUsername->bind_result($db_password);
        $checkUsername->fetch();
        if(password_verify($password, $db_password)){
            $message = "Login Success";
            $message_colour = "#36e12a";
            $_SESSION['username'] = $username;
            header("Location: account.php");
            exit();
        }
        else{
            $message = "Incorrect Password";
            $message_colour = "#a31f1f";
        }
    }
    $checkUsername->close();
    $con->close();
}

?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Login</title>
</head>
<body>
    <h1>imgbord.com</h1>
    <br>
    <a href="/">Home</a>
    <h2>Login</h2>
    <div>
        <?php if ($message): ?>
            <div
            style="background-color: <?php echo $message_colour; ?> ;">
                <?php echo $message; ?>
            </div>

        <?php  endif; ?>
    </div>
    <form method="post" class="loginform">
        <div>
            <h4>Username</h4>
            <input type="text" name="username" id="username">
        </div>
        <div>
            <h4>Password</h4>
            <input type="password" name="password" id="password">
        </div>
        <div>
            <button type="submit">Login</button>
        </div>
        <div>
            <a href="./register.php">Create Account</a>
        </div>
        
    </form>
    
	<footer>
	<?php include '../lib/footer.php'; ?>
	</footer>
</body>

</html>
