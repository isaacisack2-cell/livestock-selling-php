<?php
require "connection.php";
if(isset($_POST['update']))

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>update animal</title>
</head>
<body>
    <form method="post">
        <label for="animal">ANIMAL:</label><br><input type="text" name="animal" id="animal" value>
        <br><br>
        <label for="name">NAME:</label><br><input type="text" name="name" id="name" value="<?= $_GET[''] ?>">
        <br><br>
        <label for="cost">COST:</label><br><input type="number" name="cost" id="cost" >
    </form>
</body>
</html>