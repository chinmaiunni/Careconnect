<?php
include("../Assets/Connection/Connection.php");

$chargeId="";
$serviceId="";
$packageId="";
$amount="";

if(isset($_POST['btn_submit']))
{
    $serviceId=$_POST['sel_servicetype'];
    $packageId=$_POST['sel_package'];
    $amount=$_POST['txt_amount'];
    $chargeId=$_POST['txt_id'];

    if($chargeId=="")
    {
        $insQry="INSERT INTO tbl_servicecharge
        (
            service_id,
            package_id,
            amount
        )
        VALUES
        (
            '".$serviceId."',
            '".$packageId."',
            '".$amount."'
        )";

        if($con->query($insQry))
        {
            ?>
            <script>
            alert("Data Inserted");
            window.location="ServiceCharge.php";
            </script>
            <?php
        }
    }
    else
    {
        $upQry="UPDATE tbl_servicecharge SET
        service_id='".$serviceId."',
        package_id='".$packageId."',
        amount='".$amount."'
        WHERE charge_id='".$chargeId."'";

        if($con->query($upQry))
        {
            ?>
            <script>
            alert("Data Updated");
            window.location="ServiceCharge.php";
            </script>
            <?php
        }
    }
}

if(isset($_GET['did']))
{
    $delQry="DELETE FROM tbl_servicecharge
             WHERE charge_id='".$_GET['did']."'";

    if($con->query($delQry))
    {
        ?>
        <script>
        alert("Data Deleted");
        window.location="ServiceCharge.php";
        </script>
        <?php
    }
}

if(isset($_GET['eid']))
{
    $selQry="SELECT * FROM tbl_servicecharge
             WHERE charge_id='".$_GET['eid']."'";

    $result=$con->query($selQry);
    $row=$result->fetch_assoc();

    $chargeId=$row['charge_id'];
    $serviceId=$row['service_id'];
    $packageId=$row['package_id'];
    $amount=$row['amount'];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Service Charge</title>
<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>

<form id="form1" name="form1" method="post" action="">

<input type="hidden" name="txt_id" value="<?php echo $chargeId; ?>" />

<table border="1">

<tr>
<td>Service Type</td>
<td>
<select name="sel_servicetype" id="sel_servicetype" required>
<option value="">--Select Service Type--</option>

<?php
$serviceQry="SELECT * FROM tbl_servicetypes";
$serviceResult=$con->query($serviceQry);

while($serviceData=$serviceResult->fetch_assoc())
{
?>
<option value="<?php echo $serviceData['service_id']; ?>"
<?php if($serviceId==$serviceData['service_id']) echo "selected"; ?>>
<?php echo $serviceData['service_type']; ?>
</option>
<?php
}
?>

</select>
</td>
</tr>

<tr>
<td>Package Type</td>
<td>
<select name="sel_package" id="sel_package" required>
<option value="">--Select Package Type--</option>

<?php
$packageQry="SELECT * FROM tbl_package";
$packageResult=$con->query($packageQry);

while($packageData=$packageResult->fetch_assoc())
{
?>
<option value="<?php echo $packageData['package_id']; ?>"
<?php if($packageId==$packageData['package_id']) echo "selected"; ?>>
<?php echo $packageData['package_type']; ?>
</option>
<?php
}
?>

</select>
</td>
</tr>

<tr>
<td>Amount</td>
<td>
<input type="text"
name="txt_amount"
id="txt_amount"
value="<?php echo $amount; ?>"
required />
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

<table border="1">

<tr>
<td>Sl No</td>
<td>Service Type</td>
<td>Package Type</td>
<td>Amount</td>
<td>Action</td>
</tr>

<?php
$i=0;

$selQry="SELECT * FROM tbl_servicecharge sc
INNER JOIN tbl_servicetypes s
ON sc.service_id=s.service_id
INNER JOIN tbl_package p
ON sc.package_id=p.package_id";

$result=$con->query($selQry);

while($row=$result->fetch_assoc())
{
$i++;
?>

<tr>
<td><?php echo $i; ?></td>
<td><?php echo $row['service_type']; ?></td>
<td><?php echo $row['package_type']; ?></td>
<td><?php echo $row['amount']; ?></td>
<td>
<a href="ServiceCharge.php?did=<?php echo $row['charge_id']; ?>">
Delete
</a>
||
<a href="ServiceCharge.php?eid=<?php echo $row['charge_id']; ?>">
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