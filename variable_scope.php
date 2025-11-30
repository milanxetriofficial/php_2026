<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //Global Variable 
    $x = 5;
    function myText(){

        echo ("<p>Variable x inside function is: .$x</p>");

    }
    
    myText();
    echo ("<p>Variable x outside function is: .$x</p>");
    ?>

    <?php

    // local variable in php

    function myText(){
        $x = 10;
        echo("<p>Variable x inside function is: .$x</p>");

    }
    ?>
    <?php

    $_GET
                                          
    ?>
</body>
</html>