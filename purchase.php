<?php
require "connection.php";
include "header.php";
$form = NULL;
if($_GET['status'] !== 'sold'){
$form = "can purchase";
if(isset($_POST['purchase'])){
        $pdo->beginTransaction();
        $id = $_GET['id'];
        $sql = $pdo->prepare("UPDATE animals SET status='sold' WHERE id=$id");
        if($_POST['fullname'] == $_COOKIE['fullname']){
            $insert = $pdo->prepare("INSERT INTO buyers(fullname,payment_card_number) VALUES (:fullname,:phone)");
            $insert_buyer = $insert->execute([':fullname' => $_POST['fullname'], ':phone' => $_POST['phone']]);
            if($sql->execute() && $insert_buyer){
                $transaction_id = 'Tnx'.rand(100000,1000000);
                $date = date("Y-m-d H:i:s");
                $message = "PURCHASING COMPLETED SUCCESSFULL <br>TIME: $date <br>RECEPTION: $transaction_id ";
                $pdo->commit();
            }else{
                $pdo->rollBack();
                $message = "PURCHASING ANIMAL FAILED <br>";
        }}else{
            $message = "<h3 style='color:darkred;'>please enter your valid log in full name </h3>";
        }
        }}else{
        $message = "ANIMAL IS NOT AVAILABLE ITS ALREADY SOLD <br><h5><a href='animals.php'>purchase</a> another animal</h5>";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>purchase animal</title>
    <style>
        form{padding:30px;margin:30px;background-color:darkblue;width:50%;border-radius:20px;box-shadow: 0 0 20px black;margin-left:300px;}
        form input{padding:10px;width:100%;height:45px;font-size:14px;outline:none;border-radius:2px 15px;box-shadow:inset 3px 3px 10px black;}
        form button{background-color:blue;color:black;padding:10px;font-size:17px;border:none;border-radius:8px;width:100%;height:40px;}
        form button:hover{transition:0.6s ease-in;transform:scale(1.05);box-shadow:0 0 20px blue;}
    </style>
</head>
<body><?php if(isset($form)){ ?>
    <form method="post">
        <input type="text" name="fullname" id="fullname" placeholder="  enter your full name " required>
        <br><br>
        <input type="tel" name="phone" id="phone" placeholder="enter your payment phone number" required>
        <br><br>
        <button type="submit" name='purchase'>PURCHASE</button>
    </form>
    <?php }; ?>
    <?php if(isset($message)){ ?>
    <h2><?= $message ?></h2>
    <?php }; ?>
</body>
<a href="animals.php"><button type="button">BACK</button></a>
</html>
<?php include "footer.php"; ?>