<?php
//variables
$serverName = "localhost";
//constants
define("USERNAME", "root");
echo "Tên hằng: " . USERNAME . "<br>";
define("PASSWORD", "root");
echo "PASSWORD: " . PASSWORD . "<br>";

//số dòng hiện tại _LINE_
echo "Dòng hiện tại: " . __LINE__ . "<br>";
//_file_
echo "Đường dẫn đến file hiện tại: " . __FILE__ . "<br>";
//_dir_
echo "Đường dẫn đến thư mục chứa file hiện hành: " . __DIR__ . "<br>";
//_class_
echo "Tên lớp hiện tại: " . __CLASS__ . "<br>";
//_method_
echo "Tên phương thức hiện tại: " . __METHOD__ . "<br>";
//_namespace_
echo "Namespace hiện tại: " . __NAMESPACE__ . "<br>";
?>
