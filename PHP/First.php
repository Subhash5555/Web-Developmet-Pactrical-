<?php
   $name = "Jone Doe";
   $Units_consumed=12.00;
   $bill_amount_consumed=34.00;
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Library/bootstrap.min.css">
</head>
<body>

     <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h1><?php echo "Bill Summary"; ?></h1>
                    </div>
                    
                              Customer: <?php echo $name; ?>
                               <br>
                              Units Consumed:<?php $Units_consumed ;?>
                              <br>
                              Bill_Amount: <?php $bill_amount_comsumed ?>
                              <br>
                    
                   <div class="card-body">
                    
                   </div>

                </div>
            </div>
        </div>

     </div>

     <script src="Library/bootstrap.min.js"></script>
</body>
</html>