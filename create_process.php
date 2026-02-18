<?php

include 'connection.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
$a=$_POST['tel'];
$b=$_POST['username'];
$c=$_POST['password'];
$d=$_POST['verify_password'];
if($c!=$d){
    echo "passwords do not match";
    exit();
}
else{
 $insert="INSERT INTO users(phone_number,username,password) VALUES('$a','$b','$c')";
 $sql=mysqli_query($conn,$insert);
    if($sql){
        echo "account created successfully";
        header("location:login.php");
    }
    else{
        echo "account creation failed";
    }
}

}
?>