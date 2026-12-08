<?php
session_start();
include('../Assets/Connection/Connection.php');

$nurse="select * from tbl_homenurse h
left join tbl_place p on h.place_id=p.place_id
where h.nurse_id='".$_SESSION['nid']."'";
$res=$con->query($nurse);
$data=$res->fetch_assoc();

$serviceCount=0;
$serviceQry="select count(*) as service_count from tbl_servicetaken
where nurse_id='".$_SESSION['nid']."'";
$serviceRes=$con->query($serviceQry);
$serviceData=$serviceRes->fetch_assoc();
$serviceCount=$serviceData['service_count'];

$pendingQry="select count(*) as total from tbl_booking
where nurse_id='".$_SESSION['nid']."'
and booking_status='0'";
$pendingRes=$con->query($pendingQry);
$pendingData=$pendingRes->fetch_assoc();
$pendingCount=$pendingData['total'];

$activeQry="select count(*) as total from tbl_booking
where nurse_id='".$_SESSION['nid']."'
and booking_status in (1,3,4)";
$activeRes=$con->query($activeQry);
$activeData=$activeRes->fetch_assoc();
$activeCount=$activeData['total'];

$completedQry="select count(*) as total from tbl_booking
where nurse_id='".$_SESSION['nid']."'
and booking_status='5'";
$completedRes=$con->query($completedQry);
$completedData=$completedRes->fetch_assoc();
$completedCount=$completedData['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CareConnect - Nurse Home</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="../Assets/Templates/Main/templatemo-622-clearwave.css" />
<style>
body{
    margin:0;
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

.dashboard-hero{
    width:min(1180px,calc(100% - 36px));
    margin:0 auto;
    padding:64px 0 38px;
    display:grid;
    grid-template-columns:minmax(0,1.04fr) minmax(330px,0.96fr);
    gap:34px;
    align-items:center;
}

.hero-badge{
    display:inline-flex;
    padding:9px 14px;
    border-radius:999px;
    color:#1a7a6e;
    background:rgba(26,122,110,0.09);
    font-size:0.86rem;
    font-weight:800;
}

.dashboard-title{
    margin:22px 0 18px;
    color:#102d29;
    font-family:"Playfair Display", Georgia, serif;
    font-size:clamp(3rem,6vw,5.3rem);
    line-height:0.95;
    letter-spacing:-0.055em;
}

.dashboard-title em{
    color:#1a7a6e;
}

.dashboard-copy{
    max-width:640px;
    margin:0;
    color:#61736f;
    font-size:1.08rem;
    line-height:1.8;
}

.hero-buttons{
    display:flex;
    gap:14px;
    flex-wrap:wrap;
    margin-top:30px;
}

.primary-action,
.soft-action{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:52px;
    padding:0 22px;
    border-radius:999px;
    text-decoration:none;
    font-weight:800;
}

.primary-action{
    color:#ffffff;
    background:linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow:0 18px 34px rgba(26,122,110,0.24);
}

.soft-action{
    color:#1a7a6e;
    background:rgba(255,255,255,0.82);
    border:1px solid rgba(26,122,110,0.15);
}

.profile-panel{
    padding:28px;
    border-radius:28px;
    background:rgba(255,255,255,0.78);
    border:1px solid rgba(255,255,255,0.88);
    box-shadow:0 30px 80px rgba(13,30,28,0.14);
}

.profile-top{
    display:grid;
    grid-template-columns:88px minmax(0,1fr);
    gap:16px;
    align-items:center;
    margin-bottom:20px;
}

.profile-photo{
    width:82px;
    height:82px;
    object-fit:cover;
    border-radius:24px;
    border:4px solid #ffffff;
    box-shadow:0 14px 28px rgba(13,30,28,0.16);
}

.profile-name{
    margin:0 0 6px;
    color:#102d29;
    font-size:1.24rem;
    font-weight:800;
    letter-spacing:-0.03em;
}

.profile-place{
    color:#1a7a6e;
    font-size:0.9rem;
    font-weight:800;
}

.quick-list{
    display:grid;
    gap:12px;
}

.quick-list a,
.metric-box{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    padding:15px 16px;
    border-radius:16px;
    color:#173632;
    background:rgba(248,252,251,0.9);
    border:1px solid rgba(26,122,110,0.12);
    text-decoration:none;
    font-weight:700;
}

.quick-list a span,
.metric-box span{
    color:#1a7a6e;
    font-weight:800;
}

.metrics-grid{
    width:min(1180px,calc(100% - 36px));
    margin:0 auto 34px;
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:16px;
}

.metric-box{
    display:block;
    padding:20px;
}

.metric-label{
    color:#6b7e7a;
    font-size:0.78rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.08em;
}

.metric-number{
    margin-top:8px;
    color:#102d29;
    font-size:2rem;
    font-weight:800;
}

.dashboard-section{
    width:min(1180px,calc(100% - 36px));
    margin:0 auto 54px;
}

.section-label{
    color:#1a7a6e;
    font-size:0.8rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.12em;
}

.section-heading{
    margin:10px 0 24px;
    color:#102d29;
    font-size:2rem;
    letter-spacing:-0.04em;
}

.dashboard-grid{
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:18px;
}

.dash-card{
    min-height:210px;
    padding:24px;
    border-radius:20px;
    background:rgba(255,255,255,0.78);
    border:1px solid rgba(26,122,110,0.12);
    box-shadow:0 18px 50px rgba(13,30,28,0.08);
}

.dash-card-num{
    width:44px;
    height:44px;
    display:grid;
    place-items:center;
    border-radius:14px;
    color:#ffffff;
    background:linear-gradient(135deg,#1a7a6e,#43c8b4);
    font-weight:800;
}

.dash-card h3{
    margin:18px 0 10px;
    color:#102d29;
    font-size:1.18rem;
}

.dash-card p{
    min-height:62px;
    margin:0 0 18px;
    color:#61736f;
    line-height:1.65;
    font-size:0.95rem;
}

.dash-card a{
    color:#1a7a6e;
    text-decoration:none;
    font-weight:800;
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

    .dashboard-hero{
        display:block;
    }

    .profile-panel{
        margin-top:28px;
    }

    .metrics-grid,
    .dashboard-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:620px){
    .metrics-grid,
    .dashboard-grid{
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

<section class="dashboard-hero">
    <div>
        <div class="hero-badge">Home Nurse Dashboard</div>
        <h1 class="dashboard-title">Welcome,<br><em><?php echo $data['nurse_name']; ?></em></h1>
        <p class="dashboard-copy">
            Manage your care services, review booking requests, complete ongoing care visits, and keep your CareConnect profile ready for patients.
        </p>
        <div class="hero-buttons">
            <a href="ViewBookings.php" class="primary-action">View Bookings</a>
            <a href="SelectServices.php" class="soft-action">Update Services</a>
        </div>
    </div>

    <div class="profile-panel">
        <div class="profile-top">
            <img class="profile-photo" src="../Assets/File/HomeNurse/<?php echo $data['nurse_photo']; ?>" width="82" height="82" />
            <div>
                <h3 class="profile-name"><?php echo $data['nurse_name']; ?></h3>
                <div class="profile-place"><?php echo $data['place_name']; ?></div>
            </div>
        </div>
        <div class="quick-list">
            <a href="ViewBookings.php">Pending Requests <span><?php echo $pendingCount; ?></span></a>
            <a href="ViewBookings.php">Active Care Work <span><?php echo $activeCount; ?></span></a>
            <a href="SelectServices.php">Selected Services <span><?php echo $serviceCount; ?></span></a>
            <a href="Myprofile.php">Account Details <span>View</span></a>
        </div>
    </div>
</section>

<section class="metrics-grid">
    <div class="metric-box">
        <div class="metric-label">Pending Requests</div>
        <div class="metric-number"><?php echo $pendingCount; ?></div>
    </div>
    <div class="metric-box">
        <div class="metric-label">Active Bookings</div>
        <div class="metric-number"><?php echo $activeCount; ?></div>
    </div>
    <div class="metric-box">
        <div class="metric-label">Completed</div>
        <div class="metric-number"><?php echo $completedCount; ?></div>
    </div>
    <div class="metric-box">
        <div class="metric-label">Services</div>
        <div class="metric-number"><?php echo $serviceCount; ?></div>
    </div>
</section>

<section class="dashboard-section">
    <div class="section-label">Nurse Workspace</div>
    <h2 class="section-heading">What would you like to manage?</h2>

    <div class="dashboard-grid">
        <div class="dash-card">
            <div class="dash-card-num">01</div>
            <h3>Booking Requests</h3>
            <p>Accept new requests, reject unavailable dates, and follow each care booking status.</p>
            <a href="ViewBookings.php">Open Bookings</a>
        </div>

        <div class="dash-card">
            <div class="dash-card-num">02</div>
            <h3>Care Services</h3>
            <p>Choose the service types you provide so patients can find the right care support.</p>
            <a href="SelectServices.php">Manage Services</a>
        </div>

        <div class="dash-card">
            <div class="dash-card-num">03</div>
            <h3>Profile Details</h3>
            <p>Keep qualification, experience, contact, place, and profile photo information updated.</p>
            <a href="Myprofile.php">View Profile</a>
        </div>

        <div class="dash-card">
            <div class="dash-card-num">04</div>
            <h3>Account Security</h3>
            <p>Update your password regularly and keep the nurse account protected.</p>
            <a href="Changepassword.php">Change Password</a>
        </div>
    </div>
</section>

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
