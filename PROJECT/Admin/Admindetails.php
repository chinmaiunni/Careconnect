<?php
include("../Assets/Connection/Connection.php");

$adminName="";
$adminEmail="";
$adminPassword="";
$adminId="";

if(isset($_POST['btn_submit']))
{
    $name=$_POST['txt_name'];
    $email=$_POST['txt_email'];
    $password=$_POST['txt_pwd'];
    $adminId=$_POST['txt_id'];

    if($adminId=="")
    {
        $insQry="INSERT INTO tbl_admindetails(admin_name,admin_email,admin_password)
                 VALUES('".$name."','".$email."','".$password."')";

        if($con->query($insQry))
        {
            ?>
            <script>
                alert("Data Inserted...!!");
                window.location="Admindetails.php";
            </script>
            <?php
        }
    }
    else
    {
        $upQry="UPDATE tbl_admindetails
                SET admin_name='".$name."',
                    admin_email='".$email."',
                    admin_password='".$password."'
                WHERE admin_id=".$adminId;

        if($con->query($upQry))
        {
            ?>
            <script>
                alert("Data Updated...!!");
                window.location="Admindetails.php";
            </script>
            <?php
        }
    }
}

if(isset($_GET['aid']))
{
    $delQry="DELETE FROM tbl_admindetails WHERE admin_id=".$_GET['aid'];

    if($con->query($delQry))
    {
        ?>
        <script>
            alert("Data Deleted..!");
            window.location="Admindetails.php";
        </script>
        <?php
    }
}

if(isset($_GET['eid']))
{
    $selQry="SELECT * FROM tbl_admindetails WHERE admin_id=".$_GET['eid'];

    $editRes=$con->query($selQry);
    $editRow=$editRes->fetch_assoc();

    $adminId=$editRow['admin_id'];
    $adminName=$editRow['admin_name'];
    $adminEmail=$editRow['admin_email'];
    $adminPassword=$editRow['admin_password'];
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin Details</title>
<link rel="stylesheet" href="admin-theme.css" />
</head>

<body>
<form id="form1" name="form1" method="post" action="">

  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td>
        <input type="text" name="txt_name" id="txt_name"
        value="<?php echo $adminName; ?>" required pattern="^[A-Z]+[a-zA-Z ]*$"
        title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter" />
      </td>
    </tr>

    <tr>
      <td>Email</td>
      <td>
        <input type="email" name="txt_email" id="txt_email"
        value="<?php echo $adminEmail; ?>" required />
      </td>
    </tr>

    <tr>
      <td>Password</td>
      <td>
        <input type="password" name="txt_pwd" id="txt_pwd"
        value="<?php echo $adminPassword; ?>" required
        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
        title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" />
      </td>
    </tr>

    <tr>
      <td colspan="2" align="center">
        <input type="hidden" name="txt_id"
        value="<?php echo $adminId; ?>" />

        <input type="submit" name="btn_submit"
        id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>

  <p>&nbsp;</p>

  <table width="300" border="1">
    <tr>
      <td>S No</td>
      <td>Name</td>
      <td>Email</td>
      <td>Action</td>
    </tr>

    <?php
    $selQry="SELECT * FROM tbl_admindetails";
    $result=$con->query($selQry);
    $i=0;

    while($row=$result->fetch_assoc())
    {
        $i++;
    ?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row['admin_name']; ?></td>
      <td><?php echo $row['admin_email']; ?></td>
      <td>
        <a href="Admindetails.php?aid=<?php echo $row['admin_id']; ?>">Delete</a>
        ||
        <a href="Admindetails.php?eid=<?php echo $row['admin_id']; ?>">Edit</a>
      </td>
    </tr>
    <?php
    }
    ?>
  </table>

</form>
</body>
</html>
