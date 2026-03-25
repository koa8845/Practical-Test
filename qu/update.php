<?php
require "conn.php";
$sql = "SELECT *
    FROM queue
$stmt_queue = $conn->prepare($sql);
$stmt_queue->bindParam(':CID', $_GET['queue_id']);
$stmt_queue->execute();
$result_queuer = $stmt_queue->fetch(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>updatecustomer.php</title>

</head>


<body>
    <h2>แก้ไขมูลลูกค้าเข้าฐานข้อมูล1<h2>
            <form action="udcdatebase.php" method="POST">
                <form>
                    <label>รหัสลูกค้า: </label>
                    <input type="text" placeholder="กรุณากรอกรหัสคิว" name="queueID" value="<?php echo $result_queue['queueid'] ?>">
                    <br> <br>
                    <label>ชื่อ นามสกุล: </label>
                    <input type="text" name="Name" class="form-control" value="<?= $result_queue['name'] ?>">
                    <br> <br>
                    <label>วันเกิด: </label>
                    <input type="date" placeholder="กรุณากรอกเพศ" name="Gender" value="<?= $result_queue['gender'] ?>">
                    <br> <br>
                    <label>ยอดหนี้: </label>
                    <input type="number" placeholder="กรุณากรอกสถานะคิว" name="queue_status" value="<?= $result_queue['queue_status'] ?>">
                    <br> <br>
                    <label>กรุณาเลือกวัน: </label>
                    <select name="queue_date" id="queue_date">


                    </select>
                    <br> <br>
                    <input type="submit">
                </form>
</body>

</html>