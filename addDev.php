<?php
    include "connect.php";
    $itemName = $_POST['item_name'];
    $itemPrice = $_POST['item_price'];
    $itemAmount = $_POST['item_amount'];
    $itemLocation = $_POST['item_location'];

    if(isset($_POST['save']) ) {
        $sql = "INSERT INTO device(dev_name, price, amount, location) 
        VALUES('$itemName','$itemPrice','$itemAmount','$itemLocation') ";
        $result = $conn->query($sql);
        echo "<script>
        alert('Insert Completed!')
        window.location.href='showDev.php'
        </script>";
    } else {
        echo "<script>alert('Failed insert')</script>";
    } 
?>