<?php
session_start();
include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Bookings</title>
<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>

<h2 align="center">All Bookings</h2>

<table border="1" align="center" cellpadding="10">

<tr>
<td>Sl No</td>
<td>User Name</td>
<td>Home Nurse</td>
<td>Service Type</td>
<td>Package Type</td>
<td>Booking Days</td>
<td>Booking Amount</td>
<td>Advance Amount</td>
<td>Status</td>
</tr>

<?php
$i=0;

$selQry="select * from tbl_booking b
inner join tbl_newuser u on b.user_id=u.user_id
inner join tbl_homenurse h on b.nurse_id=h.nurse_id
inner join tbl_servicetypes s on b.service_id=s.service_id
inner join tbl_package p on b.package_id=p.package_id
order by b.booking_id desc";

$result=$con->query($selQry);

while($row=$result->fetch_assoc())
{
    $i++;

    if($row['booking_status']==0)
    {
        $status="Pending";
    }
    else if($row['booking_status']==1)
    {
        $status="Accepted";
    }
    else if($row['booking_status']==2)
    {
        $status="Rejected";
    }
    else if($row['booking_status']==3)
    {
        $status="Advance Paid";
    }
    else if($row['booking_status']==4)
    {
        $status="Service Completed";
    }
    else if($row['booking_status']==5)
    {
        $status="Completed / Booking Closed";
    }
    else if($row['booking_status']==6)
    {
        $status="Cancelled by User";
    }
    else
    {
        $status="Unknown";
    }
?>

<tr>

<td><?php echo $i; ?></td>

<td><?php echo $row['user_name']; ?></td>

<td><?php echo $row['nurse_name']; ?></td>

<td><?php echo $row['service_type']; ?></td>

<td><?php echo $row['package_type']; ?></td>

<td><?php echo $row['booking_days']; ?></td>

<td>₹ <?php echo $row['booking_amount']; ?></td>

<td>₹ <?php echo $row['booking_advance']; ?></td>


<td><?php echo $status; ?></td>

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
