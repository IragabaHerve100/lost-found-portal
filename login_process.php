<?php
if($_SERVER['REQUEST_METHOD']==='POST'){
    include 'connection.php';
    $a=$_POST['tel'];
    $b=$_POST['password'];
    $select="SELECT * FROM users WHERE phone_number='$a' AND password='$b'";
    $sql=mysqli_query($conn,$select);
    if(mysqli_num_rows($sql)>0){
        header("location:logeed.php");
    }
    else{
        ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <script>
        alert("invalid phone number or password");
        window.location.href="login.php";
    </script>
</body>
</html>
<?php
    }
}

?>