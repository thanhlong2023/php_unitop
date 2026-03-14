<?php
//tạo tiêu đề và nội dung
$title = "Ronaldo ghi bàn";
$content = "Ronaldo đã ghi bàn thắng quyết định giúp đội bóng của anh giành chiến thắng trong trận đấu quan trọng.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Embed PHP HTML</title>
</head>
<body>
    <div id="content">
        <h1 class="post-title"><?php echo $title; ?></h1>
        <p class="post-content"><?php echo $content; ?></p>
    </div>
</body>
</html>