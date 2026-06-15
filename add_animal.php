<?php
require "connection.php";

if(isset($_POST["add"])){
    try{
        $animal = htmlspecialchars($_POST["animal"]);
        $year = htmlspecialchars($_POST["years"]);
        $name = htmlspecialchars($_POST["name"]);
        $cost = htmlspecialchars($_POST["cost"]);
        
        $sql = $pdo->prepare("INSERT INTO animals(animal,year,name,cost) VALUES (:animal,:year,:name,:cost)");
        $sql->execute([
            ':animal' => $animal,
            ':year' => $year,
            ':name' => $name
            ,':cost' => $cost
        ]);
        $message = "$animal $name ADDED SUCCESSFULL <br>";
    }catch(EXCEPTION $e){
        $error = "cant add $animal $name into database <br> [ERROR:]$e";
    }
}
 ?>

 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>live stock sellers</title><link rel="stylesheet" href="style.css">
 </head>
 <body>
    <form method="post" style="margin-top:100px;">
        <marquee direction="right" behavior="scroll" scrollammount="10"><h1> ADD AN ANIMAL INTO ZOO </h1></marquee>
        <label for="animal">ANIMAL:</label>
        <input type="text" name="animal" id="animal" required placeholder="whta animal want to add (eg dog,cat,hourse,....)">
        
        <!--<select name="animal" id="animal">
            <option value="dog">DOG</option>
            <option value="cat">CAT</option>
            <option value="chiken">CHICKEN</option>
            <option value="duck">DUCK</option>
            <option value="donkey">DONKEY</option>
            <option value="cow">COW</option>
            <option value="goat">GOAT</option>
            <option value="pigs">PIG</option>
            <option value="horse">HORSE</option>
            <option value="dove">DOVE</option>
        </select>-->
        <br><br>
        <label for="years">YEARS:</label><input type="decimal" name="years" id="years" placeholder="how many years is animal" required>
        <br><br>
        <label for="name">ANIMAL-NAME:</label><input type="text" name="name" id="name" value="OPTIONAL">
        <br><br>
        <label for="cost">COST:</label><input type="number" name="cost" id="cost" placeholder="cost in TSH/=" required>
        <br><br>
        <button type="submit" name="add">➕ ADD</button>
    </form>
    <?php if(isset($message)): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <p>edit or remove animal <a href="animals.php">here</a></p>
 </body>
 </html>