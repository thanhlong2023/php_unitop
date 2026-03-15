<?php

//biến lưu trữ danh sách thành viên
$members = [
    ['name' => 'John Doe', 'email' => 'john.doe@example.com'],
    ['name' => 'Jane Smith', 'email' => 'jane.smith@example.com']
];
//biến lưu trữ danh sách sản phẩm
$products = [
    ['name' => 'Product A', 'price' => 19.99, 'quantity' => 10],
    ['name' => 'Product B', 'price' => 29.99, 'quantity' => 5]
];

echo "<h1>Danh sách thành viên</h1>";
echo "<ul>";
foreach ($members as $member) {
    echo "<li>{$member['name']} - {$member['email']}</li>";
}
echo "</ul>";

echo "<h1>Danh sách sản phẩm</h1>";
echo "<ul>";
foreach ($products as $product) {
    echo "<li>{$product['name']} - $" . number_format($product['price'], 2) . " (Số lượng: {$product['quantity']})</li>";
}
echo "</ul>";
?>
