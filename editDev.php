<?php
    include "connect.php";
    $devID = $_REQUEST['item_id'];
    $sql = "SELECT * FROM device WHERE dev_id='$devID'";
    $result = $conn->query($sql);
    $row = mysqli_fetch_array($result);

    if(isset($_POST['save'])) {
        $itemName = $_POST['item_name'];
        $itemPrice = $_POST['item_price'];
        $itemAmount = $_POST['item_amount'];
        $itemLocation = $_POST['item_location'];

        $sql2 = "UPDATE device SET dev_name='$itemName', 
        price=$itemPrice, 
        amount=$itemAmount, 
        location=$itemLocation
        WHERE dev_id='$devID'";
        $result = $conn->query($sql2);

        if(!$result) {
            echo "<script>
                alert('Falied edit')
            </script>";
        } else {
            echo "<script>
                alert('Edit completed!')
                window.location.href='showDev.php'
            </script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="mystyle.css">
</head>

<body>
    <div class="container-fluid" style="position: relative;">
        <img src="https://cdnb.artstation.com/p/assets/images/images/040/995/371/large/zhuoliang-xu-.jpg?1630465571" id="bgIMG">
    </div>
    <form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST" style="width: 450px; border-radius: 15px; padding: 50px; margin-top: 80px; background: #fff;">
        <h2>Edit devices</h2>
        <div class="form-floating mb-3">
            <input type="text" name="item_name" value="<?php echo $row['dev_name']; ?>" class="form-control" id="floatingInput" placeholder="Enter Device name">
            <label for="floatingInput">Device Name</label>
        </div>
        <div class="form-floating">
            <input type="number" name="item_price" value="<?php echo $row['price']; ?>" class="form-control" id="floatingPassword" placeholder="Enter Device price">
            <label for="floatingPassword">Price</label>

            <div class="form-floating mb-3 mt-3">
                <input type="number" name="item_amount" value="<?php echo $row['amount']; ?>" class="form-control" id="floatingInput" placeholder="Enter Device amount">
                <label for="floatingInput">Amount</label>
            </div>
            <div class="form-floating mb-3">
                <input type="number" name="item_location" value="<?php echo $row['location']; ?>" class="form-control" id="floatingInput" placeholder="Enter Device location">
                <label for="floatingInput">Location</label>
                <button type="submit" name="save" class="btn mt-3" style="width: 100%; background: #D503FF; color: #fff;">Confirm</button>
            </div>
    </form>
    <script src="js/bootstrap.bundle.js"></script>
</body>

</html>