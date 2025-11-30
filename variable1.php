<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   

    <?php 
echo $_GET["name"];

echo $_GET["eyecolor"];

$_SESSION["username"] = "Milan adhikari";
echo $_SESSION["username"];

//superglobal 

$_COOKIE[""];
$_FILES[""];
$_ENV[""];
$_POST[""];
$_REQUEST[""];
$_SESSION[""];
$_SERVER[""];
$_GET[""];


     ?>
</body>
</html>