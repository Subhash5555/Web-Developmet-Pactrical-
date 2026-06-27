<?php
    $customer=$_POST['customer'];
    $weight=$_POST['Weight'];
    $city=$_POST['city'];
    $type=$_POST['type'];
    $rate_kg=0.00;

    if($city=='CMB')
    {
        $rate_kg=200.00;
    }
    else if ($city=='KU'|| $city=='MT')
    {
        $rate_kg=300.00;
    }
    else
    {
        $rate_kg=500.00;
    }
    $delivery_fee=$weight*$rate_kg;
    if($type=='speed')
    {
        $delivery_fee=$delivery_fee+300.00;
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <h1>Delevery Summery</h1>
        <h3>
            Customer:<?php echo $customer;?><br>
            City Code:<?php echo $city; ?><br>
            Delevery Fee <?php echo $delivery_fee; ?><br>
        </h3>
    </body>
    </html>