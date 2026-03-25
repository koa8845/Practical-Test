<?php

require('conn.php');


$sql = "delete from queue where queueid = :queueid";
$stml = $conn->prepare($sql);
$stml->binParam(':queueid' ,$_GET['queueid']);
 
if($stml->execute()){
    $message = "Successfully delete customer".$_GET['queueid'].".";
}else{
    $message = "fail to delete customer information.";
}
echo $message;
$conn = null;