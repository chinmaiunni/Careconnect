<?php
session_start();
include('../Assets/Connection/Connection.php');

$sel="select * from tbl_homenurse n
inner join tbl_login l on n.login_id=l.login_id
where n.nurse_id='".$_SESSION['nid']."'";
$row=$con->query($sel);
$data=$row->fetch_assoc();

if(isset($_POST['btn_edit']))
{
    $Name=$_POST['txt_name'];
    $Email=$_POST['txt_email'];
    $Contact=$_POST['txt_contact'];
    $Address=$_POST['txt_address'];
    $Qualification=$_POST['txt_qualification'];
    $Experience=$_POST['txt_experience'];

    $updQry="update tbl_homenurse set
    nurse_name='".$Name."',
    nurse_contact='".$Contact."',
    nurse_address='".$Address."',
    nurse_qualification='".$Qualification."',
    nurse_experience='".$Experience."'
    where nurse_id='".$_SESSION['nid']."'";

    $updLoginQry="update tbl_login set
    login_email='".$Email."'
    where login_id='".$data['login_id']."'";

    if($con->query($updQry) && $con->query($updLoginQry))
    {
        ?>
        <script>
        alert("Profile Updated Successfully");
        window.location="Myprofile.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CareConnect - Edit Nurse Profile</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="../Assets/Templates/Main/templatemo-622-clearwave.css" />
<style>
body{margin:0;min-height:100vh;font-family:"DM Sans",Arial,sans-serif;color:#173632;background:radial-gradient(circle at 16% 10%, rgba(49,202,179,0.20), transparent 28%),linear-gradient(135deg,#eefaf7 0%,#f8fffd 52%,#e8f6f3 100%);}
.form-page{width:min(760px,calc(100% - 36px));margin:0 auto;padding:54px 0 0;}
.page-title{margin:0 auto 34px;color:#102d29;font-family:"Playfair Display",Georgia,serif;font-size:clamp(2.7rem,5vw,5rem);line-height:0.96;letter-spacing:-0.04em;text-align:center;}
.page-title:before{content:"Nurse Account";width:fit-content;display:flex;margin:0 auto 18px;padding:9px 14px;border-radius:999px;color:#1a7a6e;background:rgba(26,122,110,0.09);font-family:"DM Sans",Arial,sans-serif;font-size:0.86rem;font-weight:800;letter-spacing:0;}
.form-card{border:1px solid rgba(26,122,110,0.13);border-radius:28px;background:rgba(255,255,255,0.88);box-shadow:0 26px 70px rgba(13,30,28,0.12);overflow:hidden;}
.form-head{padding:24px 26px;border-bottom:1px solid rgba(26,122,110,0.10);}
.form-head h3{margin:0;color:#102d29;font-size:1.35rem;}
.form-grid{padding:24px 26px 26px;display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-row{display:grid;gap:8px;}
.full{grid-column:1 / -1;}
label{color:#6b7e7a;font-size:0.75rem;font-weight:800;text-transform:uppercase;letter-spacing:0.06em;}
input,textarea{width:100%;border:1px solid rgba(26,122,110,0.18);border-radius:22px;outline:none;padding:13px 16px;box-sizing:border-box;color:#173632;background:rgba(255,255,255,0.92);font-family:inherit;font-size:0.95rem;font-weight:700;}
input{min-height:46px;border-radius:999px;}
textarea{resize:vertical;min-height:120px;}
input:focus,textarea:focus{border-color:#1a7a6e;box-shadow:0 0 0 4px rgba(26,122,110,0.10);}
.form-actions{display:flex;gap:12px;flex-wrap:wrap;}
.submit-btn,.back-btn{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:0 24px;border-radius:999px;text-decoration:none;font-family:inherit;font-size:0.95rem;font-weight:800;cursor:pointer;}
.submit-btn{border:0;color:#ffffff;background:linear-gradient(135deg,#1a7a6e,#36b9a5);box-shadow:0 18px 34px rgba(26,122,110,0.24);}
.back-btn{color:#1a7a6e;background:rgba(255,255,255,0.82);border:1px solid rgba(26,122,110,0.16);}
@media(max-width:700px){.form-grid{grid-template-columns:1fr;}.full{grid-column:auto;}.form-page{width:min(100% - 24px,760px);padding-top:38px;}}
</style>
</head>
<body>
<?php include("header.php"); ?>

<div class="form-page">
    <h2 class="page-title">Edit Profile</h2>
    <div class="form-card">
        <div class="form-head"><h3>Update Professional Details</h3></div>
        <form method="post" action="">
            <div class="form-grid">
                <div class="form-row">
                    <label for="txt_name">Name</label>
                    <input type="text" name="txt_name" id="txt_name" value="<?php echo $data['nurse_name']; ?>" required />
                </div>
                <div class="form-row">
                    <label for="txt_email">Email</label>
                    <input type="email" name="txt_email" id="txt_email" value="<?php echo $data['login_email']; ?>" required />
                </div>
                <div class="form-row">
                    <label for="txt_contact">Contact</label>
                    <input type="text" name="txt_contact" id="txt_contact" value="<?php echo $data['nurse_contact']; ?>" required />
                </div>
                <div class="form-row">
                    <label for="txt_qualification">Qualification</label>
                    <input type="text" name="txt_qualification" id="txt_qualification" value="<?php echo $data['nurse_qualification']; ?>" required />
                </div>
                <div class="form-row full">
                    <label for="txt_experience">Experience</label>
                    <input type="text" name="txt_experience" id="txt_experience" value="<?php echo $data['nurse_experience']; ?>" required />
                </div>
                <div class="form-row full">
                    <label for="txt_address">Address</label>
                    <textarea name="txt_address" id="txt_address" required><?php echo $data['nurse_address']; ?></textarea>
                </div>
                <div class="form-actions full">
                    <input class="submit-btn" type="submit" name="btn_edit" id="btn_edit" value="Update Profile" />
                    <a class="back-btn" href="Myprofile.php">Back</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include("footer.php"); ?>
</body>
</html>
