<?php
session_start();
include('../Assets/Connection/Connection.php');

$sel="SELECT * FROM tbl_homenurse h
INNER JOIN tbl_login l ON h.login_id=l.login_id
INNER JOIN tbl_place p ON h.place_id=p.place_id
INNER JOIN tbl_district d ON p.district_id=d.district_id
WHERE h.nurse_id='".$_SESSION['nid']."'";

$row=$con->query($sel);
$data=$row->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CareConnect - Nurse Profile</title>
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

.profile-page{
    width:min(1080px,calc(100% - 36px));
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
    content:"Nurse Account";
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
}

.profile-photo{
    width:116px;
    height:116px;
    object-fit:cover;
    border-radius:32px;
    border:5px solid #ffffff;
    box-shadow:0 18px 34px rgba(13,30,28,0.16);
}

.profile-name{
    margin:20px 0 8px;
    color:#102d29;
    font-size:1.62rem;
    font-weight:800;
    letter-spacing:-0.035em;
}

.profile-pill{
    display:inline-flex;
    margin-bottom:20px;
    padding:8px 12px;
    border-radius:999px;
    color:#1a7a6e;
    background:rgba(26,122,110,0.09);
    font-size:0.84rem;
    font-weight:800;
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

@media(max-width:980px){
    .nurse-nav-inner{
        min-height:auto;
        padding:18px 0;
        align-items:flex-start;
        flex-direction:column;
    }

    .profile-layout{
        grid-template-columns:1fr;
    }
}

@media(max-width:620px){
    .profile-page{
        width:min(100% - 24px,1080px);
        padding-top:38px;
    }

    .detail-grid{
        grid-template-columns:1fr;
    }
}
</style>
</head>

<body>

<nav class="nurse-nav">
    <div class="nurse-nav-inner">
        <a href="Homepage.php" class="nurse-logo">Care<span>Connect</span></a>
        <div class="top-actions">
            <a href="Homepage.php">Dashboard</a>
            <a href="ViewBookings.php">Bookings</a>
            <a href="SelectServices.php">Services</a>

            <div class="nav-dropdown">
                <button type="button" class="nav-button">Account</button>
                <div class="nav-menu">
                    <a href="Myprofile.php">My Profile <span>View nurse profile details</span></a>
                    <a href="Editprofile.php">Edit Profile <span>Update personal details</span></a>
                    <a href="Changepassword.php">Change Password <span>Secure your account</span></a>
                </div>
            </div>

            <a href="../Guest/Login.php" class="logout-link">Logout</a>
        </div>
    </div>
</nav>

<div class="profile-page">
    <h2 class="page-title">My Profile</h2>

    <div class="profile-layout">
        <div class="identity-card">
            <img class="profile-photo" src="../Assets/File/HomeNurse/<?php echo $data['nurse_photo']; ?>" width="116" height="116" />
            <h3 class="profile-name"><?php echo $data['nurse_name']; ?></h3>
            <div class="profile-pill">CareConnect Home Nurse</div>

            <div class="profile-actions">
                <a href="Editprofile.php">Edit Profile</a>
                <a class="secondary-action" href="Changepassword.php">Change Password</a>
            </div>
        </div>

        <div class="details-card">
            <div class="details-head">
                <h3>Professional Details</h3>
                <p>Review the information connected to your CareConnect nurse profile.</p>
            </div>

            <div class="detail-grid">
                <div class="detail-box">
                    <div class="detail-label">Name</div>
                    <div class="detail-value"><?php echo $data['nurse_name']; ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Gender</div>
                    <div class="detail-value"><?php echo $data['nurse_gender']; ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Date of Birth</div>
                    <div class="detail-value"><?php echo $data['nurse_dob']; ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Date of Joining</div>
                    <div class="detail-value"><?php echo $data['nurse_doj']; ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Email</div>
                    <div class="detail-value"><?php echo $data['login_email']; ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Contact</div>
                    <div class="detail-value"><?php echo $data['nurse_contact']; ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Qualification</div>
                    <div class="detail-value"><?php echo $data['nurse_qualification']; ?></div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Experience</div>
                    <div class="detail-value"><?php echo $data['nurse_experience']; ?></div>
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
                    <div class="detail-value"><?php echo $data['nurse_address']; ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="nurse-footer">
    <div class="nurse-footer-inner">
        <div>
            <div class="footer-brand">Care<span>Connect</span></div>
            <div class="footer-copy">&copy; 2026 CareConnect Home Nurse Dashboard</div>
        </div>
        <div class="footer-links">
            <a href="Homepage.php">Home</a>
            <a href="ViewBookings.php">Bookings</a>
            <a href="SelectServices.php">Services</a>
            <a href="Myprofile.php">Profile</a>
        </div>
    </div>
</footer>

</body>
</html>
