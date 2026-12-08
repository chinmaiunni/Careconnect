<?php
session_start();
include("../Assets/Connection/Connection.php");

$cid=$_GET['cid'];

$selQry="select * from tbl_complaint c
inner join tbl_newuser u on c.user_id=u.user_id
inner join tbl_homenurse h on c.nurse_id=h.nurse_id
where c.complaint_id='".$cid."'";

$result=$con->query($selQry);
$data=$result->fetch_assoc();

if(isset($_POST['btn_submit']))
{
    $reply=$_POST['txt_reply'];

    $updQry="update tbl_complaint set
             complaint_reply='".$reply."',
             complaint_status='1'
             where complaint_id='".$cid."'";

    if($con->query($updQry))
    {
        ?>
        <script>
        alert("Reply Sent Successfully");
        window.location="ViewComplaints.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type"
content="text/html; charset=utf-8" />

<title>Reply Complaint</title>

<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>

<h2 align="center">Reply Complaint</h2>

<form method="post">

<table border="1" align="center" cellpadding="10">

<tr>
<td>User Name</td>
<td><?php echo $data['user_name']; ?></td>
</tr>

<tr>
<td>Home Nurse</td>
<td><?php echo $data['nurse_name']; ?></td>
</tr>

<tr>
<td>Complaint Title</td>
<td><?php echo $data['complaint_title']; ?></td>
</tr>

<tr>
<td>Complaint</td>
<td><?php echo $data['complaint_content']; ?></td>
</tr>

<tr>
<td>Reply</td>
<td>
<textarea name="txt_reply"
rows="5"
cols="40"
required></textarea>
</td>
</tr>

<tr>
<td colspan="2" align="center">
<input type="submit"
name="btn_submit"
value="Send Reply">
</td>
</tr>

</table>

</form>

<br>

<center>
<a href="ViewComplaints.php">Back</a>
</center>

</body>
</html>
