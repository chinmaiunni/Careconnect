<?php
session_start();
include('../Assets/Connection/Connection.php');

$sel="select * from tbl_admindetails a
inner join tbl_login l on a.login_id=l.login_id
where a.admin_id='".$_SESSION['aid']."'";
$row=$con->query($sel);
$data=$row->fetch_assoc();

if(isset($_POST['btn_edit']))
{
    $Name=$_POST['txt_name'];
    $Email=$_POST['txt_email'];

    $updQry="update tbl_admindetails set
    admin_name='".$Name."'
    where admin_id='".$_SESSION['aid']."'";

    $updLoginQry="update tbl_login set
    login_email='".$Email."'
    where login_id='".$data['login_id']."'";

    if($con->query($updQry) && $con->query($updLoginQry))
    {
        ?>
        <script>
        alert("Profile Updated Successfully");
        window.location="MyProfile.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile</title>
<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>

<form id="form1" name="form1" method="post" action="">
<table border="1" align="center">

<tr>
<td colspan="2" align="center">
<h3>Edit Profile</h3>
</td>
</tr>

<tr>
<td>Name</td>
<td>
<input type="text" name="txt_name" id="txt_name"
value="<?php echo $data['admin_name']; ?>" required />
</td>
</tr>

<tr>
<td>Email</td>
<td>
<input type="email" name="txt_email" id="txt_email"
value="<?php echo $data['login_email']; ?>" required />
</td>
</tr>

<tr>
<td colspan="2" align="center">
<input type="submit" name="btn_edit" id="btn_edit" value="Update Profile" />
</td>
</tr>

</table>
</form>

</body>
</html>
