<?php
include("../Assets/Connection/Connection.php");

$placeName = "";
$placeId = "";
$districtId = "";

if(isset($_POST['btn_submit']))
{
    $place = $_POST['txt_place'];
    $districtId = $_POST['sel_dist'];
    $placeId = $_POST['txt_id'];

    if($placeId == "")
    {
        $insQry = "INSERT INTO tbl_place(place_name,district_id)
                   VALUES('".$place."','".$districtId."')";

        if($con->query($insQry))
        {
            ?>
            <script>
                alert("Data Inserted..!");
                window.location="Place.php";
            </script>
            <?php
        }
    }
    else
    {
        $upQry = "UPDATE tbl_place
                  SET place_name='".$place."',
                      district_id='".$districtId."'
                  WHERE place_id=".$placeId;

        if($con->query($upQry))
        {
            ?>
            <script>
                alert("Data Updated..!");
                window.location="Place.php";
            </script>
            <?php
        }
    }
}

if(isset($_GET['did']))
{
    $delQry = "DELETE FROM tbl_place WHERE place_id=".$_GET['did'];

    if($con->query($delQry))
    {
        ?>
        <script>
            alert("Data Deleted..!");
            window.location="Place.php";
        </script>
        <?php
    }
}

if(isset($_GET['eid']))
{
    $selQry = "SELECT * FROM tbl_place WHERE place_id=".$_GET['eid'];

    $editRes = $con->query($selQry);
    $editRow = $editRes->fetch_assoc();

    $placeId = $editRow['place_id'];
    $placeName = $editRow['place_name'];
    $districtId = $editRow['district_id'];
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

<input type="hidden" name="txt_id" value="<?php echo $placeId; ?>">

<table width="200" border="1">
  <tr>
    <td>District</td>
    <td>
      <select name="sel_dist" id="sel_dist">
        <option value="">--SELECT DISTRICT--</option>
        <?php
        $selQry="SELECT * FROM tbl_district";
        $result=$con->query($selQry);
        while($row=$result->fetch_assoc())
        {
        ?>
        <option value="<?php echo $row['district_id']; ?>"
        <?php
        if($districtId==$row['district_id'])
        {
            echo "selected";
        }
        ?>>
        <?php echo $row['district_name']; ?>
        </option>
        <?php
        }
        ?>
      </select>
    </td>
  </tr>

  <tr>
    <td>Place</td>
    <td>
      <input type="text" name="txt_place" id="txt_place"
      value="<?php echo $placeName; ?>" />
    </td>
  </tr>

  <tr>
    <td colspan="2" align="center">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
    </td>
  </tr>
</table>

<p>&nbsp;</p>

<table width="274" border="1">
  <tr>
    <td width="29">S No</td>
    <td width="71">District</td>
    <td width="60">Place</td>
    <td width="86">Action</td>
  </tr>

<?php
$selQry = "SELECT * FROM tbl_place p
           INNER JOIN tbl_district d
           ON p.district_id = d.district_id";

$result = $con->query($selQry);
$i = 0;

while($row = $result->fetch_assoc())
{
    $i++;
?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $row['district_name']; ?></td>
    <td><?php echo $row['place_name']; ?></td>
    <td>
      <a href="Place.php?did=<?php echo $row['place_id']; ?>">Delete</a> ||
      <a href="Place.php?eid=<?php echo $row['place_id']; ?>">Edit</a>
    </td>
  </tr>
<?php
}
?>
</table>

</form>