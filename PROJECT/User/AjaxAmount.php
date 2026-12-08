<?php
include('../Assets/Connection/Connection.php');

$service=$_GET['sid'];
$days=$_GET['days'];

if($days > 28)
{
    $package=2;
    $months=ceil($days/30);
}
else
{
    $package=1;
}

$sel="select * from tbl_servicecharge
where service_id='".$service."'
and package_id='".$package."'";

$res=$con->query($sel);
$data=$res->fetch_assoc();

if($package==1)
{
    $amount=$data['amount'] * $days;
}
else
{
    $amount=$data['amount'] * $months;
}

echo $amount;
?>