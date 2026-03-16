<?php
$x = 10;

echo "x++ = " . $x++ . "<br>"; // Output: 10, then x becomes 11
echo "x = " . $x . "<br>"; // Output: 11
echo "++x = " . ++$x . "<br>"; // x becomes 12, then Output: 12
echo "x-- = " . $x-- . "<br>"; // Output: 12, then x becomes 11
echo "x = " . $x . "<br>"; // Output: 11
echo "--x = " . --$x . "<br>"; // x becomes 10, then Output: 10

?>

<!-- php -S localhost:8000 -->