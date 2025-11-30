<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $x = 5;
    var_dump ($x);

    $y = "Hello World";
    $z = "Hello World";

    var_dump($y);
    echo "<br>";
    var_dump ($z);

    // integers number print in php code
echo "<br>";
    $a = 56215525;
    var_dump ($a);
  
    echo "<br>";
    // floating in php code
    $a =1.250;
    var_dump($a);

    // boolean in php code 
echo "<br>";
    $a = true;
    var_dump($a);
    //boolean real life example 
    echo "<br>";
    $is_logged_in = true;
    $is_admin = false;

    if($is_logged_in){
        echo "Login here now";
    }else{
        echo "First Login here now";
    }

    // array in php code 
    echo "<br>";
    $cars = array("BMW", "SBC", "HTPTATA");
    var_dump($cars);

    //object in php 
echo "<br>";
    class Car {
        public $color;
        public $model;

        public function _construct($color, $model){
            $this->color = $color;
            $this->model = $model;
        }
        public function massage(){

            return ("This is a ".$this->color. "". $this->model. "!");
        }
    }

    $myCar = new Car ( "BMW", "red");
    var_dump($myCar);

echo "<br>";
    // NULL In php code 
    $x = "Hello world";
    $x = NULL;

    var_dump($x);

    echo "<br>";
    // change datatypes in php code 
    $x = 5;
    var_dump($x);
    $x = "HelloMilan";
    var_dump($x);

    echo "<br>";
    //




    ?>
</body>
</html>