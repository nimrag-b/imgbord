<?php

session_start();
if (isset($_SESSION['username'])) {
    header("Location: account.php");
    exit();
}


include_once '../lib/connect_db.php';

$message = "";
$message_colour = "";

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $checkUsername = $con->prepare("SELECT username FROM userdata where username = ?");
    $checkUsername->bind_param("s", $username);
    $checkUsername->execute();
    $checkUsername->store_result();

    if($checkUsername->num_rows > 0){
        $message = "Username already exists";
        $message_colour = "#a31f1f";
    }
    else{
        $stmt = $con->prepare("INSERT into userdata (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashed_password);

        if($stmt->execute()){
            $message = "Account created successfully";
            $message_colour = "#2146e9";
        }
        else{
            $message = "Could not create account";
            $message_colour = "#a31f1f";
        }

        $stmt->close();
    }

    $checkUsername->close();
    $con->close();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Register Account</title>
</head>
<body>
    <h1>imgbord.com</h1>
    <br>
    <a href="/">Home</a>
    <h2>Register Account</h2>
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
            <button type="submit">Create Account</button>
        </div>
        <div>
            <a href="./login.php">I already have an account</a>
        </div>
        
    </form>
    
	<footer>
	<?php include '../lib/footer.php'; ?>
	</footer>
</body>
</html>