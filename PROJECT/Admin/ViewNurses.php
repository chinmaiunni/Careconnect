<?php
include('../Assets/Connection/Connection.php');

if(isset($_GET["acID"]))
{
	$upQry="update tbl_homenurse set nurse_status='1' where nurse_id='".$_GET["acID"]."'";
	if($con->query($upQry))
	{
		?>
		<script>
		alert('Accepted');
		window.location="ViewNurses.php";
		</script>
		<?php
	}
}

if(isset($_GET["rejID"]))
{
	$upQry="update tbl_homenurse set nurse_status='2' where nurse_id='".$_GET["rejID"]."'";
	if($con->query($upQry))
	{
		?>
		<script>
		alert('Rejected');
		window.location="ViewNurses.php";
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
<title>View Nurses</title>
<link rel="stylesheet" href="admin-theme.css" />
<style>
.nurse-page{width:100%;max-width:100%}
.nurse-page h3{margin:0 0 14px}
.nurse-section{margin-bottom:34px}
.nurse-table-wrap{width:100%;max-width:100%;overflow-x:auto;border:1px solid rgba(26,122,110,.13);border-radius:20px;background:#fff;box-shadow:0 15px 35px rgba(19,62,55,.07)}
.nurse-table-wrap table{width:100%!important;min-width:1440px;margin:0!important;border:0!important;border-radius:0!important;box-shadow:none!important}
.nurse-table-wrap th,.nurse-table-wrap td{white-space:nowrap}
.nurse-table-wrap td:nth-child(12){max-width:220px;white-space:normal}
.nurse-table-wrap img{display:block}
.nurse-table-wrap a{white-space:nowrap}
</style>
</head>

<body>

<div class="nurse-page">
<section class="nurse-section">
<h3>Home Nurse List (New)</h3>
<div class="nurse-table-wrap"><table border="1">
<tr>
<th>SLNo</th>
<th>Name</th>
<th>Gender</th>
<th>DOB</th>
<th>Date of Joining</th>
<th>Email</th>
<th>Contact</th>
<th>Qualification</th>
<th>Experience</th>
<th>District</th>
<th>Place</th>
<th>Address</th>
<th>Photo</th>
<th>Proof</th>
<th>Action</th>
</tr>

<?php
$i=0;

$sel="SELECT * FROM tbl_homenurse n
INNER JOIN tbl_login l ON n.login_id=l.login_id
INNER JOIN tbl_place p ON n.place_id=p.place_id
INNER JOIN tbl_district d ON p.district_id=d.district_id
WHERE nurse_status='0'";

$row=$con->query($sel);

while($data=$row->fetch_assoc())
{
$i++;
?>

<tr>
<td><?php echo $i; ?></td>
<td><?php echo $data['nurse_name']; ?></td>
<td><?php echo $data['nurse_gender']; ?></td>
<td><?php echo $data['nurse_dob']; ?></td>
<td><?php echo $data['nurse_doj']; ?></td>
<td><?php echo $data['login_email']; ?></td>
<td><?php echo $data['nurse_contact']; ?></td>
<td><?php echo $data['nurse_qualification']; ?></td>
<td><?php echo $data['nurse_experience']; ?></td>
<td><?php echo $data['district_name']; ?></td>
<td><?php echo $data['place_name']; ?></td>
<td><?php echo $data['nurse_address']; ?></td>
<td>
<img src="../Assets/File/HomeNurse/<?php echo $data['nurse_photo']; ?>" width="50" height="50" />
</td>
<td>
<a href="../Assets/File/NurseProof/<?php echo $data['nurse_proof']; ?>" target="_blank">
View Proof
</a>
</td>
<td>
<a href="ViewNurses.php?acID=<?php echo $data['nurse_id']; ?>">Accept</a> /
<a href="ViewNurses.php?rejID=<?php echo $data['nurse_id']; ?>">Reject</a>
</td>
</tr>

<?php
}
?>
</table></div></section>

<section class="nurse-section">
<h3>Home Nurse List (Accepted)</h3>
<div class="nurse-table-wrap"><table border="1">
<tr>
<th>SLNo</th>
<th>Name</th>
<th>Gender</th>
<th>DOB</th>
<th>Date of Joining</th>
<th>Email</th>
<th>Contact</th>
<th>Qualification</th>
<th>Experience</th>
<th>District</th>
<th>Place</th>
<th>Address</th>
<th>Photo</th>
<th>Proof</th>
<th>Action</th>
</tr>

<?php
$i=0;

$sel="SELECT * FROM tbl_homenurse n
INNER JOIN tbl_login l ON n.login_id=l.login_id
INNER JOIN tbl_place p ON n.place_id=p.place_id
INNER JOIN tbl_district d ON p.district_id=d.district_id
WHERE nurse_status='1'";

$row=$con->query($sel);

while($data=$row->fetch_assoc())
{
$i++;
?>

<tr>
<td><?php echo $i; ?></td>
<td><?php echo $data['nurse_name']; ?></td>
<td><?php echo $data['nurse_gender']; ?></td>
<td><?php echo $data['nurse_dob']; ?></td>
<td><?php echo $data['nurse_doj']; ?></td>
<td><?php echo $data['login_email']; ?></td>
<td><?php echo $data['nurse_contact']; ?></td>
<td><?php echo $data['nurse_qualification']; ?></td>
<td><?php echo $data['nurse_experience']; ?></td>
<td><?php echo $data['district_name']; ?></td>
<td><?php echo $data['place_name']; ?></td>
<td><?php echo $data['nurse_address']; ?></td>
<td>
<img src="../Assets/File/HomeNurse/<?php echo $data['nurse_photo']; ?>" width="50" height="50" />
</td>
<td>
<a href="../Assets/File/NurseProof/<?php echo $data['nurse_proof']; ?>" target="_blank">
View Proof
</a>
</td>
<td>
<a href="ViewNurses.php?rejID=<?php echo $data['nurse_id']; ?>">Reject</a>
</td>
</tr>

<?php
}
?>
</table></div></section>

<section class="nurse-section">
<h3>Home Nurse List (Rejected)</h3>
<div class="nurse-table-wrap"><table border="1">
<tr>
<th>SLNo</th>
<th>Name</th>
<th>Gender</th>
<th>DOB</th>
<th>Date of Joining</th>
<th>Email</th>
<th>Contact</th>
<th>Qualification</th>
<th>Experience</th>
<th>District</th>
<th>Place</th>
<th>Address</th>
<th>Photo</th>
<th>Proof</th>
<th>Action</th>
</tr>

<?php
$i=0;

$sel="SELECT * FROM tbl_homenurse n
INNER JOIN tbl_login l ON n.login_id=l.login_id
INNER JOIN tbl_place p ON n.place_id=p.place_id
INNER JOIN tbl_district d ON p.district_id=d.district_id
WHERE nurse_status='2'";

$row=$con->query($sel);

while($data=$row->fetch_assoc())
{
$i++;
?>

<tr>
<td><?php echo $i; ?></td>
<td><?php echo $data['nurse_name']; ?></td>
<td><?php echo $data['nurse_gender']; ?></td>
<td><?php echo $data['nurse_dob']; ?></td>
<td><?php echo $data['nurse_doj']; ?></td>
<td><?php echo $data['login_email']; ?></td>
<td><?php echo $data['nurse_contact']; ?></td>
<td><?php echo $data['nurse_qualification']; ?></td>
<td><?php echo $data['nurse_experience']; ?></td>
<td><?php echo $data['district_name']; ?></td>
<td><?php echo $data['place_name']; ?></td>
<td><?php echo $data['nurse_address']; ?></td>
<td>
<img src="../Assets/File/HomeNurse/<?php echo $data['nurse_photo']; ?>" width="50" height="50" />
</td>
<td>
<a href="../Assets/File/NurseProof/<?php echo $data['nurse_proof']; ?>" target="_blank">
View Proof
</a>
</td>
<td>
<a href="ViewNurses.php?acID=<?php echo $data['nurse_id']; ?>">Accept</a>
</td>
</tr>

<?php
}
?>
</table></div></section>
</div>

</body>
</html>
