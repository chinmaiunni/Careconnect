<?php
include("../Assets/Connection/Connection.php");
$districtName="";
$districtId="";
if(isset($_POST['btn_submit']))
{
    $district = $_POST['txt_district'];
	$districtId=$_POST['txt_id'];
	if($districtId=="")
	{
	$insQry="insert into tbl_district(district_name)values('".$district."')";
	if($con->query($insQry)){
		?>
		<script>
		 		alert("Data Inserted..!");
				window.location="District.php";
        </script>
		
		<?php 
	}
	}
	else
	{
		$upQry="UPDATE tbl_district SET district_name='".$district."' WHERE district_id=".$districtId;
		if($con->query($upQry)){
		?>
		<script>
		 		alert("Data Updated..!");
				window.location="District.php";
        </script>
        <?php
	}
	}
}

if(isset($_GET['did']))
{
	$delQry="DELETE FROM tbl_district where district_id=".$_GET['did'];
	if($con->query($delQry)){
		?>
		<script>
		 		alert("Data Deleted..!");
				window.location="District.php";
        </script>
        <?php
	}
}
if(isset($_GET['eid']))
{
	$selQry="select *from tbl_district where district_id=".$_GET['eid'];
	$editRes=$con->query($selQry);
	$editRow=$editRes->fetch_assoc();
	$districtId=$editRow['district_id'];
	$districtName=$editRow['district_name'];
}
	
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>District</td>
      <td><label for="txt_district"></label>
	<input type="text" name="txt_district" id="txt_district" value="<?php echo $districtName; ?>" />
     <input type="hidden" name="txt_id" value="<?php echo $districtId?>"/>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="303" border="1">
    <tr>
      <td>S No.</td>
      <td>District Name</td>
      <td>Action</td>
    </tr>
    <?php
	
	$selQry="select *from tbl_district";
	$result=$con->query($selQry);
	$i=0;
	while($row=$result->fetch_assoc())
	{
		$i++;
	?>
     <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row['district_name']; ?></td>
      <td>
      <a href="District.php?did=<?php echo $row['district_id']?>">Delete</a> ||
      <a href="District.php?eid=<?php echo $row['district_id']?>">Edit</a>
      </td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>