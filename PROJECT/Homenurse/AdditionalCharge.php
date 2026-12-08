<?php
session_start();
include('../Assets/Connection/Connection.php');

$bid=$_GET['bid'];

$selQry="select * from tbl_booking b
inner join tbl_newuser u on b.user_id=u.user_id
inner join tbl_servicetypes s on b.service_id=s.service_id
where b.booking_id='".$bid."'";

$result=$con->query($selQry);
$data=$result->fetch_assoc();

$bookingAmount=(float)$data['booking_amount'];
$advanceAmount=is_numeric($data['booking_advance']) ? (float)$data['booking_advance'] : 0;
if($advanceAmount<=0)
{
    $advanceAmount=$bookingAmount*0.10;
}
$remainingAmount=max(0,$bookingAmount-$advanceAmount);

if(isset($_POST['btn_submit']))
{
    $updQry="update tbl_booking set
             booking_status='4'
             where booking_id='".$bid."'";

    if($con->query($updQry))
    {
        ?>
        <script>
        alert("Service Completed Successfully");
        window.location="ViewBookings.php";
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
<title>CareConnect - Service Completion</title>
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

.completion-page{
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
    content:"Care Completion";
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

.completion-layout{
    width:min(760px,100%);
    margin:0 auto;
}

.summary-card,
.charge-card{
    border:1px solid rgba(26,122,110,0.13);
    border-radius:28px;
    background:rgba(255,255,255,0.86);
    box-shadow:0 26px 70px rgba(13,30,28,0.12);
}

.summary-card{
    padding:26px;
}

.summary-card h3,
.charge-head h3{
    margin:0;
    color:#102d29;
    font-size:1.35rem;
    letter-spacing:-0.03em;
}

.summary-sub{
    margin:8px 0 20px;
    color:#61736f;
    line-height:1.6;
    font-size:0.95rem;
    font-weight:700;
}

.summary-list{
    display:grid;
    gap:11px;
}

.completion-action{
    margin-top:20px;
    padding-top:20px;
    border-top:1px solid rgba(26,122,110,0.12);
}

.completion-action p{
    margin:0 0 16px;
    color:#61736f;
    line-height:1.6;
    font-size:0.95rem;
}

.completion-action .charge-form{
    padding:0;
}

.summary-item{
    padding:13px;
    border-radius:17px;
    background:rgba(248,252,251,0.9);
    border:1px solid rgba(26,122,110,0.10);
}

.summary-label,
.form-label{
    color:#6b7e7a;
    font-size:0.75rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.06em;
}

.summary-value{
    margin-top:5px;
    color:#173632;
    font-size:0.98rem;
    font-weight:800;
    overflow-wrap:anywhere;
}

.charge-card{
    overflow:hidden;
}

.charge-head{
    padding:24px 26px;
    border-bottom:1px solid rgba(26,122,110,0.10);
}

.charge-head p{
    margin:8px 0 0;
    color:#61736f;
    line-height:1.6;
    font-size:0.95rem;
}

.charge-form{
    padding:24px 26px 26px;
}

.form-grid{
    display:grid;
    gap:16px;
}

#extraCareBox{
    display:none;
    gap:16px;
}

.form-row{
    display:grid;
    gap:8px;
}

select,
input[type="number"],
input[type="text"]{
    width:100%;
    min-height:46px;
    border:1px solid rgba(26,122,110,0.18);
    border-radius:999px;
    outline:none;
    padding:0 16px;
    box-sizing:border-box;
    color:#173632;
    background:rgba(255,255,255,0.92);
    font-family:inherit;
    font-size:0.95rem;
    font-weight:700;
}

select:focus,
input[type="number"]:focus,
input[type="text"]:focus{
    border-color:#1a7a6e;
    box-shadow:0 0 0 4px rgba(26,122,110,0.10);
}

.amount-box{
    padding:16px;
    border-radius:20px;
    background:rgba(26,122,110,0.055);
    border:1px solid rgba(26,122,110,0.10);
}

input[type="submit"]{
    width:100%;
    min-height:52px;
    border:0;
    border-radius:999px;
    color:#ffffff;
    background:linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow:0 18px 34px rgba(26,122,110,0.24);
    font-family:inherit;
    font-size:0.98rem;
    font-weight:800;
    cursor:pointer;
}

input[type="submit"]:hover{
    transform:translateY(-1px);
    box-shadow:0 22px 42px rgba(26,122,110,0.28);
}

.back-wrap{
    margin-top:26px;
    text-align:center;
}

.back-link{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:44px;
    padding:0 20px;
    border:1px solid rgba(26,122,110,0.16);
    border-radius:999px;
    color:#244a45;
    background:rgba(255,255,255,0.78);
    text-decoration:none;
    font-weight:800;
}

.back-link:hover{
    color:#ffffff;
    background:#1a7a6e;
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

}

@media(max-width:620px){
    .completion-page{
        width:min(100% - 24px,1080px);
        padding-top:38px;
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

<div class="completion-page">
    <h2 class="page-title">Service Completion</h2>

    <div class="completion-layout">
        <div class="summary-card">
            <h3>Booking Summary</h3>
            <div class="summary-sub">Review the completed care visit and the payment balance.</div>

            <div class="summary-list">
                <div class="summary-item">
                    <div class="summary-label">Patient</div>
                    <div class="summary-value"><?php echo $data['user_name']; ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Booked Service</div>
                    <div class="summary-value"><?php echo $data['service_type']; ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Starting Date</div>
                    <div class="summary-value"><?php echo $data['booking_fordate']; ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Ending Date</div>
                    <div class="summary-value"><?php echo $data['booking_todate']; ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Booking Days</div>
                    <div class="summary-value"><?php echo $data['booking_days']; ?> day(s)</div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Booking Amount</div>
                    <div class="summary-value">Rs. <?php echo number_format($bookingAmount,2); ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Advance Paid</div>
                    <div class="summary-value">Rs. <?php echo number_format($advanceAmount,2); ?></div>
                </div>
                <div class="summary-item">
                    <div class="summary-label">Remaining Amount</div>
                    <div class="summary-value">Rs. <?php echo number_format($remainingAmount,2); ?></div>
                </div>
            </div>

            <div class="completion-action">
                <p>Confirm that the booked service is complete. The final payment will use the original booking amount.</p>
            <form method="post" class="charge-form">
                <div class="form-grid">
                    <input type="submit" name="btn_submit" value="Complete Service" />
                </div>
            </form>
            </div>
        </div>
    </div>

    <div class="back-wrap">
        <a class="back-link" href="ViewBookings.php">Back To Bookings</a>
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
