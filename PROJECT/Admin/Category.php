<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
    $category = $_POST['txt_category'];
	$insQry="insert into tbl_category(category_name)values('".$category."')";
	if($con->query($insQry)){
		?>
		<script>
		 		alert("Data Inserted..!");
				window.location="Category.php";
        </script>
		
		<?php 
	}
}
if(isset($_GET['cid']))
{
	$delQry="DELETE FROM tbl_category where category_id=".$_GET['cid'];
	if($con->query($delQry)){
		?>
		<script>
		 		alert("Data Deleted..!");
				window.location="Category.php";
        </script>
        <?php
	}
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
      <td>Category</td>
      <td><label for="txt_category"></label>
      <input type="text" name="txt_category" id="txt_category" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>S No.</td>
      <td>Category</td>
      <td>Action</td>
    </tr>
    <?php
	
	$selQry="SELECT *FROM tbl_category";
	$result=$con->query($selQry);
	$i=0;
	while($row=$result->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row['category_name'];?></td>
      <td>
      <a href="Category.php?cid=<?php echo $row['category_id'] ?>">Delete</a>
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