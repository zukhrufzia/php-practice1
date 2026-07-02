<?php
require('conn.php');
session_start();
if(isset($_POST['login']))
{
  
    $email=$_POST['email'];
    $password=$_POST['pass'];
   $sql=mysqli_query($conn , "SELECT * FROM `registration` WHERE email='$email'  and password ='$password'");
    
   $row=mysqli_fetch_array($sql);
   $result=mysqli_num_rows($sql);
    if($result>0)
    {
$_SESSION["name"]=$row[1];
   
     echo"
     <script>
    alert('login successfull');
    window.location.href=('home.php');
     </script>
";
}
else{
    echo"invalid email and password";
}
}
else{
    echo"invalid request";
}

$sql->close();
$conn->close();

?>