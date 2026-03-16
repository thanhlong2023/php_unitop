<?php
$x = 10;

if($x == 10){
    echo "x is equal to 10";
}
echo "<br>";
if($x > 5) {
    echo "x is greater than 5";
} else {
    echo "x is less than or equal to 5";
}
echo "<br>";
if($x > 10) {
    echo "x is greater than 10";
} elseif ($x == 10) {
    echo "x is equal to 10";
} else {
    echo "x is less than 10";
}

//nested if statements
echo "<br>";
if($x > 5) {
    if($x < 15) {
        echo "x is between 5 and 15";
    } else {
        echo "x is greater than or equal to 15";
    }
} else {
    echo "x is less than or equal to 5";
}

?>

<!-- php -S localhost:8000 -->