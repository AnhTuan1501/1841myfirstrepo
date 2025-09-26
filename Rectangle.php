<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $h = 10;
    $w = 5;
    function rectangleArea($h, $w) {
         $area = $h * $w;
        return "A rectangle of width $w and height $h has an area of $area.";
    }
    echo rectangleArea($h, $w);
    ?>

</body>
</html>