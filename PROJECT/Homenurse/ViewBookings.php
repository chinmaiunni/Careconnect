<?php
session_start();
include('../Assets/Connection/Connection.php');

$nurse=$_SESSION['nid'];

if(isset($_GET['aid']))
{
    $updQry="update tbl_booking
             set booking_status='1'
             where booking_id='".$_GET['aid']."'";

    if($con->query($updQry))
    {
        ?>
        <script>
        alert("Booking Accepted");
        window.location="ViewBookings.php";
        </script>
        <?php
    }
}

if(isset($_GET['rid']))
{
    $updQry="update tbl_booking
             set booking_status='2'
             where booking_id='".$_GET['rid']."'";

    if($con->query($updQry))
    {
        ?>
        <script>
        alert("Booking Rejected");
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
<title>CareConnect - Nurse Bookings</title>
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

.bookings-page{
    width:min(1180px,calc(100% - 36px));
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
    content:"Nurse Workboard";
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

.booking-panel{
    border:1px solid rgba(26,122,110,0.13);
    border-radius:28px;
    background:rgba(255,255,255,0.88);
    box-shadow:0 26px 70px rgba(13,30,28,0.12);
    overflow:hidden;
}

.panel-head{
    padding:22px 24px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    border-bottom:1px solid rgba(26,122,110,0.10);
}

.panel-head h3{
    margin:0;
    color:#102d29;
    font-size:1.25rem;
    letter-spacing:-0.03em;
}

.panel-head span{
    display:inline-flex;
    padding:8px 13px;
    border-radius:999px;
    color:#1a7a6e;
    background:rgba(26,122,110,0.09);
    font-size:0.82rem;
    font-weight:800;
}

.table-wrap{
    overflow-x:auto;
}

.booking-table{
    width:100%;
    min-width:1080px;
    border-collapse:separate;
    border-spacing:0;
}

.booking-table th{
    padding:15px 16px;
    color:#ffffff;
    background:#146b61;
    font-size:0.76rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.06em;
    text-align:left;
}

.booking-table th:first-child{
    width:56px;
}

.booking-table td{
    padding:15px 16px;
    border-bottom:1px solid rgba(26,122,110,0.10);
    color:#244a45;
    font-size:0.9rem;
    vertical-align:middle;
}

.booking-table tr:last-child td{
    border-bottom:0;
}

.booking-table tbody tr:hover td{
    background:rgba(26,122,110,0.045);
}

.user-name{
    color:#102d29;
    font-size:1rem;
    font-weight:800;
}

.sub-text{
    display:block;
    margin-top:4px;
    color:#6b7e7a;
    font-size:0.78rem;
    font-weight:700;
}

.amount-main{
    color:#102d29;
    font-weight:800;
}

.status-pill{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:32px;
    padding:0 11px;
    border-radius:999px;
    font-size:0.76rem;
    font-weight:800;
    text-align:center;
    white-space:nowrap;
}

.status-pending{
    color:#8a6500;
    background:#fff4d8;
}

.status-accepted,
.status-paid,
.status-service{
    color:#116e62;
    background:#e3f6f2;
}

.status-completed{
    color:#16834d;
    background:#e7f8ef;
}

.status-rejected,
.status-cancelled,
.status-unknown{
    color:#9b2f2f;
    background:#ffe8e8;
}

.action-cell{
    min-width:180px;
    color:#61736f;
    font-weight:700;
    line-height:1.55;
}

.action-cell a{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:34px;
    margin:3px 4px 3px 0;
    padding:0 13px;
    border-radius:999px;
    color:#ffffff;
    background:linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow:0 10px 20px rgba(26,122,110,0.16);
    text-decoration:none;
    font-size:0.82rem;
    font-weight:800;
    white-space:nowrap;
}

.action-cell a:hover{
    color:#ffffff;
    transform:translateY(-1px);
}

.action-cell .reject-link{
    background:#f26d6d;
    box-shadow:0 10px 20px rgba(242,109,109,0.16);
}

.empty-box{
    padding:34px 22px;
    color:#61736f;
    text-align:center;
    font-weight:700;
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
    .bookings-page{
        width:min(100% - 24px,1180px);
        padding-top:38px;
    }

    .panel-head{
        align-items:flex-start;
        flex-direction:column;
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

<div class="bookings-page">
    <h2 class="page-title">View Bookings</h2>

<?php
$i=0;

$selQry="select * from tbl_booking b
inner join tbl_newuser u on b.user_id=u.user_id
inner join tbl_servicetypes s on b.service_id=s.service_id
inner join tbl_package p on b.package_id=p.package_id
where b.nurse_id='".$nurse."'";

$result=$con->query($selQry);
?>

    <div class="booking-panel">
        <div class="panel-head">
            <h3>Patient Booking Requests</h3>
            <span>Accept, complete and track care work</span>
        </div>

<?php
if($result->num_rows>0)
{
?>

        <div class="table-wrap">
            <table class="booking-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Patient</th>
                        <th>Service</th>
                        <th>Schedule</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

<?php
    while($row=$result->fetch_assoc())
    {
        $i++;

        if($row['booking_status']==0)
        {
            $status="Pending";
            $statusClass="status-pending";
            $action="<a href='ViewBookings.php?aid=".$row['booking_id']."'>Accept</a>
            <a class='reject-link' href='ViewBookings.php?rid=".$row['booking_id']."'>Reject</a>";
        }
        else if($row['booking_status']==1)
        {
            $status="Accepted";
            $statusClass="status-accepted";
            $action="Waiting For Advance Payment";
        }
        else if($row['booking_status']==2)
        {
            $status="Rejected";
            $statusClass="status-rejected";
            $action="Rejected";
        }
        else if($row['booking_status']==3)
        {
            $status="Advance Paid";
            $statusClass="status-paid";
            $action="<a href='AdditionalCharge.php?bid=".$row['booking_id']."'>Complete Service</a>";
        }
        else if($row['booking_status']==4)
        {
            $status="Service Completed";
            $statusClass="status-service";
            $action="Waiting For Final Payment";
        }
        else if($row['booking_status']==5)
        {
            $status="Service Completed / Payment Closed";
            $statusClass="status-completed";
            $action="Service Closed";
        }
        else if($row['booking_status']==6)
        {
            $status="Cancelled by User";
            $statusClass="status-cancelled";
            $action="Cancelled";
        }
        else
        {
            $status="Unknown";
            $statusClass="status-unknown";
            $action="-";
        }
?>

                    <tr>
                        <td><?php echo $i; ?></td>
                        <td>
                            <div class="user-name"><?php echo $row['user_name']; ?></div>
                            <span class="sub-text"><?php echo $row['user_contact']; ?></span>
                        </td>
                        <td>
                            <?php echo $row['service_type']; ?>
                            <span class="sub-text"><?php echo $row['package_type']; ?></span>
                        </td>
                        <td>
                            <?php echo $row['booking_fordate']; ?>
                            <span class="sub-text"><?php echo $row['booking_days']; ?> day(s)</span>
                        </td>
                        <td>
                            <span class="amount-main">Rs. <?php echo $row['booking_amount']; ?></span>
                            <span class="sub-text">Advance: Rs. <?php echo $row['booking_advance']; ?></span>
                        </td>
                        <td>
                            <span class="status-pill <?php echo $statusClass; ?>"><?php echo $status; ?></span>
                        </td>
                        <td class="action-cell"><?php echo $action; ?></td>
                    </tr>

<?php
    }
?>

                </tbody>
            </table>
        </div>

<?php
}
else
{
?>

        <div class="empty-box">No bookings are assigned to you yet.</div>

<?php
}
?>

    </div>

    <div class="back-wrap">
        <a class="back-link" href="Homepage.php">Back To Dashboard</a>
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
