<?php
include("../Assets/Connection/Connection.php");

$packageName="";
$packageId="";

if(isset($_POST['btn_submit']))
{
    $package=$_POST['txt_package_type'];
    $packageId=$_POST['txt_id'];

    if($packageId=="")
    {
        $insQry="insert into tbl_package(package_type)
                 values('".$package."')";

        if($con->query($insQry))
        {
            ?>
            <script>
                alert("Data Inserted");
                window.location="Package.php";
            </script>
            <?php
        }
    }
    else
    {
        $upQry="update tbl_package
                set package_type='".$package."'
                where package_id='".$packageId."'";

        if($con->query($upQry))
        {
            ?>
            <script>
                alert("Data Updated");
                window.location="Package.php";
            </script>
            <?php
        }
    }
}

if(isset($_GET['did']))
{
    $delQry="delete from tbl_package
             where package_id='".$_GET['did']."'";

    if($con->query($delQry))
    {
        ?>
        <script>
            alert("Data Deleted");
            window.location="Package.php";
        </script>
        <?php
    }
}

if(isset($_GET['eid']))
{
    $selQry="select * from tbl_package
             where package_id='".$_GET['eid']."'";

    $result=$con->query($selQry);
    $row=$result->fetch_assoc();

    $packageId=$row['package_id'];
    $packageName=$row['package_type'];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Package Type</title>
<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>

<form id="form1" name="form1" method="post" action="">

<table width="200" border="1">

<tr>
<td>Package Type</td>
<td>
<input type="text"
name="txt_package_type"
id="txt_package_type"
value="<?php echo $packageName; ?>" />

<input type="hidden"
name="txt_id"
value="<?php echo $packageId; ?>" />
</td>
</tr>

<tr>
<td colspan="2" align="center">
<input type="submit"
name="btn_submit"
id="btn_submit"
value="Submit" />
</td>
</tr>

</table>

<br />

<table width="300" border="1">

<tr>
<td>Sl No</td>
<td>Package Type</td>
<td>Action</td>
</tr>

<?php
$i=0;

$selQry="select * from tbl_package";
$result=$con->query($selQry);

while($row=$result->fetch_assoc())
{
    $i++;
?>

<tr>
<td><?php echo $i; ?></td>
<td><?php echo $row['package_type']; ?></td>
<td>
<a href="Package.php?did=<?php echo $row['package_id']; ?>">
Delete
</a>
||
<a href="Package.php?eid=<?php echo $row['package_id']; ?>">
Edit
</a>
</td>
</tr>

<?php
}
?>

</table>

</form>

</body>
</html>
