<?php
session_start();
include("../Assets/Connection/Connection.php");

if(!isset($_SESSION['aid']))
{
    header("location:../Guest/Login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Medicine Orders</title>
<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>

<h2 align="center">Medicine Orders</h2>

<table border="1" align="center" cellpadding="10">

<tr>
<td>Sl No</td>
<td>User Name</td>
<td>Pharmacy</td>
<td>Medicine</td>
<td>User Message</td>
<td>Prescription</td>
<td>Request Date</td>
<td>Amount</td>
<td>Payment Method</td>
<td>Reply / Delivery Note</td>
<td>Status</td>
</tr>

<?php
$i=0;

$selQry="select * from tbl_pharmacyrequest r
inner join tbl_newuser u on r.user_id=u.user_id
inner join tbl_pharmacy p on r.pharmacy_id=p.pharmacy_id
order by r.request_id desc";

$result=$con->query($selQry);

while($row=$result->fetch_assoc())
{
    $i++;

    if($row['request_status']==0)
    {
        $status="Waiting for Pharmacy";
    }
    else if($row['request_status']==1)
    {
        $status="Accepted - Waiting for Payment";
    }
    else if($row['request_status']==2)
    {
        $status="Cancelled by Pharmacy";
    }
    else if($row['request_status']==3)
    {
        $status="Cash On Delivery - Ready for Delivery";
    }
    else if($row['request_status']==4)
    {
        $status="Paid Online - Ready for Delivery";
    }
    else if($row['request_status']==5)
    {
        $status="Delivered";
    }
    else
    {
        $status="Unknown";
    }
?>

<tr>
<td><?php echo $i; ?></td>
<td><?php echo $row['user_name']; ?></td>
<td><?php echo $row['pharmacy_name']; ?></td>
<td><?php echo $row['request_medicine']; ?></td>
<td><?php echo $row['request_message']; ?></td>

<td>
<a href="../Assets/File/Prescription/<?php echo $row['request_prescription']; ?>" target="_blank">
View Prescription
</a>
</td>

<td><?php echo $row['request_date']; ?></td>
<td>Rs. <?php echo $row['request_amount']; ?></td>

<td>
<?php
if($row['payment_method']=="")
{
    echo "-";
}
else
{
    echo $row['payment_method'];
}
?>
</td>

<td>
<?php
if($row['request_status']==5)
{
    echo "Delivered successfully. OTP verified with customer.";
}
else if($row['request_status']==3 || $row['request_status']==4)
{
    echo "Order is ready for delivery. Waiting for OTP confirmation.";
}
else if($row['request_reply']=="")
{
    echo "-";
}
else
{
    echo $row['request_reply'];
}
?>
</td>

<td><?php echo $status; ?></td>
</tr>

<?php
}

if($i==0)
{
?>
<tr>
<td colspan="11" align="center">No medicine orders found</td>
</tr>
<?php
}
?>

</table>

<br>

<center>
<a href="Homepage.php">Back</a>
</center>

</body>
</html>
