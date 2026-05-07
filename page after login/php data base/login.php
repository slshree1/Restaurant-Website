<?php
include("connetion.php");
if(isset($_POST['submit']))
{
    $username= $_POST['user'];
    $password= $_POST['pass'];

    $sql="select * from login where username = '$username' and  password= '$password'";
    $result= mysqli_query($conn , $sql);
    $row = mysqli_fetch_array($result, MYSQLI_ASSCO);
    $count= mysqli_num_rows($result);
    if($count==1)
    {
        header("location:welcome.php");
    }
    else{
        echo '<script>
        windows.location.href = "index.php";
        alert("login failed . invalide username and password ");
        </script>';
    }
}

?>