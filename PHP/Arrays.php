<?php
    $cities=[];  //Empty Array

    //Add New Elements in to an Array

    array_push($cities,'Kurunegala');
    array_push($cities,'Kandy');
    array_push($cities,'Kegalle');
    array_push($cities,'Colombo');


    // Remove an element from the Array

    array_splice($cities,3,1);  // Remove one element starting from index 3

    //Iterate through elements

    for($i=0;$i<sizeof($cities);$i++)
    {
        echo $cities[$i]. '<br>';
    }

     foreach($cities as $city)
     {
        echo $city.'<br>';
     }
?>