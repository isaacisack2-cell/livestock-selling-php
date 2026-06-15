<?php
require "connection.php";
include "header.php";

if(isset($_POST['signin'])){
    $fullname = $_POST['fname']." ".$_POST['lname'];
    $phone = password_hash($_POST['phone'],PASSWORD_DEFAULT);
    $sql = $pdo->prepare("INSERT INTO members(fullname,password) VALUES (?,?)");
    if($sql->execute([$fullname,$phone])){
        setcookie("fullname",$fullname,time() + 3600,"/");
        $message = "<h1>SIGN IN COMPLETE <br> WELCOME $fullname YOUR NOW A MEMBER CAN PURCHASE ANIMAL <a href='animals.php'>here</a><br></h1>";
    }else{
        $message = "<h2 style='color:red'>can't signed in now</h2>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sign in</title>
    <style>
        body{height:100vh;background-color:chocolate;}
        .container{background-color:chocolate;color:black;display:grid;justify-content:center;padding:50px;margin-bottom:-50px;}
        form{padding:30px;background-color:white;backdrop-filter:blur(10px);box-shadow:0 0 30px black;border-radius:23px;font-weight:bold;z-index: 1;}
        form input{width:100%;height:40px;padding-right:25px;color:blue;outline:none;border-radius:2px 5px;margin:5px;border:none;box-shadow:inset 5px 5px 10px black;font-size:17px;font-weight:bold;text-align:center;}
        form button{width:100%;height:auto;box-shadow:inset 10px 9px 20px black;padding:15px;font-size:16px;border:none;font-weight:bold;border-radius:30px 40px;}
        p{font-size:15px;font-weight:600;}
        form h1{text-align:center;text-shadow:5px 5px 30px;}
    </style>
</head>
<body>
    <div class="container">
    <form method="POST">
        <h1>SIGN IN NOW</h1>
        <label for="fname">FIRST NAME:</label><br><input type="text" name="fname" id="fname" placeholder="enter your first name " required>
        <br><br>
        <label for="lname">LAST NAME:</label><br><input type="text" name="lname" id="lname" placeholder="your last name" required>
        <br><br>
        <label for="phone">PASSWORD:</label><br><input type="password" name="phone" id="phone" required placeholder="set your password">
        <br><br>
        <button type="submit" name="signin">SIGN IN</button>
    </form>
    <?php if(isset($message)): ?>
        <div class="message"><?= $message; ?></div>
        <?php else: ?>
    <p>already have an account <a href="login.php">log in</a></p>
    <?php endif;  ?>
    </div>
</body>
</html>
<?php include "footer.php"; ?>
