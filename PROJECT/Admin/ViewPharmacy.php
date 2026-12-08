<?php

include('../Assets/Connection/Connection.php');

if(isset($_GET["acID"]))
{
	$upQry="update tbl_pharmacy set pharmacy_status='1' where pharmacy_id='".$_GET["acID"]."'";
    if($con->query($upQry))
	{
		?>
        <script>
		alert('Accepted');
		window.location="ViewPharmacy.php";
		</script>
        <?php
	}
}

if(isset($_GET["rejID"]))
{
	$upQry="update tbl_pharmacy set pharmacy_status='2' where pharmacy_id='".$_GET["rejID"]."'";
    if($con->query($upQry))
	{
		?>
        <script>
		alert('Rejected');
		window.location="ViewPharmacy.php";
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
<title>Verify Pharmacy</title>
<link rel="stylesheet" href="admin-theme.css" />
<style>
.pharmacy-page{width:100%;max-width:100%}.pharmacy-section{margin-bottom:34px}.pharmacy-section h3{margin:0 0 14px}.pharmacy-table-wrap{width:100%;max-width:100%;overflow-x:auto;border:1px solid rgba(26,122,110,.13);border-radius:20px;background:#fff;box-shadow:0 15px 35px rgba(19,62,55,.07)}.pharmacy-table-wrap table{width:100%!important;min-width:1180px;margin:0!important;border:0!important;border-radius:0!important;box-shadow:none!important}.pharmacy-table-wrap th,.pharmacy-table-wrap td{white-space:nowrap}.pharmacy-table-wrap td:nth-child(9){max-width:230px;white-space:normal}.pharmacy-table-wrap img{display:block}.pharmacy-table-wrap a{white-space:nowrap}
</style>
</head>

<body>

<div class="pharmacy-page"><section class="pharmacy-section"><h3>Pharmacy List (New)</h3>
<div class="pharmacy-table-wrap"><table border="1">
<tr>
<th>SLNo</th>
<th>Owner</th>
<th>Pharmacy</th>
<th>Email</th>
<th>Contact</th>
<th>License</th>
<th>District</th>
<th>Place</th>
<th>Address</th>
<th>Photo</th>
<th>Proof</th>
<th>Action</th>
</tr>

<?php
$i=0;
$sel="select * from tbl_pharmacy p
left join tbl_login l on p.login_id=l.login_id
inner join tbl_place pl on p.place_id=pl.place_id
inner join tbl_district d on pl.district_id=d.district_id
where pharmacy_status='0'";

$row=$con->query($sel);

while($data=$row->fetch_assoc())
{
	$i++;
?>
<tr>
<td><?php echo $i ?></td>
<td><?php echo $data['pharmacy_owner'] ?></td>
<td><?php echo $data['pharmacy_name'] ?></td>
<td><?php echo $data['login_email'] ?></td>
<td><?php echo $data['pharmacy_contact'] ?></td>
<td><?php echo $data['pharmacy_license'] ?></td>
<td><?php echo $data['district_name'] ?></td>
<td><?php echo $data['place_name'] ?></td>
<td><?php echo $data['pharmacy_address'] ?></td>
<td>
<img src="../Assets/File/Pharmacy/<?php echo $data['pharmacy_photo'] ?>" width="50" height="50" />
</td>
<td>
<a href="../Assets/File/Proof/<?php echo $data['pharmacy_proof'] ?>">View Proof</a>
</td>
<td>
<a href="ViewPharmacy.php?acID=<?php echo $data['pharmacy_id'] ?>">Accept</a> /
<a href="ViewPharmacy.php?rejID=<?php echo $data['pharmacy_id'] ?>">Reject</a>
</td>
</tr>
<?php
}
?>
</table></div></section>

<section class="pharmacy-section"><h3>Pharmacy List (Accepted)</h3>
<div class="pharmacy-table-wrap"><table border="1">
<tr>
<th>SLNo</th>
<th>Owner</th>
<th>Pharmacy</th>
<th>Email</th>
<th>Contact</th>
<th>License</th>
<th>District</th>
<th>Place</th>
<th>Address</th>
<th>Photo</th>
<th>Proof</th>
<th>Action</th>
</tr>

<?php
$i=0;
$sel="select * from tbl_pharmacy p
left join tbl_login l on p.login_id=l.login_id
inner join tbl_place pl on p.place_id=pl.place_id
inner join tbl_district d on pl.district_id=d.district_id
where pharmacy_status='1'";

$row=$con->query($sel);

while($data=$row->fetch_assoc())
{
	$i++;
?>
<tr>
<td><?php echo $i ?></td>
<td><?php echo $data['pharmacy_owner'] ?></td>
<td><?php echo $data['pharmacy_name'] ?></td>
<td><?php echo $data['login_email'] ?></td>
<td><?php echo $data['pharmacy_contact'] ?></td>
<td><?php echo $data['pharmacy_license'] ?></td>
<td><?php echo $data['district_name'] ?></td>
<td><?php echo $data['place_name'] ?></td>
<td><?php echo $data['pharmacy_address'] ?></td>
<td>
<img src="../Assets/File/Pharmacy/<?php echo $data['pharmacy_photo'] ?>" width="50" height="50" />
</td>
<td>
<a href="../Assets/File/Proof/<?php echo $data['pharmacy_proof'] ?>">View Proof</a>
</td>
<td>
<a href="ViewPharmacy.php?rejID=<?php echo $data['pharmacy_id'] ?>">Reject</a>
</td>
</tr>
<?php
}
?>
</table></div></section>

<section class="pharmacy-section"><h3>Pharmacy List (Rejected)</h3>
<div class="pharmacy-table-wrap"><table border="1">
<tr>
<th>SLNo</th>
<th>Owner</th>
<th>Pharmacy</th>
<th>Email</th>
<th>Contact</th>
<th>License</th>
<th>District</th>
<th>Place</th>
<th>Address</th>
<th>Photo</th>
<th>Proof</th>
<th>Action</th>
</tr>

<?php
$i=0;
$sel="select * from tbl_pharmacy p
left join tbl_login l on p.login_id=l.login_id
inner join tbl_place pl on p.place_id=pl.place_id
inner join tbl_district d on pl.district_id=d.district_id
where pharmacy_status='2'";

$row=$con->query($sel);

while($data=$row->fetch_assoc())
{
	$i++;
?>
<tr>
<td><?php echo $i ?></td>
<td><?php echo $data['pharmacy_owner'] ?></td>
<td><?php echo $data['pharmacy_name'] ?></td>
<td><?php echo $data['login_email'] ?></td>
<td><?php echo $data['pharmacy_contact'] ?></td>
<td><?php echo $data['pharmacy_license'] ?></td>
<td><?php echo $data['district_name'] ?></td>
<td><?php echo $data['place_name'] ?></td>
<td><?php echo $data['pharmacy_address'] ?></td>
<td>
<img src="../Assets/File/Pharmacy/<?php echo $data['pharmacy_photo'] ?>" width="50" height="50" />
</td>
<td>
<a href="../Assets/File/Proof/<?php echo $data['pharmacy_proof'] ?>">View Proof</a>
</td>
<td>
<a href="ViewPharmacy.php?acID=<?php echo $data['pharmacy_id'] ?>">Accept</a>
</td>
</tr>
<?php
}
?>
</table></div></section></div>

</body>
</html>
