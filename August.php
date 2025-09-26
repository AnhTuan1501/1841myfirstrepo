<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $theMonth = date("F");
    if ($theMonth == "August") {
        echo "It's August, so it's really hot.";
    }
    else {
        echo "Not August, so atleast not in the peak of the heat.";
    }
    ?>
</body>
</html>