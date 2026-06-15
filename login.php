<?php
require "connection.php";
include "header.php";

if(isset($_COOKIE['fullname'])){
    if($_COOKIE['role'] == 'admin'){
        header("location:animals.php");
    }else{
        header("location:animals.php");
    }
}

if(isset($_POST['login'])){
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $sql = $pdo->prepare("SELECT * FROM members WHERE fullname=:fullname");
    if($sql->execute([':fullname'=>$fullname])){
    $result = $sql->fetch();
    if($result){
    if(password_verify($phone,$result['password'])){
        setcookie("fullname",$fullname,time() + 3600,"/");
        setcookie("role",($phone=='admin'? 'admin':'user'),time() + 3600,"/");
        header("location:animals.php");
    }else{
        $unknown = "<p style='color:red;'>wrong password</p> <br> <h3>I DONT HAVE AN ACCOUNT <a href='sign_in.php'>sign in </a></h3>";
    }}else{
        $unknown = "<p style='color:red;'>wrong username</p>";
    }
}}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>log in</title>
    <style>
        .container{background-color:chocolate;color:black;display:grid;justify-content:center;padding:50px;margin-bottom:-50px;}
        form{padding:30px;background-color:white;backdrop-filter:blur(10px);box-shadow:0 0 30px black;border-radius:23px;font-weight:bold;}
        form input{width:100%;height:40px;padding-right:25px;color:blue;outline:none;border-radius:2px 5px;margin:5px;border:none;box-shadow:inset 5px 5px 10px black;font-size:17px;font-weight:bold;text-align:center;}
        form button{width:100%;height:auto;box-shadow:inset 10px 9px 20px black;padding:15px;font-size:16px;border:none;font-weight:bold;border-radius:30px 40px;}
        p{font-size:15px;font-weight:600;}
        form h1{text-align:center;text-shadow:5px 5px 30px;}
    </style>
</head>
<body>
    <div class="container">
        <form method="post">
            <label for="fullname">FULLNAME:</label><br><input type="text" name="fullname" id="fullname" required placeholder="enter your full name">
            <br><br>
            <label for="phone">PASSWORD:</label><br><input type="password" name="phone" id="phone" required placeholder="enter your password">
            <br><br>
            <button type="submit" name="login">LOG IN</button>
        </form>
        <?php if(isset($unknown)): ?>
            <h3 class="message"><?= $unknown  ?></h3>
        <?php else: ?>
            <p style="color:red;">DONT have an account <a href='sign_in.php'>sign in</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php include "footer.php"; ?>
