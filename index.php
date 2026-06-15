<?php
include "header.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>homepage</title>
    <style>
        body{background:radial-gradient(circle at bottom left,white,blue,yellow,red);color:black;font-weight:900;}
        #services{font-size:1.5rem;margin:20px;padding:40px;border-radius:20pc;border:2px solid white;box-shadow:0 0 20px black;display:grid;justify-content:center;align-items:center;text-align:10%;background:url('chicken.jpg');background-repeat:no-repeat;object-fit:cover;background-position:center;background-size:100% 100%;padding:50px;backdrop-filter:blur(20px);color:white;opacity:0.5;z-index: 1;}
        #services h3,#services ul li{opacity: 10;z-index: 100;color:cyan;text-shadow:0 0 40px white;font-weight:900;}
        #card-container{display:flex;width:100%;height:auto;border:none;padding:30px;}
        #card1,#card2{width:400px;height:auto;background-color:white;border:2px solid black;border-radius:10px;padding:20px;margin:40px;box-shadow:0 0 30px black;}
        #card-container button{width:auto;height:auto;box-shadow:10px 9px 20px cyan;padding:10px;font-size:14px;border:none;font-weight:bold;border-radius:15px;background-color:blue;}
    </style>
</head>
<body>
    <div id="services"><h3>ISAAC ANIMAL SELLING AND ZOO SERVICES NEAR <strong>ARUSHA TECHNICAL COLLEGE</strong> WE PROVIDE ALL TYPES OF ANIMALS LIKE</h3>
<UL>
    <li>FOOD eg chickens and ducks</li>
    <li>SECURITY high trained dogs and rats</li>
    <li>ORNAMENT attractive peakocks</li>
    <li>FARMING powerfull bulls and donkeys</li>
    <li>HISTORICAL dragons and dinosaurs statues</li>
</UL>
</div>

<div id="card-container"><div id="card1"><!--card 1 -->
    <h1>purchase now</h1>
    <p>click button below to purchase animals now you want</p>
    <a href="animals.php"><button>FIND animal to purchase</button></a>
</div>
<div id="card2"> <!--second card -->
    <h1>contact us</h1>
    <p>for more info and any problem you can contact us by clicking the buttom below and share any thing conserning with our services and animals to purchase</p>
    <a href="contact.php"><button>CONTACT US</button></a>
</div>
</div>
</body>
</html>
<?php include "footer.php"; ?>