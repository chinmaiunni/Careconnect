<?php
session_start();
include('../Assets/Connection/Connection.php');

if(isset($_POST["btn_cpwd"]))
{
    $admin="select * from tbl_admindetails a
            inner join tbl_login l on a.login_id=l.login_id
            where a.admin_id='".$_SESSION['aid']."'";
    $resadmin=$con->query($admin);
    $data=$resadmin->fetch_assoc();

    $dbpass=$data['login_password'];
    $old=$_POST['txt_opwd'];
    $new=$_POST['txt_npwd'];
    $re=$_POST['txt_rpwd'];

    if($dbpass==$old)
    {
        if($new==$re)
        {
            $updQry="update tbl_login
                     set login_password='".$new."'
                     where login_id='".$data['login_id']."'";

            if($con->query($updQry))
            {
                ?>
                <script>
                alert("Password Changed Successfully");
                window.location="MyProfile.php";
                </script>
                <?php
            }
            else
            {
                ?>
                <script>
                alert("Error");
                </script>
                <?php
            }
        }
        else
        {
            ?>
            <script>
            alert("New Password and Confirm Password Mismatch");
            </script>
            <?php
        }
    }
    else
    {
        ?>
        <script>
        alert("Old Password Incorrect");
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
<title>Change Password</title>
<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>

<form id="form1" name="form1" method="post" action="">
<table border="1" align="center">

<tr>
<td colspan="2" align="center">
<h3>Change Password</h3>
</td>
</tr>

<tr>
<td>Old Password</td>
<td>
<input type="password" name="txt_opwd" id="txt_opwd" required />
</td>
</tr>

<tr>
<td>New Password</td>
<td>
<input type="password" name="txt_npwd" id="txt_npwd" required />
</td>
</tr>

<tr>
<td>Confirm Password</td>
<td>
<input type="password" name="txt_rpwd" id="txt_rpwd" required />
</td>
</tr>

<tr>
<td colspan="2" align="center">
<input type="submit" name="btn_cpwd" id="btn_cpwd" value="Change Password" />
<input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" />
</td>
</tr>

</table>
</form>

</body>
</html>
