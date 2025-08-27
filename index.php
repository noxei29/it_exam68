<?php
include "connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Exam</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="mystyle.css">
</head>
<body>
    <div class="container-fluid" style="position: relative;">
        <img src="https://cdnb.artstation.com/p/assets/images/images/040/995/371/large/zhuoliang-xu-.jpg?1630465571" id="bgIMG">
    </div>
    <form action="addDev.php" method="POST" style="width: 450px; border-radius: 15px; padding: 50px; margin-top: 80px; background: #fff;">
        <h2>+ Add devices</h2>
        <div class="form-floating mb-3">
            <input type="text" name="item_name" class="form-control" id="floatingInput" placeholder="Enter Device name">
            <label for="floatingInput">Device Name</label>
        </div>
        <div class="form-floating">
            <input type="number" name="item_price" class="form-control" id="floatingPassword" placeholder="Enter Device price">
            <label for="floatingPassword">Price</label>
        
        <div class="form-floating mb-3 mt-3">
            <input type="number" name="item_amount" class="form-control" id="floatingInput" placeholder="Enter Device amount">
            <label for="floatingInput">Amount</label>
        </div>
        <div class="form-floating mb-3">
            <input type="number" name="item_location" class="form-control" id="floatingInput" placeholder="Enter Device location">
            <label for="floatingInput">Location</label>
            <button type="submit" name="save" class="btn mt-3" style="width: 100%; background: #D503FF; color: #fff;">Submit</button>
        </div>
    </form>
    <script src="js/bootstrap.bundle.js"></script>
</body>
</html>