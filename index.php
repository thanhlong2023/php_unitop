<?php
$x = 10;

//hàm kiểm tra số chẵn
function isEven($num) {
    return $num % 2 === 0;
}
if (isEven($x)) {
    $x += 1; // tăng x lên 1 nếu x là số chẵn
    echo "$x";
} else {
    echo "$x là số lẻ.";
}

?>

<!-- php -S localhost:8000 -->