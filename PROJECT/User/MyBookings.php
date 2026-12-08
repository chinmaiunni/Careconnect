<?php
session_start();
include('../Assets/Connection/Connection.php');

if(isset($_GET['cid']))
{
    $updQry="update tbl_booking
             set booking_status='6'
             where booking_id='".$_GET['cid']."'
             and user_id='".$_SESSION['uid']."'
             and booking_status in (0,1)";

    if($con->query($updQry))
    {
        ?>
        <script>
        alert("Booking Cancelled Successfully");
        window.location="MyBookings.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>My Bookings</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="../Assets/Templates/Main/templatemo-622-clearwave.css" />

<style type="text/css">
body {
    margin: 0;
    min-height: 100vh;
    font-family: "DM Sans", Arial, sans-serif;
    color: #173632;
    background:
        radial-gradient(circle at 14% 8%, rgba(49,202,179,0.22), transparent 28%),
        radial-gradient(circle at 90% 12%, rgba(255,255,255,0.9), transparent 25%),
        linear-gradient(135deg,#eefaf7 0%,#f8fffd 52%,#e8f6f3 100%);
}

.bookings-page {
    width: min(1180px, calc(100% - 36px));
    margin: 0 auto;
    padding: 54px 0 0;
}

.page-title {
    margin: 0 auto 34px;
    color: #102d29;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(2.7rem, 5vw, 5rem);
    line-height: 0.96;
    letter-spacing: -0.04em;
    text-align: center;
}

.page-title:before {
    content: "CareConnect Care History";
    width: fit-content;
    display: flex;
    margin: 0 auto 18px;
    padding: 9px 14px;
    border-radius: 999px;
    color: #1a7a6e;
    background: rgba(26,122,110,0.09);
    font-family: "DM Sans", Arial, sans-serif;
    font-size: 0.86rem;
    font-weight: 800;
    letter-spacing: 0;
}

.booking-panel {
    border: 1px solid rgba(26,122,110,0.13);
    border-radius: 28px;
    background: rgba(255,255,255,0.88);
    box-shadow: 0 26px 70px rgba(13,30,28,0.12);
    overflow: hidden;
}

.panel-head {
    padding: 22px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    border-bottom: 1px solid rgba(26,122,110,0.10);
}

.panel-head h3 {
    margin: 0;
    color: #102d29;
    font-size: 1.25rem;
    letter-spacing: -0.03em;
}

.panel-head span {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    color: #1a7a6e;
    background: rgba(26,122,110,0.09);
    font-size: 0.82rem;
    font-weight: 800;
}

.table-wrap {
    overflow-x: auto;
}

.booking-table {
    width: 100%;
    min-width: 1060px;
    border-collapse: separate;
    border-spacing: 0;
}

.booking-table th {
    padding: 15px 16px;
    color: #ffffff;
    background: #146b61;
    font-size: 0.76rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    text-align: left;
}

.booking-table th:first-child {
    width: 56px;
}

.booking-table td {
    padding: 15px 16px;
    border-bottom: 1px solid rgba(26,122,110,0.10);
    color: #244a45;
    font-size: 0.9rem;
    vertical-align: middle;
}

.booking-table tr:last-child td {
    border-bottom: 0;
}

.booking-table tbody tr:hover td {
    background: rgba(26,122,110,0.045);
}

.nurse-name {
    color: #102d29;
    font-size: 1rem;
    font-weight: 800;
}

.sub-text {
    display: block;
    margin-top: 4px;
    color: #6b7e7a;
    font-size: 0.78rem;
    font-weight: 700;
}

.amount-main {
    color: #102d29;
    font-weight: 800;
}

.status-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 32px;
    padding: 0 11px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 800;
    text-align: center;
    white-space: nowrap;
}

.status-pending {
    color: #8a6500;
    background: #fff4d8;
}

.status-accepted,
.status-paid,
.status-service {
    color: #116e62;
    background: #e3f6f2;
}

.status-completed {
    color: #16834d;
    background: #e7f8ef;
}

.status-rejected,
.status-cancelled,
.status-unknown {
    color: #9b2f2f;
    background: #ffe8e8;
}

.action-cell {
    min-width: 170px;
    color: #61736f;
    font-weight: 700;
    line-height: 1.55;
}

.action-cell a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 34px;
    margin: 3px 4px 3px 0;
    padding: 0 13px;
    border-radius: 999px;
    color: #ffffff;
    background: linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow: 0 10px 20px rgba(26,122,110,0.16);
    text-decoration: none;
    font-size: 0.82rem;
    font-weight: 800;
    white-space: nowrap;
}

.action-cell a:hover {
    color: #ffffff;
    transform: translateY(-1px);
}

.empty-box {
    padding: 34px 22px;
    color: #61736f;
    text-align: center;
    font-weight: 700;
}

.back-wrap {
    margin-top: 26px;
    text-align: center;
}

.back-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 0 20px;
    border: 1px solid rgba(26,122,110,0.16);
    border-radius: 999px;
    color: #244a45;
    background: rgba(255,255,255,0.78);
    text-decoration: none;
    font-weight: 800;
}

.back-link:hover {
    color: #ffffff;
    background: #1a7a6e;
}

@media(max-width:620px) {
    .bookings-page {
        width: min(100% - 24px, 1180px);
        padding-top: 38px;
    }

    .panel-head {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>
</head>

<body>

<?php include("header.php"); ?>

<div class="bookings-page">

<h2 class="page-title" align="center">My Bookings</h2>

<?php
$i=0;

$selQry="select * from tbl_booking b
inner join tbl_homenurse h on b.nurse_id=h.nurse_id
inner join tbl_servicetypes s on b.service_id=s.service_id
inner join tbl_package p on b.package_id=p.package_id
where b.user_id='".$_SESSION['uid']."'";

$result=$con->query($selQry);
?>

<div class="booking-panel">
    <div class="panel-head">
        <h3>Booking Timeline</h3>
        <span>Payments, service status and feedback</span>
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
                    <th>Nurse</th>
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
        $advanceDisplay=is_numeric($row['booking_advance']) ? (float)$row['booking_advance'] : 0;
        $advanceLabel="Advance:";
        if($row['booking_status']==1 && $advanceDisplay<=0)
        {
            $advanceDisplay=(float)$row['booking_amount']*0.10;
            $advanceLabel="Advance Due:";
        }
        else if($advanceDisplay>0)
        {
            $advanceLabel="Advance Paid:";
        }

        if($row['booking_status']==0)
        {
            $status="Pending";
            $statusClass="status-pending";

            $action="<a href='MyBookings.php?cid=".$row['booking_id']."'
            onclick=\"return confirm('Are you sure you want to cancel this booking?')\">
            Cancel
            </a>";
        }

        else if($row['booking_status']==1)
        {
            $status="Accepted";
            $statusClass="status-accepted";

            $action="<a href='Payment.php?bid=".$row['booking_id']."'>
            Pay Advance (10%)
            </a>
            <a href='MyBookings.php?cid=".$row['booking_id']."'
            onclick=\"return confirm('Are you sure you want to cancel this booking?')\">
            Cancel
            </a>";
        }

        else if($row['booking_status']==2)
        {
            $status="Rejected";
            $statusClass="status-rejected";
            $action="-";
        }

        else if($row['booking_status']==3)
        {
            $status="Advance Paid";
            $statusClass="status-paid";

            $action="
            Service In Progress
            <br />
            <a href='Complaint.php?bid=".$row['booking_id']."'>
            File Complaint
            </a>";
        }

        else if($row['booking_status']==4)
        {
            $status="Service Completed";
            $statusClass="status-service";

            $advance=$row['booking_advance'];

            if($advance==0)
            {
                $advance=$row['booking_amount']*0.10;
            }

            $remaining=$row['booking_amount']-$advance;
            $finalAmount=$remaining;

            $action="<a href='FinalPayment.php?bid=".$row['booking_id']."'>
            Pay Remaining Rs. ".$finalAmount."
            </a>";
        }

        else if($row['booking_status']==5)
        {
            $status="Service Completed / Payment Closed";
            $statusClass="status-completed";

            $checkQry="select * from tbl_feedback
                       where booking_id='".$row['booking_id']."'
                       and user_id='".$_SESSION['uid']."'";

            $checkResult=$con->query($checkQry);

            if($checkResult->num_rows>0)
            {
                $action="<font color='green'>Service Completed</font><br />
                Feedback Submitted
                ";
            }
            else
            {
                $action="<font color='green'>Service Completed</font>
                <br />
                <a href='Feedback.php?bid=".$row['booking_id']."'>
                Give Feedback
                </a>";
            }
        }

        else if($row['booking_status']==6)
        {
            $status="Cancelled by User";
            $statusClass="status-cancelled";
            $action="-";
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
                        <div class="nurse-name"><?php echo $row['nurse_name']; ?></div>
                        <span class="sub-text"><?php echo $row['package_type']; ?></span>
                    </td>
                    <td>
                        <?php echo $row['service_type']; ?>
                        <span class="sub-text">Home care service</span>
                    </td>
                    <td>
                        <?php echo $row['booking_fordate']; ?>
                        <span class="sub-text"><?php echo $row['booking_days']; ?> day(s)</span>
                    </td>
                    <td>
                        <span class="amount-main">Rs. <?php echo $row['booking_amount']; ?></span>
                        <span class="sub-text"><?php echo $advanceLabel; ?> Rs. <?php echo number_format($advanceDisplay,2); ?></span>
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

    <div class="empty-box">No bookings found. When you book a home nurse, the details will appear here.</div>

<?php
}
?>

</div>

<div class="back-wrap">
<a class="back-link" href="Homepage.php">Back To Home</a>
</div>

</div>

<?php include("footer.php"); ?>

</body>
</html>
