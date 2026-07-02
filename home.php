<?php
require('conn.php');
session_start();
if($_SESSION["name"]==""){
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
    <div class="container">
        <div class="content">
         <h3>hi, <span>Admin</span></h3>
         <h3>Welcome <span></span><?php echo $_SESSION["name"];?></h3>
         <p>This is An Admin Page</p>
         <a href="logout.php" class="btn btn-success" styly="margin-left:20px;"></a>
         <a href="login.php">LOGIN</a>
         <a href="signup.php">SIGN UP</a>
         <a href="logout.php">LOG OUT</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>