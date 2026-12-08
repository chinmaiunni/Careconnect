<?php
session_start();
include('../Assets/Connection/Connection.php');
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User List</title>
<link rel="stylesheet" href="admin-theme.css" />
<style>
.user-list-page{width:100%;max-width:100%}.user-table-wrap{width:100%;max-width:100%;overflow-x:auto;border:1px solid rgba(26,122,110,.13);border-radius:20px;background:#fff;box-shadow:0 15px 35px rgba(19,62,55,.07)}.user-table-wrap table{width:100%!important;min-width:720px;margin:0!important;border:0!important;border-radius:0!important;box-shadow:none!important}.user-table-wrap td:last-child{min-width:260px;white-space:normal}
</style>
</head>

<body>

<div class="user-list-page"><h2>User List</h2>
<div class="user-table-wrap"><table border="1" align="center" cellpadding="10">

<tr>
<td>Sl No</td>
<td>Name</td>
<td>Email</td>
<td>Contact</td>
<td>Address</td>
</tr>

<?php
$i=0;

$selQry="select u.*, l.login_email from tbl_newuser u
left join tbl_login l on u.login_id=l.login_id";
$result=$con->query($selQry);

while($row=$result->fetch_assoc())
{
    $i++;
?>

<tr>
<td><?php echo $i; ?></td>
<td><?php echo $row['user_name']; ?></td>
<td><?php echo $row['login_email']; ?></td>
<td><?php echo $row['user_contact']; ?></td>
<td><?php echo $row['user_address']; ?></td>
</tr>

<?php
}
?>

</table></div>

<br>

</div>

</body>
</html>
