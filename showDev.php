<?php
    include "connect.php";
    $sql = "SELECT * FROM device";
    $result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="mystyle.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <title>Show Device</title>
</head>
<body>
    <div class="container-fluid" style="position: relative;">
        <img src="https://cdnb.artstation.com/p/assets/images/images/040/995/371/large/zhuoliang-xu-.jpg?1630465571" id="bgIMG">
    </div>
    <div class="container mt-5" style="position: relative;">
        <a href="index.php" class="btn mb-2" style="background: #D503FF; color: #fff;">+ Add devices</a>
        <table class="table" style="font-family: 'fonttintinver2update';" data-bs-theme="dark">
        <tr>
            <th>ลำดับที่</th>
            <th>ชื่ออุปกรณ์</th>
            <th>ราคาอุปกรณ์</th>
            <th>จำนวน</th>
            <th>สถานที่จัดเก็บอุปกรณ์</th>
            <th>การจัดการ</th>
        </tr>
        <?php
            $i = 1;
    
            while($row = mysqli_fetch_array($result)) {
        ?>
        <tr>
            <td style="width: 60px; text-align: center;"><?php echo $i; ?></td>
            <td><?php echo $row['dev_name']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['amount']; ?></td>
            <td><?php echo $row['location']; ?></td>
            <td>
                <a href="editDev.php?item_id=<?php echo $row['dev_id']?>" class="btn" style="background: gold; color: #000;">Edit</a>
                <a href="delDev.php?item_id=<?php echo $row['dev_id']?>" onclick="return confirm('Are you sure to delete?')" 
                class="btn text-white" style="background: #ff0059ff;">Del</a>
            </td>
        </tr>
        <?php
            $i++;
        }
        ?>
    </table>

    </div>
     <script src="js/bootstrap.bundle.js"></script>
</body>
</html>
