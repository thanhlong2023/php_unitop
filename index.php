<?php
//============================
//Kiểu dữ liệu trong PHP
//============================
//number -2147483648 đến 2147483647

//số nguyên
$number = 10;
//số thực
$float = 3.14;

//chuỗi
$string = "Hello, World! {{$number}}";
//nháy đơn sẽ không parse biến
$string2 = 'Hello, World! {{$number}}';

//array
//mảng 1 chiều
$array = array(1, 2, 3, 4, 5);
//mảng nhiều chiều
//mảng danh sách thành viên
/**
 * id
 * ten
 * tuoi
 */
$listUser = array(
    array(
        "id" => 1,
        "ten" => "Nguyen Van A",
        "tuoi" => 20
    ),
    array(
        "id" => 2,
        "ten" => "Nguyen Van B",
        "tuoi" => 25
    )
);

//boolean
$boolean = true;
$result = false;

function isEven($number) {
    return $number % 2 === 0;
}
$x = 10;
$checkEven = isEven($x);


echo "Số nguyên: " . $number . "<br>";
echo "Số thực: " . $float . "<br>";
echo "Chuỗi (nháy kép): " . $string . "<br>";
echo "Chuỗi (nháy đơn): " . $string2 . "<br>";
echo "Mảng: ";
print_r($array);
echo "<br>";
echo "Mảng danh sách thành viên: ";
print_r($listUser);
echo "<br>";
echo "Boolean: " . ($boolean ? "true" : "false") . "<br>";
echo "Kết quả: " . ($result ? "true" : "false") . "<br>";
echo "Số $number là số chẵn: " . ($checkEven ? "true" : "false") . "<br>";
?>
