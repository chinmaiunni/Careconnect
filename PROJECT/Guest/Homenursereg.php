<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST["btn_submit"]))
{
    $Name=trim($_POST['txt_name']);
    $Gender=$_POST['radio'];
    $Dob=$_POST['txt_date'];
    $Doj=$_POST['txt_joiningdate'];
    $Email=trim($_POST['txt_email']);
    $Contact=trim($_POST['txt_contact']);
    $Address=trim($_POST['txt_address']);
    $Place=$_POST['sel_place'];
    $Qualification=trim($_POST['txt_qualification']);
    $Experience=trim($_POST['txt_exp']);
    $Password=$_POST['txt_password'];
    $Cpassword=$_POST['txt_cpassword'];

    if($Password != $Cpassword)
    {
        ?>
        <script>
            alert("Password Mismatch");
        </script>
        <?php
    }
    else
    {
        $Photo=$_FILES['file_photo']['name'];
        $PhotoTmp=$_FILES['file_photo']['tmp_name'];
        $PhotoExt=strtolower(pathinfo($Photo,PATHINFO_EXTENSION));

        $Proof=$_FILES['file_proof']['name'];
        $ProofTmp=$_FILES['file_proof']['tmp_name'];
        $ProofExt=strtolower(pathinfo($Proof,PATHINFO_EXTENSION));

            $checkQry="select * from tbl_login where login_email='".$Email."'";
            $checkResult=$con->query($checkQry);

            $checkContactQry="select * from tbl_homenurse where nurse_contact='".$Contact."'";
            $checkContactResult=$con->query($checkContactQry);

            if($checkResult->num_rows>0 || $checkContactResult->num_rows>0)
            {
                ?>
                <script>
                    alert("Email or contact number already registered");
                </script>
                <?php
            }
            else
            {
                $Photo="Nurse_".time().".".$PhotoExt;
                $Proof="NurseProof_".time().".".$ProofExt;

                $con->begin_transaction();

                $insLogin="insert into tbl_login
                (
                    login_email,
                    login_password,
                    login_type
                )
                values
                (
                    '".$Email."',
                    '".$Password."',
                    'Nurse'
                )";

                if($con->query($insLogin))
                {
                    $loginId=$con->insert_id;

                    move_uploaded_file($PhotoTmp,"../Assets/File/HomeNurse/".$Photo);
                    move_uploaded_file($ProofTmp,"../Assets/File/NurseProof/".$Proof);

                    $insQry="INSERT INTO tbl_homenurse
                    (
                        nurse_name,
                        nurse_gender,
                        nurse_dob,
                        nurse_doj,
                        nurse_contact,
                        nurse_address,
                        place_id,
                        nurse_qualification,
                        nurse_experience,
                        nurse_proof,
                        nurse_photo,
                        nurse_status,
                        login_id
                    )
                    VALUES
                    (
                        '".$Name."',
                        '".$Gender."',
                        '".$Dob."',
                        '".$Doj."',
                        '".$Contact."',
                        '".$Address."',
                        '".$Place."',
                        '".$Qualification."',
                        '".$Experience."',
                        '".$Proof."',
                        '".$Photo."',
                        '0',
                        '".$loginId."'
                    )";

                    if($con->query($insQry))
                    {
                        $con->commit();
                        ?>
                        <script>
                            alert("Registration Successful. Please wait for admin approval");
                            window.location="Login.php";
                        </script>
                        <?php
                    }
                    else
                    {
                        $con->rollback();
                        ?>
                        <script>
                            alert("Registration Failed");
                        </script>
                        <?php
                    }
                }
                else
                {
                    $con->rollback();
                    ?>
                    <script>
                        alert("Registration Failed");
                    </script>
                    <?php
                }
            }
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Home Nurse Registration</title>
<style>
body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:linear-gradient(135deg,#edf8f6,#f7fbff);
    color:#183633;
}

.register-header{
    width:760px;
    margin:35px auto 15px;
    text-align:center;
}

.register-header span{
    display:inline-block;
    background:#dff4ef;
    color:#13796d;
    padding:7px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:bold;
}

.register-header h2{
    margin:14px 0 6px;
    color:#123f39;
}

.register-header p{
    margin:0;
    color:#607370;
}

.register-header a{
    color:#13796d;
    text-decoration:none;
    font-weight:bold;
}

form{
    width:760px;
    margin:0 auto 40px;
    background:#ffffff;
    padding:26px;
    border-radius:14px;
    box-shadow:0 18px 45px rgba(31,75,70,0.14);
}

table{
    width:100%;
    border:none;
    border-collapse:separate;
    border-spacing:0 12px;
}

td{
    border:none;
    padding:7px;
    vertical-align:middle;
}

td:first-child{
    width:230px;
    font-weight:bold;
    color:#234b46;
}

input[type=text],
input[type=email],
input[type=password],
input[type=date],
input[type=number],
input[type=file],
select,
textarea{
    width:100%;
    padding:11px;
    border:1px solid #c9deda;
    border-radius:8px;
    box-sizing:border-box;
    font-size:14px;
}

textarea{
    min-height:85px;
    resize:vertical;
}

input[type=submit],
input[type=reset]{
    border:none;
    padding:11px 22px;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

input[type=submit]{
    background:#13796d;
    color:#ffffff;
}

input[type=reset]{
    background:#e8f1ef;
    color:#244a45;
}
</style>
</head>

<body>

<div class="register-header">
    <span>Home Nurse Registration</span>
    <h2>Join CareConnect as a Home Nurse</h2>
    <p>Registration will be reviewed by admin. Already registered? <a href="Login.php">Login here</a></p>
</div>

<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">

<table width="500" border="1">

<tr>
<td>Full Name</td>
<td>
<input type="text" name="txt_name" id="txt_name" required pattern="^[A-Z][a-zA-Z ]*$" title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter" />
</td>
</tr>

<tr>
<td>Gender</td>
<td>
<input type="radio" name="radio" value="Male" required /> Male
<input type="radio" name="radio" value="Female" required /> Female
</td>
</tr>

<tr>
<td>Date Of Birth</td>
<td>
<input type="date" name="txt_date" id="txt_date" required />
</td>
</tr>

<tr>
<td>Date Of Joining</td>
<td>
<input type="date" name="txt_joiningdate" id="txt_joiningdate" required />
</td>
</tr>

<tr>
<td>Email</td>
<td>
<input type="email" name="txt_email" id="txt_email" required />
</td>
</tr>

<tr>
<td>Contact</td>
<td>
<input type="text" name="txt_contact" id="txt_contact" required pattern="[7-9]{1}[0-9]{9}" maxlength="10" title="Phone number with 7-9 and remaing 9 digit with 0-9" />
</td>
</tr>

<tr>
<td>District</td>
<td>
<select name="sel_district" id="sel_district" onChange="getPlace(this.value)" required>
<option value="">--Select District--</option>

<?php
$selDistrict="select * from tbl_district";
$resDistrict=$con->query($selDistrict);

while($rowDistrict=$resDistrict->fetch_assoc())
{
?>
<option value="<?php echo $rowDistrict['district_id']; ?>">
<?php echo $rowDistrict['district_name']; ?>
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
<select name="sel_place" id="sel_place" required>
<option value="">--Select Place--</option>
</select>
</td>
</tr>

<tr>
<td>Address</td>
<td>
<textarea name="txt_address" id="txt_address" cols="45" rows="5" required></textarea>
</td>
</tr>

<tr>
<td>Qualification</td>
<td>
<input type="text" name="txt_qualification" id="txt_qualification" required />
</td>
</tr>

<tr>
<td>Experience</td>
<td>
<input type="number" name="txt_exp" id="txt_exp" min="0" max="60" required />
</td>
</tr>

<tr>
<td>Password</td>
<td>
<input type="password" name="txt_password" id="txt_password" required minlength="6" title="Password must contain minimum 6 characters" />
</td>
</tr>

<tr>
<td>Confirm Password</td>
<td>
<input type="password" name="txt_cpassword" id="txt_cpassword" required />
</td>
</tr>

<tr>
<td>Photo</td>
<td>
<input type="file" name="file_photo" id="file_photo" accept=".jpg,.jpeg,.png" required />
</td>
</tr>

<tr>
<td>Nursing Certificate / Registration Proof</td>
<td>
<input type="file" name="file_proof" id="file_proof" accept=".jpg,.jpeg,.png,.pdf" required />
</td>
</tr>

<tr>
<td colspan="2" align="center">
<input type="submit" name="btn_submit" id="btn_submit" value="Register" />
<input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" />
</td>
</tr>

</table>

</form>

<script src="../Assets/JQ/jQuery.js"></script>

<script>
function getPlace(did)
{
    $.ajax({
        url:"../Assets/AjaxPages/AjaxPlace.php?did="+did,
        success:function(result)
        {
            $("#sel_place").html(result);
        }
    });
}
</script>

</body>
</html>
