<?php 
      //Associative Arrays

   $order_summary=[

    'number'=>'ORD-0001',
    'customer'=>'Johm Doe',
     'total'=>4500.00

   ];
   //Multi-dimension arrays

    $items=[
        ['name'=>'  ABC' , 'price'=>100.00],
        ['name'=>'CDE' , 'price'=>120.00],
        ['name'=>'EFG ', 'price'=>1400.00]
    ];

    $extra_item=['name'=>'GHI' , 'price'=>340.00];

    //Add an element into items array

         array_push($items,$extra_item);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="Library/bootstrap.min.css">
<body>
    
       <div class="container">
          <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header">
                        <h2>Order Items<h2>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover">
                            <tr>
                                <th>Name</th>
                                <th>Price</th>
                            </tr>

                               <?php foreach($items as $item ) {?>

                                 <tr>
                                     <td><?php echo $item['name']; ?> </td>
                                     <td><?php  echo $item['price']; ?> </td>
                                 </tr>

                               <?php } ?>

                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h1> Order Summary</h1>
                    </div>
                    <div class="card-body">
                        <p>
                            Order Number :  <?php echo $order_summary['number'];?> <br>
                            Customer : <?php   echo $order_summary['customer'];?> <br>
                            Toal : <?php echo $order_summary['total'];?> 
                        </p>
                    </div>
                </div>
            </div>

          </div>
       </div>



      <script src="Library/bootstrap.min.js"></script>
</head>
</body>
</html>