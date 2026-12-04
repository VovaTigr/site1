<?php
$name = "Volodymyr";
setcookie("temp", $name, time() + 5000);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies</title>
</head>
<body>
    <?php print_r("Hello " . $_COOKIE["temp"]); ?>
</body>
</html>