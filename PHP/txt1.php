<?php
    $countries = ['Sri Lanka' , 'India' , 'England' , 'Austrailia' , 'Canada'];
    $titles=['Mr.' , 'Mrs.' , 'Ms.' , ' Dr.' , 'Rev' ];
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>

        
         <h1> Accessing Values from Indexed Array </h1>
         <h2>Country List</h2>

         <ul>

         <?php foreach($countries as $country){ ?>
            <li> <?php echo $country ; ?> </li>
            <?php } ?>

          </ul>  

          <h2> Drop Down List </h2>
          <lable for="">Title:</lable>
          <select name="title" id="title">
               <option value="">Select Title</option>
               <?php foreach($titles as $title) {?>
                <option value="<?php echo $title; ?>"><?php echo $title; ?></option>
                <?php } ?>
               </selec>


    </body>
    </html>