<?php 
    include "connect.php";
    $devID = $_REQUEST['item_id'];
    $sql = "DELETE FROM device WHERE dev_id=$devID";
    $result = $conn->query($sql);
    if(!$result) {
        echo "<script>
            alert('Cannot delete')
        </script>";
    } else {
        echo "<script>
            alert('Delete completed')
            window.location.href='showDev.php'
        </script>";
    }
?>