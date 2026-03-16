<?php
$x = 10;
$y = 20;
echo "x = $x and y = $y";
echo "<br>";
if($x > 5 && $y < 30) {
    echo "x and y better than 5 and 30";
}
echo "<br>";
if($x > 5 || $y < 30) {
    echo "x or y better than 5 or 30";
}
echo "<br>";
if(!($x > 5)) {
    echo "x is not better than 5";
}else{
    echo "x is better than 5";
}
?>

<!-- php -S localhost:8000 -->