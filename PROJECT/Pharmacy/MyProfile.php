<?php
require_once('SessionValidation.php');
include('../Assets/Connection/Connection.php');

$sel="SELECT * FROM tbl_pharmacy p
INNER JOIN tbl_login l ON p.login_id=l.login_id
INNER JOIN tbl_place pl ON p.place_id=pl.place_id
INNER JOIN tbl_district d ON pl.district_id=d.district_id
WHERE p.pharmacy_id='".$_SESSION['pid']."'";

$row=$con->query($sel);
$data=$row->fetch_assoc();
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

<div class="profile-page">
    <h2 class="page-title">My Profile</h2>

    <div class="profile-layout">
        <div class="identity-card">
            <?php if(!empty($data['pharmacy_photo'])) { ?>
            <img class="pharmacy-photo" src="../Assets/File/Pharmacy/<?php echo htmlspecialchars($data['pharmacy_photo'], ENT_QUOTES, 'UTF-8'); ?>" alt="Pharmacy photo" width="98" height="98" />
            <?php } else { ?>
            <div class="initial-badge"><?php echo htmlspecialchars(strtoupper(substr($data['pharmacy_name'] ?? '',0,1)), ENT_QUOTES, 'UTF-8'); ?></div>
            <?php } ?>
            <h3 class="profile-name"><?php echo htmlspecialchars($data['pharmacy_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h3>

            <div class="profile-actions">
                <a href="EditProfile.php">Edit Profile</a>
                <a class="secondary-action" href="ChangePassword.php">Change Password</a>
            </div>
        </div>

        <div class="details-card">
            <div class="details-head">
                <h3>Account Details</h3>
                <p>Review your pharmacy contact and location information.</p>
            </div>

            <div class="detail-grid">
                <div class="detail-box">
                    <div class="detail-label">Name</div>
                    <div class="detail-value"><?php echo htmlspecialchars($data['pharmacy_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><?php echo htmlspecialchars($data['login_email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Contact</div>
                    <div class="detail-value"><?php echo htmlspecialchars($data['pharmacy_contact'] ?? '', ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">District</div>
                    <div class="detail-value"><?php echo htmlspecialchars($data['district_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Place</div>
                    <div class="detail-value"><?php echo htmlspecialchars($data['place_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
                <div class="detail-box full">
                    <div class="detail-label">Address</div>
                    <div class="detail-value"><?php echo htmlspecialchars($data['pharmacy_address'] ?? '', ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
