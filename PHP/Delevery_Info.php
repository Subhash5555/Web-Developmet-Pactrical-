<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Customer Delevery Requset</h1>
    <form action="delevery_summery.php" method="post">
        <label>Customer Name</label>
        <input type="text" name="customer"id="customer"><br><br>
        <label>Weight</label>
        <input type="text" name="Weight"id="Weight"><br><br>
        <label>City</label>
        <select name="city" id="city">
            <option value="">Select Your City</option>
            <option value="Ku">Kurunegala</option>
            <option value="CMB">Colombo</option>
            <option value="VV">Vavniya</option>
            <option value="MT">Matara</option>
            <option value="MNG">Monaragala</option>
        </select>
        <label>Delevery Type</label>
        <input type="radio" name="type" id="rdbspeed" value="speed">speed<br>           
        <input type="radio" name="type" id="rdbnomal" value="nomal">nomal<br>
        <button type="submit">CHECK DELEVERY FEE</button>
    </form>
</body>
</html>