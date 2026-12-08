<?php
require_once('SessionValidation.php');
include('../Assets/Connection/Connection.php');
$pid=(int)$_SESSION['pid'];
$res=$con->query("SELECT * FROM tbl_pharmacy WHERE pharmacy_id=$pid");
$data=$res->fetch_assoc();
if(!$data){header('Location: ../Guest/Login.php');exit;}
$counts=$con->query("SELECT SUM(request_status=0) pending, SUM(request_status=1) waiting, SUM(request_status IN (3,4)) ready FROM tbl_pharmacyrequest WHERE pharmacy_id=$pid")->fetch_assoc();
$pendingCount=(int)$counts['pending'];
$waitingCount=(int)$counts['waiting'];
$activeCount=(int)$counts['ready'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CareConnect - Pharmacy Home</title>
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
    grid-template-columns:minmax(0,1.05fr) minmax(340px,0.95fr);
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

    .dashboard-panel{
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

.page-shell{width:min(1180px,calc(100% - 36px));margin:48px auto 70px;min-height:55vh}
.page-heading{margin-bottom:28px}.page-heading h1{font-family:"Playfair Display",Georgia,serif;font-size:clamp(2rem,4vw,3.4rem);margin:12px 0;color:#102d29}.page-heading p{color:#607b75;line-height:1.7}
.form-card{max-width:740px;margin:auto;padding:30px;background:#fff;border:1px solid #d6e9e3;border-radius:24px;box-shadow:0 18px 50px #1736320d}
.form-card table{width:100%;border:0;border-collapse:collapse}.form-card td{border:0;padding:14px 10px;text-align:left}.form-card td:first-child{font-weight:700}.form-card td[colspan]{text-align:center}.form-card h3{margin:0 0 12px;font-size:1.4rem}.form-card img{border-radius:22px;object-fit:cover}
input:not([type=hidden]),textarea,select{font:inherit;max-width:100%;width:100%;padding:12px 14px;border:1px solid #c6dcd5;border-radius:12px;background:#f9fdfb;color:#173632;box-sizing:border-box}textarea{resize:vertical}input[type=submit],input[type=reset]{width:auto;cursor:pointer;font-weight:700;margin:4px 4px 4px 0}input[type=submit]{background:#1a7a6e;color:white;border-color:#1a7a6e}input[type=reset]{background:#edf5f2}a{color:#1a7a6e}input:focus-visible,textarea:focus-visible,select:focus-visible,a:focus-visible,button:focus-visible{outline:3px solid #36b9a5;outline-offset:3px}
.orders-scroll{overflow:auto;background:#fff;border:1px solid #d6e9e3;border-radius:22px}.orders-table{width:100%;min-width:1120px;border-collapse:collapse}.orders-table td,.orders-table th{border:0;border-bottom:1px solid #e3eee9;padding:18px 14px;text-align:left;vertical-align:top;font-size:.9rem;line-height:1.6}.orders-table th{background:#eaf5f0;color:#315650;font-size:.75rem;text-transform:uppercase;letter-spacing:.04em}.orders-table td:last-child{min-width:250px}.orders-table form{margin:0}.orders-table hr{border:0;border-top:1px solid #d6e9e3;margin:18px 0}.status-pill{display:inline-block;border-radius:12px;background:#edf5f2;padding:6px 10px;font-weight:700;min-width:100px}.status-0{background:#fff3d9;color:#80571a}.status-2{background:#fff0ee;color:#9d3b32}.status-5{background:#dff5e8;color:#23623d}
.profile-name,.dashboard-title{overflow-wrap:anywhere}.profile-photo{object-fit:cover}.form-card a{display:inline-block;margin:5px}
@media(max-width:620px){.page-shell{margin-top:30px}.form-card{padding:18px}.form-card td{display:block;width:auto!important;padding:8px 0}.form-card td[colspan]{display:table-cell}.orders-scroll{border-radius:16px}}

</style>
</head>

<body>

<?php include('header.php'); ?>

<main>
<section class="dashboard-hero">
    <div>
        <div class="hero-badge">Pharmacy Dashboard</div>
        <h1 class="dashboard-title">Welcome,<br><em><?php echo htmlspecialchars($data['pharmacy_name']); ?></em></h1>
        <p class="dashboard-copy">
            Review prescriptions, respond to medicine requests, and help patients receive their medicines. Everything your pharmacy needs, in one place.
        </p>
        <div class="hero-buttons">
            <a href="ViewMedicineRequests.php" class="primary-action">View Medicine Requests</a>
            <a href="EditProfile.php" class="soft-action">Edit Profile</a>
        </div>
    </div>

    <div class="dashboard-panel">
        <div class="panel-top">
            <div class="panel-title">Quick Access</div>
            <div class="panel-pill">Pharmacy</div>
        </div>
        <div class="quick-list">
            <a href="ViewMedicineRequests.php">Pending Requests <span><?php echo $pendingCount; ?></span></a>
            <a href="ViewMedicineRequests.php">Ready for Delivery <span><?php echo $activeCount; ?></span></a>
            <a href="ViewMedicineRequests.php">Awaiting Payment <span><?php echo $waitingCount; ?></span></a>
            <a href="MyProfile.php">Account Details <span>View</span></a>
        </div>
    </div>
</section>

<section class="dashboard-section">
    <div class="section-label">Pharmacy Workspace</div>
    <h2 class="section-heading">What would you like to manage?</h2>

    <div class="dashboard-grid">
        <div class="dash-card">
            <div class="dash-card-num">01</div>
            <h3>Medicine Requests</h3>
            <p>Review prescriptions, confirm availability, and send patients a medicine quote.</p>
            <a href="ViewMedicineRequests.php">Open Requests</a>
        </div>

        <div class="dash-card">
            <div class="dash-card-num">02</div>
            <h3>Pharmacy Details</h3>
            <p>Keep your pharmacy name, contact information, and address up to date.</p>
            <a href="EditProfile.php">Edit Profile</a>
        </div>

        <div class="dash-card">
            <div class="dash-card-num">03</div>
            <h3>Profile Details</h3>
            <p>View your pharmacy photo, registered location, and account information.</p>
            <a href="MyProfile.php">View Profile</a>
        </div>

        <div class="dash-card">
            <div class="dash-card-num">04</div>
            <h3>Account Security</h3>
            <p>Update your password regularly and keep the pharmacy account protected.</p>
            <a href="ChangePassword.php">Change Password</a>
        </div>
    </div>
</section>
</main>

<?php include('footer.php'); ?>

</body>
</html>
