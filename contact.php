<?php
require "connection.php";
if(isset($_POST['contact'])){
    $comment = htmlspecialchars($_POST['comment']);
    $sql = $pdo->prepare("INSERT INTO comments(comment) VALUES (:comment)");
    
    if($sql->execute([':comment' => $comment])){
        $call = "YOUR COMMENT SENT TO isaacisack2@gmail.com WAIT FOR THE FEEDBACK";
    }else{
        $call = "<h1 style='color:red'>[ERROR]: can't send comment to email isaacisack2@gmail.com </h1>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>contact us</title>
    <style>
        body{height:100vh;background:radial-gradient(circle,red,black,blue)}
        form{padding:30px;background-color:white;backdrop-filter:blur(10px);box-shadow:0 0 30px black;border-radius:23px;font-weight:bold;}
        form input{width:100%;height:40px;padding-right:25px;color:blue;outline:none;border-radius:2px 5px;margin:5px;border:none;box-shadow:inset 5px 5px 10px black;font-size:40px;font-weight:bold;text-align:center;}
        form button{width:100%;height:auto;box-shadow:inset 10px 9px 20px black;padding:15px;font-size:16px;border:none;font-weight:bold;border-radius:30px 40px;}
        h1{font-size:3rem;color:cyan;text-shadow:10px 20px 20px white;}
        h3{font-size:3.5rex;color:green;text-align:right;animation:rotate 10s radial infinite;}
        @keyframe rotate{0%{transform:rotateX(20deg);}50%{transform:rotateX(0deg);}100%{transform:rotateX(20deg);}}
    </style>
</head>
<body>
    <?php include"header.php";  ?>
    <h1>
        CONTACT WITH ISAAC INTERNATIONAL ANIMAL ONLINE SELLERS    
    </h1>
    <?php if(!isset($call)): ?>
    <form method="post">
        EMAIL:<br><input type="text" id="email" placeholder="isaacisack2@gmail.com" readonly>
        <br><br>
        PHONE: <br><input type="tel" id="tel" placeholder="06I9552706/0796552706" readonly>
        <br><br>
        <textarea name="comment" id="comment" cols="100" rows="2" placeholder="write your comment to isaacisack2@gmail.com about services"></textarea>
        <br><br>
        <button type="submit" name="contact">CONTACT 📞</button>
    </form>
    <?php else: ?>
        <h3><?= $call; ?></h3>
        <?php endif; ?>
</body>
</html>
<?php include "footer.php"; ?>