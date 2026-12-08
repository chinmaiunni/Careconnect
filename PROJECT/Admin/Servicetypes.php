<?php
include("../Assets/Connection/Connection.php");

$serviceType="";
$serviceId="";

if(isset($_POST['btn_submit']))
{
    $serviceType=$_POST['txt_servicetype'];
    $serviceId=$_POST['txt_id'];

    if($serviceId=="")
    {
        $insQry="INSERT INTO tbl_servicetypes(service_type)
                 VALUES('".$serviceType."')";

        if($con->query($insQry))
        {
            ?>
            <script>
                alert("Data Inserted..!");
                window.location="Servicetypes.php";
            </script>
            <?php
        }
    }
    else
    {
        $upQry="UPDATE tbl_servicetypes
                SET service_type='".$serviceType."'
                WHERE service_id=".$serviceId;

        if($con->query($upQry))
        {
            ?>
            <script>
                alert("Data Updated..!");
                window.location="Servicetypes.php";
            </script>
            <?php
        }
    }
}

if(isset($_GET['did']))
{
    $delQry="DELETE FROM tbl_servicetypes
             WHERE service_id=".$_GET['did'];

    if($con->query($delQry))
    {
        ?>
        <script>
            alert("Data Deleted..!");
            window.location="Servicetypes.php";
        </script>
        <?php
    }
}

if(isset($_GET['eid']))
{
    $selQry="SELECT * FROM tbl_servicetypes
             WHERE service_id=".$_GET['eid'];

    $editRes=$con->query($selQry);
    $editRow=$editRes->fetch_assoc();

    $serviceId=$editRow['service_id'];
    $serviceType=$editRow['service_type'];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Service Type</title>
<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>

<form id="form1" name="form1" method="post" action="">

<table width="300" border="1">
<tr>
    <td>Service Type</td>
    <td>
        <input type="text"
               name="txt_servicetype"
               id="txt_servicetype"
               value="<?php echo $serviceType; ?>" />

        <input type="hidden"
               name="txt_id"
               value="<?php echo $serviceId; ?>" />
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

<br /><br />

<table width="400" border="1">
<tr>
    <td>Sl No</td>
    <td>Service Type</td>
    <td>Action</td>
</tr>

<?php
$i=0;

$selQry="SELECT * FROM tbl_servicetypes";
$result=$con->query($selQry);

while($row=$result->fetch_assoc())
{
    $i++;
?>
<tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $row['service_type']; ?></td>
    <td>
        <a href="Servicetypes.php?did=<?php echo $row['service_id']; ?>">
            Delete
        </a>

        ||

        <a href="Servicetypes.php?eid=<?php echo $row['service_id']; ?>">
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
