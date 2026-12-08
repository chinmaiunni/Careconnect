<?php
session_start();
include('../Assets/Connection/Connection.php');

if(!isset($_SESSION['uid']))
{
    header("location:../Guest/Login.php");
}

$sel="SELECT * FROM tbl_newuser u
INNER JOIN tbl_login l ON u.login_id=l.login_id
INNER JOIN tbl_place p ON u.place_id=p.place_id
INNER JOIN tbl_district d ON p.district_id=d.district_id
WHERE u.user_id='".$_SESSION['uid']."'";

$row=$con->query($sel);
$data=$row->fetch_assoc();
$initial=strtoupper(substr($data['user_name'],0,1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CareConnect - My Profile</title>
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
    background:
        radial-gradient(circle at 16% 10%, rgba(49,202,179,0.20), transparent 28%),
        radial-gradient(circle at 90% 8%, rgba(255,255,255,0.85), transparent 24%),
        linear-gradient(135deg,#eefaf7 0%,#f8fffd 52%,#e8f6f3 100%);
}

.profile-page{
    width:min(1040px,calc(100% - 36px));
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
    content:"Patient Account";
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

.profile-layout{
    display:grid;
    grid-template-columns:0.85fr 1.15fr;
    gap:22px;
    align-items:start;
}

.identity-card,
.details-card{
    border:1px solid rgba(26,122,110,0.13);
    border-radius:28px;
    background:rgba(255,255,255,0.86);
    box-shadow:0 26px 70px rgba(13,30,28,0.12);
}

.identity-card{
    padding:28px;
    text-align:center;
}

.initial-badge{
    width:98px;
    height:98px;
    margin:0 auto 18px;
    display:grid;
    place-items:center;
    border-radius:30px;
    color:#ffffff;
    background:linear-gradient(135deg,#1a7a6e,#43c8b4);
    box-shadow:0 18px 34px rgba(26,122,110,0.24);
    font-size:2.6rem;
    font-weight:800;
}

.profile-name{
    margin:0 0 8px;
    color:#102d29;
    font-size:1.6rem;
    font-weight:800;
    letter-spacing:-0.035em;
}

.profile-actions{
    margin-top:24px;
    display:grid;
    gap:10px;
}

.profile-actions a{
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:44px;
    border-radius:999px;
    color:#ffffff;
    background:linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow:0 14px 28px rgba(26,122,110,0.18);
    text-decoration:none;
    font-weight:800;
}

.profile-actions a.secondary-action{
    color:#1a7a6e;
    background:rgba(255,255,255,0.78);
    border:1px solid rgba(26,122,110,0.16);
    box-shadow:none;
}

.details-card{
    overflow:hidden;
}

.details-head{
    padding:24px 26px;
    border-bottom:1px solid rgba(26,122,110,0.10);
}

.details-head h3{
    margin:0;
    color:#102d29;
    font-size:1.35rem;
    letter-spacing:-0.03em;
}

.details-head p{
    margin:8px 0 0;
    color:#61736f;
    line-height:1.6;
    font-size:0.95rem;
}

.detail-grid{
    padding:24px 26px 26px;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
}

.detail-box{
    min-width:0;
    padding:14px;
    border-radius:18px;
    background:rgba(248,252,251,0.9);
    border:1px solid rgba(26,122,110,0.10);
}

.detail-box.full{
    grid-column:1 / -1;
}

.detail-label{
    color:#6b7e7a;
    font-size:0.75rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.06em;
}

.detail-value{
    margin-top:5px;
    color:#173632;
    font-size:0.98rem;
    font-weight:800;
    overflow-wrap:anywhere;
}

@media(max-width:860px){
    .profile-layout{
        grid-template-columns:1fr;
    }
}

@media(max-width:620px){
    .profile-page{
        width:min(100% - 24px,1040px);
        padding-top:38px;
    }

    .detail-grid{
        grid-template-columns:1fr;
    }
}
</style>
</head>

<body>

<?php include("header.php"); ?>

<div class="profile-page">
    <h2 class="page-title">My Profile</h2>

    <div class="profile-layout">
        <div class="identity-card">
            <div class="initial-badge"><?php echo $initial; ?></div>
            <h3 class="profile-name"><?php echo $data['user_name']; ?></h3>

            <div class="profile-actions">
                <a href="EditProfile.php">Edit Profile</a>
                <a class="secondary-action" href="ChangePassword.php">Change Password</a>
            </div>
        </div>

        <div class="details-card">
            <div class="details-head">
                <h3>Account Details</h3>
                <p>Review your personal contact and location information.</p>
            </div>

            <div class="detail-grid">
                <div class="detail-box">
                    <div class="detail-label">Name</div>
                    <div class="detail-value"><?php echo $data['user_name']; ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><?php echo $data['login_email']; ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Contact</div>
                    <div class="detail-value"><?php echo $data['user_contact']; ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">District</div>
                    <div class="detail-value"><?php echo $data['district_name']; ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Place</div>
                    <div class="detail-value"><?php echo $data['place_name']; ?></div>
                </div>
                <div class="detail-box full">
                    <div class="detail-label">Address</div>
                    <div class="detail-value"><?php echo $data['user_address']; ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
