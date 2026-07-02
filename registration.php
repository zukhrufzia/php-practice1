<?php
require('conn.php');
if(isset($_POST['save']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $number=$_POST['num'];
    $password=$_POST['pass'];
    $sql=$conn->prepare("INSERT INTO `registration`( `name`, `email`, `number`, `password`) VALUES (?,?,?,?)");
     $sql->bind_param("ssis", $name,$email,$number,$password);
     $sql->execute();
     echo"
     <script>
    alert('registration successfull');
    window.location.href=('login.php');
     </script>
";

$sql->close();
$conn->close();
}
?>