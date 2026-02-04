<?php
include_once 'classes.php';

// Instantiate Facade
 $uiFacade = new UIFacade();
 $message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($uiFacade->login($username, $password)) {
        $message = "<p style='color:green;'>Login Successful!</p>";
    } else {
        $message = "<p style='color:red;'>Invalid Username or Password</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Screen</title>
</head>
<body>

<h2>Login Screen</h2>
<?= $message ?>

<form method="post">
    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <input type="submit" value="Login">
</form>

<p><a href="index.php">Back to Home</a></p>

</body>
</html>