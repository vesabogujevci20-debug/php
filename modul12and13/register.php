<?php

include_once("connection.php");

if(isset($_POST['submit'])) {
    $username=$_POST[':username'];
    $password=$_POST[':password'];

    if(empty($username) || empty($password)){
        echo "please fill all the fields";
    }    


    else{
        $sql="select username from users  users where username=:username";
        $checkUsername=$conn->prepare($sql);
        $checkUsername->bindParam('username',$username);
        $checkUsername->execute();

        if($checkUsername->fetch()){
            echo "username already exists";
            echo "<a href='login.php'>login</a>";
        }
        else{
            $hashedPassword=password_hash($password,PASSWORD_DEFAULT);
            $sql="insert into users(username,password) values(:username,:password)";
            $sqlQuery=$conn->prepare($sql);
            $sqlQuery->bindParam('username',$username);
            $sqlQuery->bindParam('password',$hashedPassword);
            $sqlQuery->execute();

            header('location:login.php');
            exit;
            
            
        }    
       
}
}


?>