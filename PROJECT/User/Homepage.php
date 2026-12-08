<?php
session_start();
include('../Assets/Connection/Connection.php');

$user="select * from tbl_newuser where user_id='".$_SESSION['uid']."'";
$res=$con->query($user);
$data=$res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CareConnect - User Home</title>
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

.user-nav{
    position:sticky;
    top:0;
    z-index:50;
    background:rgba(255,255,255,0.88);
    border-bottom:1px solid rgba(26,122,110,0.12);
    backdrop-filter:blur(18px);
}

.user-nav-inner{
    width:min(1180px,calc(100% - 36px));
    margin:0 auto;
    min-height:84px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:22px;
}

.user-logo{
    color:#143d38;
    text-decoration:none;
    font-size:1.35rem;
    font-weight:800;
    letter-spacing:-0.04em;
    white-space:nowrap;
}

.user-logo span{
    color:#1a7a6e;
}

.top-actions{
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:12px;
    flex-wrap:nowrap;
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
    font-family:inherit;
    cursor:pointer;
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
    grid-template-columns:minmax(0,1.05fr) minmax(340px,0.95fr);
    gap:34px;
    align-items:center;
}

.hero-badge-local{
    display:inline-flex;
    align-items:center;
    gap:8px;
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
    max-width:620px;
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

.dashboard-panel{
    padding:28px;
    border-radius:28px;
    background:rgba(255,255,255,0.78);
    border:1px solid rgba(255,255,255,0.88);
    box-shadow:0 30px 80px rgba(13,30,28,0.14);
}

.panel-top{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    margin-bottom:18px;
}

.panel-title{
    color:#102d29;
    font-size:1.1rem;
    font-weight:800;
}

.panel-pill{
    color:#1a7a6e;
    background:rgba(26,122,110,0.09);
    padding:7px 11px;
    border-radius:999px;
    font-size:0.82rem;
    font-weight:800;
}

.quick-list{
    display:grid;
    gap:12px;
}

.quick-list a{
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

.quick-list a span{
    color:#1a7a6e;
}

.dashboard-section{
    width:min(1180px,calc(100% - 36px));
    margin:0 auto 54px;
}

.section-label-local{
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

@media(max-width:980px){
    .user-nav-inner{
        min-height:auto;
        padding:18px 0;
        align-items:flex-start;
        flex-direction:column;
    }

    .top-actions{
        width:100%;
        flex-wrap:wrap;
        justify-content:flex-start;
    }

    .dashboard-hero{
        display:block;
    }

    .dashboard-panel{
        margin-top:28px;
    }

    .dashboard-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:620px){
    .dashboard-grid{
        grid-template-columns:1fr;
    }

    .top-actions{
        justify-content:flex-start;
    }
}
</style>
</head>

<body>

<nav class="user-nav">
    <div class="user-nav-inner">
        <a href="Homepage.php" class="user-logo">Care<span>Connect</span></a>
        <div class="top-actions">
            <a href="Homepage.php">Dashboard</a>

            <div class="nav-dropdown">
                <button type="button" class="nav-button">Care</button>
                <div class="nav-menu">
                    <a href="ViewNurses.php">View Nurses <span>Find available home nurses</span></a>
                    <a href="MyBookings.php">My Bookings <span>Track care and payments</span></a>
                </div>
            </div>

            <div class="nav-dropdown">
                <button type="button" class="nav-button">Pharmacy</button>
                <div class="nav-menu">
                    <a href="ViewPharmacy.php">Send Prescription <span>Request medicine support</span></a>
                    <a href="MyMedicineRequests.php">Medicine Requests <span>Track orders and OTP delivery</span></a>
                </div>
            </div>

            <div class="nav-dropdown">
                <button type="button" class="nav-button">Support</button>
                <div class="nav-menu">
                    <a href="MyComplaints.php">My Complaints <span>View complaint status</span></a>
                    <a href="MyFeedback.php">Feedback <span>Give feedback after completion</span></a>
                </div>
            </div>

            <div class="nav-dropdown">
                <button type="button" class="nav-button">Account</button>
                <div class="nav-menu">
                    <a href="MyProfile.php">My Profile <span>View account details</span></a>
                    <a href="EditProfile.php">Edit Profile <span>Update personal details</span></a>
                    <a href="ChangePassword.php">Change Password <span>Secure your account</span></a>
                </div>
            </div>

            <a href="../Guest/Login.php" class="logout-link">Logout</a>
        </div>
    </div>
</nav>

<section class="dashboard-hero">
    <div>
        <div class="hero-badge-local">Patient Dashboard</div>
        <h1 class="dashboard-title">Welcome,<br><em><?php echo $data['user_name']; ?></em></h1>
        <p class="dashboard-copy">
            Book trusted home nurses, send prescriptions to approved pharmacies, track payments, manage complaints, and follow your medicine requests from one clean CareConnect dashboard.
        </p>
        <div class="hero-buttons">
            <a href="ViewNurses.php" class="primary-action">Book Home Nurse</a>
            <a href="ViewPharmacy.php" class="soft-action">Send Prescription</a>
        </div>
    </div>

    <div class="dashboard-panel">
        <div class="panel-top">
            <div class="panel-title">Quick Access</div>
            <div class="panel-pill">Live</div>
        </div>
        <div class="quick-list">
            <a href="MyBookings.php">Booking Status <span>View</span></a>
            <a href="MyMedicineRequests.php">Medicine Requests <span>Track</span></a>
            <a href="MyComplaints.php">Complaints <span>Open</span></a>
            <a href="MyProfile.php">Account Details <span>Manage</span></a>
        </div>
    </div>
</section>

<section class="dashboard-section">
    <div class="section-label-local">CareConnect Services</div>
    <h2 class="section-heading">What would you like to do?</h2>

    <div class="dashboard-grid">
        <div class="dash-card">
            <div class="dash-card-num">01</div>
            <h3>Find Nurses</h3>
            <p>Search available home nurses by date and choose the care service you need.</p>
            <a href="ViewNurses.php">View Nurses</a>
        </div>

        <div class="dash-card">
            <div class="dash-card-num">02</div>
            <h3>My Bookings</h3>
            <p>Track request status, payments, service completion, feedback, and complaints.</p>
            <a href="MyBookings.php">Open Bookings</a>
        </div>

        <div class="dash-card">
            <div class="dash-card-num">03</div>
            <h3>Pharmacy Support</h3>
            <p>Send prescriptions to registered pharmacies and choose payment after acceptance.</p>
            <a href="ViewPharmacy.php">Choose Pharmacy</a>
        </div>

        <div class="dash-card">
            <div class="dash-card-num">04</div>
            <h3>Medicine Orders</h3>
            <p>Follow pharmacy replies, payment mode, OTP delivery status, and final updates.</p>
            <a href="MyMedicineRequests.php">Track Orders</a>
        </div>
    </div>
</section>

</body>
</html>
