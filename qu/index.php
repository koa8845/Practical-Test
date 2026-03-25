<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <title>037 takonkan</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12"> <br>
                <h3>รายชื่อผู้ป่วย <a href="addDD.php" class="btn btn-info float-end">+เพิ่มข้อมูล</a> </h3>
                <table class="table table-striped  table-hover table-responsive table-bordered">
                    <thead align="center">
                        <tr>
                            <th width="10%">วันที่จองคิว</th>
                            <th width="10%">รหัสคิว</th>
                            <th width="20%">ชื่อนาม-สกุล</th>
                            <th width="10%">เพศ</th>
                            <th width="10%">รูปภาพ</th>
                            <th width="35%">สถานะการรักษา</th>
                            <th width="5%">แก้ไข</th>
                            <th width="5%">ลบ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require 'conn.php';
                        $sql = "SELECT *FROM queue";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();
                        $result = $stmt->fetchAll();
                        foreach ($result as $r) { ?>
                            <tr>
                                <td><?= $r['queue_date'] ?></td>
                                <td><?= $r['queue_id'] ?></td>
                                <td><?= $r['Name'] ?></td>
                                <td><?= $r['gender'] ?></td>
                                <td><?= $r['Image'] ?></td>
                                <td><?= $r['queue_status'] ?></td>
                                <td><a href="update.php?queue_id=<?= $r['queue_id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a></td>
                                <td><a href="deleteu.php?queueid=<?= $r['queueid'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบข้อมูล !!');">ลบ</a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>