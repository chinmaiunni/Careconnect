<?php
require_once('SessionValidation.php');
include('../Assets/Connection/Connection.php');

$sel="select * from tbl_pharmacy p
inner join tbl_login l on p.login_id=l.login_id
where p.pharmacy_id='".$_SESSION['pid']."'";
$row=$con->query($sel);
$data=$row->fetch_assoc();

if(isset($_POST['btn_edit']))
{
    $Name=$_POST['txt_name'];
    $Email=$_POST['txt_email'];
    $Contact=$_POST['txt_contact'];
    $Address=$_POST['txt_address'];

    $updQry="update tbl_pharmacy set
    pharmacy_name='".$Name."',
    pharmacy_contact='".$Contact."',
    pharmacy_address='".$Address."'
    where pharmacy_id='".$_SESSION['pid']."'";

    $updLoginQry="update tbl_login set
    login_email='".$Email."'
    where login_id='".$data['login_id']."'";

    if($con->query($updQry) && $con->query($updLoginQry))
    {
        ?>
        <script>
        alert("Profile Updated Successfully");
        window.location="MyProfile.php";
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
<title>CareConnect - Edit Profile</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="../Assets/Templates/Main/templatemo-622-clearwave.css" />
<style>
body{
    margin:0;
    min-height:100vh;
    font-family:"DM Sans", Arial, sans-serif;
    color:#173632;
    background:radial-gradient(circle at 16% 10%, rgba(49,202,179,0.20), transparent 28%), linear-gradient(135deg,#eefaf7 0%,#f8fffd 52%,#e8f6f3 100%);
}
.form-page{
    width:min(720px,calc(100% - 36px));
    margin:0 auto;
    padding:54px 0 0;
}
.page-title{
    margin:0 auto 34px;
    color:#102d29;
    font-family:"Playfair Display", Georgia, serif;
    font-size:clamp(2.7rem,5vw,5rem);
    line-height:0.96;
    letter-spacing:-0.04em;
    text-align:center;
}
.page-title:before{
    content:"Pharmacy Account";
    width:fit-content;
    display:flex;
    margin:0 auto 18px;
    padding:9px 14px;
    border-radius:999px;
    color:#1a7a6e;
    background:rgba(26,122,110,0.09);
    font-family:"DM Sans", Arial, sans-serif;
    font-size:0.86rem;
    font-weight:800;
    letter-spacing:0;
}
.form-card{
    border:1px solid rgba(26,122,110,0.13);
    border-radius:28px;
    background:rgba(255,255,255,0.88);
    box-shadow:0 26px 70px rgba(13,30,28,0.12);
    overflow:hidden;
}
.form-head{
    padding:24px 26px;
    border-bottom:1px solid rgba(26,122,110,0.10);
}
.form-head h3{
    margin:0;
    color:#102d29;
    font-size:1.35rem;
}
.form-grid{
    padding:24px 26px 26px;
    display:grid;
    gap:16px;
}
.form-row{
    display:grid;
    gap:8px;
}
label{
    color:#6b7e7a;
    font-size:0.75rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.06em;
}
input,
textarea{
    width:100%;
    border:1px solid rgba(26,122,110,0.18);
    border-radius:22px;
    outline:none;
    padding:13px 16px;
    box-sizing:border-box;
    color:#173632;
    background:rgba(255,255,255,0.92);
    font-family:inherit;
    font-size:0.95rem;
    font-weight:700;
}
input{ min-height:46px; border-radius:999px; }
textarea{ resize:vertical; min-height:120px; }
input:focus,
textarea:focus{
    border-color:#1a7a6e;
    box-shadow:0 0 0 4px rgba(26,122,110,0.10);
}
.form-actions{
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    justify-content:center;
}
.submit-btn,
.back-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:48px;
    padding:0 24px;
    border-radius:999px;
    text-decoration:none;
    font-family:inherit;
    font-size:0.95rem;
    font-weight:800;
    cursor:pointer;
}
.submit-btn{
    border:0;
    color:#ffffff;
    background:linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow:0 18px 34px rgba(26,122,110,0.24);
    width:auto;
}
.back-btn{
    color:#1a7a6e;
    background:rgba(255,255,255,0.82);
    border:1px solid rgba(26,122,110,0.16);
}
.nurse-nav{
    position:sticky;
    top:0;
    z-index:50;
    background:rgba(255,255,255,0.88);
    border-bottom:1px solid rgba(26,122,110,0.12);
    backdrop-filter:blur(18px);
}

.nurse-nav-inner{
    width:min(1180px,calc(100% - 36px));
    margin:0 auto;
    min-height:84px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:22px;
}

.nurse-logo{
    color:#143d38;
    text-decoration:none;
    font-size:1.35rem;
    font-weight:800;
    letter-spacing:-0.04em;
    white-space:nowrap;
}

.nurse-logo span{
    color:#1a7a6e;
}

.top-actions{
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:12px;
    flex-wrap:wrap;
}

.nav-button,
.top-actions > a{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:40px;
    padding:0 16px;
    border:1px solid rgba(26,122,110,0.16);
    border-radius:999px;
    color:#244a45;
    background:rgba(255,255,255,0.72);
    text-decoration:none;
    font-size:0.88rem;
    font-weight:700;
    white-space:nowrap;
}

.nav-button:hover,
.top-actions > a:hover{
    color:#ffffff;
    background:#1a7a6e;
}

.nav-dropdown{
    position:relative;
}

.nav-button{
    font-family:inherit;
    cursor:pointer;
}

.nav-menu{
    position:absolute;
    right:0;
    top:calc(100% + 12px);
    width:230px;
    padding:10px;
    border-radius:18px;
    background:rgba(255,255,255,0.96);
    border:1px solid rgba(26,122,110,0.14);
    box-shadow:0 22px 55px rgba(13,30,28,0.16);
    opacity:0;
    visibility:hidden;
    transform:translateY(8px);
    transition:all 0.2s ease;
    z-index:60;
}

.nav-dropdown:hover .nav-menu,
.nav-dropdown:focus-within .nav-menu{
    opacity:1;
    visibility:visible;
    transform:translateY(0);
}

.nav-menu a{
    display:block;
    padding:12px 14px;
    border-radius:13px;
    color:#173632;
    text-decoration:none;
    font-size:0.92rem;
    font-weight:700;
}

.nav-menu a span{
    display:block;
    margin-top:3px;
    color:#6b7e7a;
    font-size:0.8rem;
    font-weight:500;
}

.nav-menu a:hover{
    color:#1a7a6e;
    background:rgba(26,122,110,0.08);
}

.top-actions .logout-link{
    color:#ffffff;
    border-color:#1a7a6e;
    background:linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow:0 12px 24px rgba(26,122,110,0.20);
}

.nurse-footer{
    margin-top:52px;
    background:#102d29;
    color:rgba(255,255,255,0.78);
}

.nurse-footer-inner{
    width:min(1180px,calc(100% - 36px));
    margin:0 auto;
    padding:28px 0;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    flex-wrap:wrap;
}

.footer-brand{
    color:#ffffff;
    font-size:1.2rem;
    font-weight:800;
    letter-spacing:-0.04em;
}

.footer-brand span{
    color:#43c8b4;
}

.footer-copy{
    margin-top:4px;
    color:rgba(255,255,255,0.66);
    font-size:0.9rem;
}

.footer-links{
    display:flex;
    gap:14px;
    flex-wrap:wrap;
}

.footer-links a{
    color:rgba(255,255,255,0.78);
    text-decoration:none;
    font-size:0.9rem;
    font-weight:700;
}

.footer-links a:hover{
    color:#43c8b4;
}


/* Account layouts follow the User and Homenurse pages. */
.profile-name{overflow-wrap:anywhere;}
.pharmacy-photo{display:block;width:98px;height:98px;margin:0 auto 18px;border-radius:30px;object-fit:cover;box-shadow:0 18px 34px rgba(26,122,110,0.24);}
.profile-layout > *,.form-row{min-width:0;}
a:focus-visible,button:focus-visible,input:focus-visible{outline:3px solid #1a7a6e;outline-offset:3px;}
@media(max-width:980px){
    .nurse-nav-inner{min-height:auto;padding:18px 0;align-items:flex-start;flex-direction:column;}
    .top-actions{width:100%;justify-content:flex-start;}
}
@media(max-width:620px){
    .form-page{width:calc(100% - 28px);padding-top:38px;}
    .form-head,.form-grid{padding:20px;}
    .form-actions{gap:10px;}
}
</style>
</head>
<body>
<?php include("header.php"); ?>

<div class="form-page">
    <h2 class="page-title">Edit Profile</h2>
    <div class="form-card">
        <div class="form-head">
            <h3>Update Account Details</h3>
        </div>
        <form method="post" action="">
            <div class="form-grid">
                <div class="form-row">
                    <label for="txt_name">Name</label>
                    <input type="text" name="txt_name" id="txt_name" value="<?php echo htmlspecialchars($data['pharmacy_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required />
                </div>
                <div class="form-row">
                    <label for="txt_email">Email</label>
                    <input type="email" name="txt_email" id="txt_email" value="<?php echo htmlspecialchars($data['login_email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required />
                </div>
                <div class="form-row">
                    <label for="txt_contact">Contact</label>
                    <input type="text" name="txt_contact" id="txt_contact" value="<?php echo htmlspecialchars($data['pharmacy_contact'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required />
                </div>
                <div class="form-row">
                    <label for="txt_address">Address</label>
                    <textarea name="txt_address" id="txt_address" required><?php echo htmlspecialchars($data['pharmacy_address'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                <div class="form-actions">
                    <input class="submit-btn" type="submit" name="btn_edit" id="btn_edit" value="Update Profile" />
                    <a class="back-btn" href="MyProfile.php">Back</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include("footer.php"); ?>
</body>
</html>
