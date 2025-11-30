
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php
    $massage = "Hello Milan How are you";
    echo $massage;
echo "<br>";
    $first = "Hello";
    $second = "kazi";
    echo $first."".$second;

    $x = "Milan";
    echo "Hello $x";
    //string lenght 
    echo strlen("Hello MIlan how are you");

    echo "<br>";
    //string word count
    echo str_word_count("Hello mian what are you doing now");
    echo "<br>";
    //Search For Text Within a String

    echo strpos("Hello world!", "world");
    ?>


    <?php
    //Modify string
    //Toupper case 
    $x = "Hello World";
    echo strtoupper($x);
    //Tolower case
    $x = "Milan Adhikari";
    echo strtolower($x);

    //replace code 
    $x = "Hello Milan";
    echo str_replace("Milan", "World", $x);

    echo "<br>";
    //Reverse a String
    $x = "Hello World";
    echo strrev($x);

    //remove a string
    $x = "hello World";
    echo trim($x);
    //input box 
    echo "<input value='" .$x."'>";
    echo "<br>";
    echo "<input value='" .trim($x)."'>";

    //Convert String into Array
    $x = "Hello Milan";
    $y = explode(" ", $x);

    print_r ($y);

    //String Concatenation
    $x = "Hello";
    $y = "Hloll";

    $z = $x.$y;
    echo $z;

    // some example 
    echo "<br>";
    $x = "I ";
    $y = "Love ";
    $z = "You";
    echo $x.$y.$z;

    //PHP - Slicing Strings
     echo "<br>";
    $x = "Hello World";
    echo substr($x, 6,-2);

 ?>
<br>

 <?php
 // number php
 $a = 25;
 $b = 45.01;
 $c = "25";

 var_dump ($a);
 echo "<br>";
 var_dump($b);
 echo "<br>";
 var_dump($c);

echo "<br>";
 // PHP NUmerical string 

 $x = 8085;
 var_dump(is_numeric($x));
 echo "<br>";
 $x = "8085";
 var_dump(is_numeric($x));
 echo "<br>";
 $x = "45.15";
 var_dump(is_numeric($x));
 echo "<br>";
 $x = "Hello";
 var_dump(is_numeric($x));

 ?>
 <?php
 if(true){
    echo"<p>My first Php project</p>";
 }
 ?>

 <?php if(true){?>
    <p>Hello Milan How are you</p>
    <?php }?>

    <?php /* the multiple variable in php */ $fullname = "Milan adhikari";  $fullname = "Milan vai"; echo $fullname; echo $fullname; ?>

    <?php  /* array*/ $array = array("hello", "hI", "Milan", "hari"); echo $array;  $object = NULL; ?>

   
    <?php  /* this basic php code here */ $name = "Milan Adhikari";  ?>
    <p>Hi! My Name Is <?php echo $name; ?> I'm Learning PHP Codes! </p>


    <?php 
// SERVER CONNECTION NOW IN PHP CODE HERE
    echo $_SERVER ["DOCUMENT_ROOT"];
    echo "<br>";
    echo $_SERVER ["PHP_SELF"];
    echo "<br>";
    echo $_SERVER ["SERVER_NAME"];
    echo "<br>";
    echo $_SERVER ["REQUEST_METHOD"];
    ?>
</body>
</html>
