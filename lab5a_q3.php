<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q3</title>
</head>
<body>

<?php
function calculateArea($width, $length) {
    return $width * $length;
}

$width = 4;
$length = 2;
$area = calculateArea($width, $length);

echo "<h3>Area of a rectangle with a width of $width and $length is $area</h3>";
?>

</body>
</html>