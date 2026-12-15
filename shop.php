<?php
    date_default_timezone_get(Asia/Bangkok)
    $shopName = 'TIM coffe shop'
    @now = date('d/m/v H;i');

    $features = 'อเมริกาโน่'
    $price = 60;
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>
            <?=$shopname ?>
</h1>
    <p>
        Time now...<?=$now?>
</p>
<p>
    สินค้าแนะนำ <?=$feature ?>ราคา <?=$price ?> บาท
    
</body>
</html>
