<?php
require_once("register.class.php");

if(isset($_POST['submit'])) {
    // create new user
    $user = new RegisterUser($_POST['username'], $_POST['password']);
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>
<body>
    <form action="" method="post">
        <h2>Registration Form</h2>
        <h4>Both Fields Required</h4>

        <label for="username">Username</label>
        <input type="text" name="username" id="username">

        <label for="password">Password</label>
        <input type="password" name="password" id="password">

        <button type="submit" name="submit">Register</button>

        <p class="success"><?php echo @$user->success; ?></p>
        <p class="error"><?php echo @$user->error; ?></p>
    </form>
</body>
</html>