<?php
    $number_one=$_POST['number_one'];
    $number_two=$_POST['number_two'];
    $total=$number_one+$number_two;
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
        Addition of <?php echo $number_one;?> 
        and <?php echo $number_two;?> is <?php echo $total;?>
    </h1>
</body>
</html>