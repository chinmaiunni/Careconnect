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

<title>View Complaints</title>

<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>

<h2 align="center">View Complaints</h2>

<table border="1" align="center" cellpadding="10">

<tr>

<td>Sl No</td>
<td>User</td>
<td>Home Nurse</td>
<td>Title</td>
<td>Complaint</td>
<td>Date</td>
<td>Reply</td>
<td>Action</td>

</tr>

<?php

$i=0;

$selQry="select * from tbl_complaint c
inner join tbl_newuser u on c.user_id=u.user_id
inner join tbl_homenurse h on c.nurse_id=h.nurse_id
order by c.complaint_id desc";

$result=$con->query($selQry);

while($row=$result->fetch_assoc())
{
$i++;
?>

<tr>

<td><?php echo $i; ?></td>

<td><?php echo $row['user_name']; ?></td>

<td><?php echo $row['nurse_name']; ?></td>

<td><?php echo $row['complaint_title']; ?></td>

<td><?php echo $row['complaint_content']; ?></td>

<td><?php echo $row['complaint_date']; ?></td>

<td>

<?php

if($row['complaint_reply']=="")
{
echo "Not Replied";
}
else
{
echo $row['complaint_reply'];
}

?>

</td>

<td>

<?php

if($row['complaint_status']==0)
{
?>

<a href="ReplyComplaint.php?cid=<?php echo $row['complaint_id']; ?>">
Reply
</a>

<?php
}
else
{
echo "Completed";
}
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