<?php
echo "
<style>
#navbar{margin-top:-20px;}
#navbar span a:hover{transition:all 0.5s ease;color:cyan;transform:scale(1.11);text-shadow:10px 5px 20px white;}
#header{margin-top:-27px;margin-left:-10px;margin-right:-10px;position:static;top:0;}


</style>

<div id='header'>
    <div  style='background-color:aqua;'><h1 style='color:black;padding:40px;font-size:40px;text-align:center;'>ISAAC ANIMAL SELLING COMPANY</h1>
    <h3 style='text-align:right;color:yellow;'>we assure good animals for security, ornaments and meat for low price and get more</h3>
    </div>

    <div id='navbar' style='background-color:black;color:white;text-decoration:none;font-size:25px;padding:30px;display:flex;justify-content:space-around;'>
    <span><a href='index.php'>HOME PAGE</a></span>    
    <span><a href='animals.php'>ANIMALS</a></span>    
    <span><a href='contact.php'>CONTACT US</a></span>    
    <span><a href='sign_in.php'>SIGN IN</a></span>    
    </div>
</div>";

?>