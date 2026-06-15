<?php
require "connection.php";
include "header.php";

if(!isset($_COOKIE['fullname'])){
    $message = "<h1>PLEASE LOGIN FIRST TO PURCHASE AN ANIMAL <a href='login.php' style='color:red;'>HERE</a></h1>";
}else{
$sql = $pdo->prepare("SELECT * FROM animals ORDER BY registered_on DESC");
$sql->execute();
$result = $sql->fetchAll();

if(count($result) > 0 || $_POST['search_query']==''){
    $message = "ALL ANIMALS: ".count($result);
}else{
    $message = "NO ANIMAL FOUND ON THE TABLE";
}

if(isset($_POST['log_out'])){
    setcookie("fullname",$_COOKIE['fullname'],time() + -3600,"/");
    header("location:login.php");
}

if(isset($_POST['search_query']) && $_POST['search_query'] !== ''){
    $sql = $pdo->prepare("SELECT * FROM animals WHERE name LIKE :name OR animal LIKE :name");
    $result = $sql->execute([':name' => $_POST['search_query']]);
    $result = $sql->fetchAll();
}}

if(isset($_GET['remove'])){
    try{
        $sql_query = $pdo->prepare("DELETE FROM animals WHERE id=:id");
        $sql_query->execute([':id' => $_GET['remove']]);
        if($sql_query){
            $message = "animal removed <br>remaining $message";
            header("location:animals.php");
        }
    }catch(EXCEPTION $e){
        $message = "[ERROR] occured bro ".$e->getMessage();
    }
}

if(isset($_GET['update'])){
    $sql = $pdo->prepare("SELECT * FROM animals WHERE id=:id");
    $sql->execute([':id' => $_GET['update']]);
    $updated_animal = $sql->fetch();
}

if(isset($_POST['update_animal'])){
    $name = $_POST['newName'];
    $animal = $_POST['newAnimal'];
    $cost = $_POST['newCost'];
    $status = $_POST['newstatus'];

    $sql = $pdo->prepare("UPDATE animals SET animal=:animal, name=:name, cost=:cost, status=:status WHERE id=:id");
    $sql->execute([
        ':animal' => $animal,
        ':name' => $name,
        ':cost' => $cost,
        ':status' => $status,
        ':id' => $_GET['update']
    ]);
    header("Refresh:0");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>all animals</title>
    <style>
        body{
            height:100vh;
            background-color:blue;
        }

        h1{
            color:yellow;
            text-align:left;
            font-weight:bold;
        }
        table{
            background-color:black;
            color:white;
            font-size:30px;
            width:80%;
            margin-left:20px;
            margin-top:20px;
        }

        #row:hover{
            background-color:grey;
            color:black;
            transition:all 1s ease;
        }

        table button{
            width:150px;
            background-color:green;
            border:none;
            border-radius:10px;
            height:auto;
            padding:10px;
        }

        table button:hover{
            transition:all 0.5s ease;
            transform:scale(1.04);
            box-shadow:0 0 20px green;
        }

        form input{outline:none;border:none;height:40px;padding:20px;font-size:16px;margin-right:20px;font-weight:bold;}
        form button{border:none;border-radius:5px;padding:10px;}
        #logout_form{display:flex;justify-content:end;}
        #logout{color:white;background-color:darkred;padding:15px;font-size:1.85rem;font-weight:900;}
        #btn_update_delete{display: flex;flex-direction: row;justify-content:center;height: 100%;}
    </style>
</head>
<body>
    <?php if(isset($message)){ ?>
        <h1 class="message"><?= $message ?><form method="POST"><input type="search" name="search_query" id="search" placeholder="search animal ......."><button>🔎SEARCH🔍</button></form></h1>
    <?php }; ?>
    <!--log out button-->
    <form method="post" id="logout_form">
        <button type="submit" name="log_out" id="logout">LOG OUT</button>
    </form>

    <!--table for all animals-->
    <table border="2" cellpadding="10px" cellspacing="1px">
        <tr>
            <th>ANIMAL</th>
            <th>AGE</th>
            <th>NAME</th>
            <th>COST</th>
            <th>STATUS</th>
            <th>ACTION</th>
        </tr>
        <?php if(isset($_COOKIE['fullname']) && $_COOKIE['role'] == 'user'){foreach($result as $row){ ?>
        <tr id="row">
            <td><?= $row['animal']; ?></td>
            <td><?= $row['year']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['cost']; ?></td>
            <td><?= $row['status']; ?></td>
            <td>
                <a href="purchase.php?id=<?= $row['id']; ?>&status=<?= $row['status'] ?>"><button name="buy" id="buy">PURCHASE</button></a>
            </td>
        </tr>
        <?php }}?>
        <?php if(isset($_COOKIE['fullname']) && $_COOKIE['role'] == 'admin'){foreach($result as $row){ ?>
        <tr id="row">
            <td><?= $row['animal']; ?></td>
            <td><?= $row['year']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['cost']; ?></td>
            <td><?= $row['status']; ?></td>
            <td id="btn_update_delete">
                <a href="animals.php?update=<?= $row['id']; ?>"><button name="update" id="update">UPDATE</button></a>
                <a href="animals.php?remove=<?= $row['id']; ?>"><button name="add" id="add" onclick="return confirm('are you sure want to remove this animal')">REMOVE ANIMAL</button></a>
            </td>
        </tr>
        <?php } ?>
        <a href="add_animal.php"><button id="add">ADD AN ANIMAL HERE</button></a>
        <?php } ?>

    </table>

    <?php if(isset($_GET['update'])): ?>
        <!--updating form-->

        <form method="post" id="updating-form">
            <h1>UPDATE INFORMATIONS FOR <?= strtoupper($updated_animal['animal']).'-'.strtoupper($updated_animal['name']); ?></h1>
            <label for="newANIMAL">ANIMAL:</label><br><input type="text" name="newAnimal" id="newAnimal" required value="<?= $updated_animal['animal']; ?>">
            <br><br>
            <label for="newName">NAME:</label><br><input type="text" name="newName" id="newName" value="<?= $updated_animal['name']; ?>">
            <br><br>
            <label for="newCost">COST:</label><br><input type="number" name="newCost" id="newCost" required value="<?= $updated_animal['cost'];  ?>">
            <br><br>
            <label for="newStatus">STATUS</label><br><input type="text" name="newstatus" id="newstatus" required value="<?= $updated_animal['status']; ?>">
            <br><br>
            <button type="submit" name="update_animal">UPDATE</button><a href="animals.php"><button type="button">CANCEL</button></a>
        </form>
    <?php endif; ?>
</body>
</html>
<?php include "footer.php"; ?>