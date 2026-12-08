<?php
session_start();
include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type"
content="text/html; charset=utf-8" />

<title>View Feedback</title>

<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>

<h2 align="center">Website Feedback</h2>

<table border="1" align="center" cellpadding="10">

<tr>

<td>Sl No</td>
<td>User Name</td>
<td>Booking ID</td>
<td>Rating</td>
<td>Feedback</td>
<td>Date</td>

</tr>

<?php

$i=0;

$selQry="select * from tbl_feedback f
inner join tbl_newuser u
on f.user_id=u.user_id
order by f.feedback_id desc";

$result=$con->query($selQry);

while($row=$result->fetch_assoc())
{
    $i++;
?>

<tr>

<td><?php echo $i; ?></td>

<td><?php echo $row['user_name']; ?></td>

<td><?php echo $row['booking_id']; ?></td>

<td>

<?php
echo $row['feedback_rating'];
?> / 5

</td>

<td>

<?php
echo $row['feedback_content'];
?>

</td>

<td>

<?php
echo $row['feedback_date'];
?>

</td>

</tr>

<?php
}
?>

</table>

<br>

<center>

<a href="Homepage.php">
Back
</a>

</center>

</body>

</html>
