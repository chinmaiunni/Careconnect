<?php
session_start();
include('../Assets/Connection/Connection.php');

$sel="select * from tbl_admindetails a
inner join tbl_login l on a.login_id=l.login_id
where a.admin_id='".$_SESSION['aid']."'";
$row=$con->query($sel);
$data=$row->fetch_assoc();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Profile</title>
<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>

<form id="form1" name="form1" method="post" action="">
<table border="1" align="center" width="500">

<tr>
<td colspan="2" align="center">
<h3>Admin Profile</h3>
</td>
</tr>

<tr>
<td width="338">Name</td>
<td width="146"><?php echo $data['admin_name']; ?></td>
</tr>

<tr>
<td>Email</td>
<td><?php echo $data['login_email']; ?></td>
</tr>

<tr>
<td colspan="2" align="center">
<a href="EditProfile.php">Edit Profile</a> ||
<a href="ChangePassword.php">Change Password</a>
</td>
</tr>

</table>
</form>

</body>
</html>
