<?php
session_start();
include('../Assets/Connection/Connection.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CareConnect - My Feedback</title>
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

.page-wrap{
    width:min(1120px,calc(100% - 36px));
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
    content:"CareConnect Feedback";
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

.panel{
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

.feedback-table{
    width:100%;
    min-width:940px;
    border-collapse:separate;
    border-spacing:0;
}

.feedback-table th{
    padding:15px 16px;
    color:#ffffff;
    background:#146b61;
    font-size:0.76rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.06em;
    text-align:left;
}

.feedback-table td{
    padding:15px 16px;
    border-bottom:1px solid rgba(26,122,110,0.10);
    color:#244a45;
    font-size:0.9rem;
    vertical-align:top;
}

.feedback-table tr:last-child td{
    border-bottom:0;
}

.feedback-table tbody tr:hover td{
    background:rgba(26,122,110,0.045);
}

.main-text{
    color:#102d29;
    font-weight:800;
}

.sub-text{
    display:block;
    margin-top:4px;
    color:#6b7e7a;
    font-size:0.78rem;
    font-weight:700;
}

.badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:32px;
    padding:0 11px;
    border-radius:999px;
    font-size:0.76rem;
    font-weight:800;
    white-space:nowrap;
}

.done{
    color:#16834d;
    background:#e7f8ef;
}

.pending{
    color:#8a6500;
    background:#fff4d8;
}

.rating{
    color:#f5a623;
    font-weight:800;
}

.feedback-link{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:34px;
    padding:0 13px;
    border-radius:999px;
    color:#ffffff;
    background:linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow:0 10px 20px rgba(26,122,110,0.16);
    text-decoration:none;
    font-size:0.82rem;
    font-weight:800;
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

@media(max-width:620px){
    .page-wrap{
        width:min(100% - 24px,1120px);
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

<?php include("header.php"); ?>

<div class="page-wrap">
    <h2 class="page-title">My Feedback</h2>

    <div class="panel">
        <div class="panel-head">
            <h3>Feedback History</h3>
            <span>Completed care services</span>
        </div>

<?php
$selQry="select * from tbl_booking b
inner join tbl_homenurse h on b.nurse_id=h.nurse_id
inner join tbl_servicetypes s on b.service_id=s.service_id
inner join tbl_package p on b.package_id=p.package_id
where b.user_id='".$_SESSION['uid']."'
and b.booking_status='5'
order by b.booking_id desc";

$result=$con->query($selQry);

if($result->num_rows>0)
{
?>

        <div class="table-wrap">
            <table class="feedback-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nurse</th>
                        <th>Service</th>
                        <th>Booking</th>
                        <th>Feedback</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

<?php
    $i=0;
    while($row=$result->fetch_assoc())
    {
        $i++;

        $checkQry="select * from tbl_feedback
        where booking_id='".$row['booking_id']."'
        and user_id='".$_SESSION['uid']."'";

        $checkResult=$con->query($checkQry);
        $feedbackData=$checkResult->fetch_assoc();
?>

                    <tr>
                        <td><?php echo $i; ?></td>
                        <td>
                            <span class="main-text"><?php echo $row['nurse_name']; ?></span>
                            <span class="sub-text">Service closed successfully</span>
                        </td>
                        <td>
                            <span class="main-text"><?php echo $row['service_type']; ?></span>
                            <span class="sub-text"><?php echo $row['package_type']; ?></span>
                        </td>
                        <td>
                            <?php echo $row['booking_days']; ?> day(s)
                            <span class="sub-text">From: <?php echo $row['booking_fordate']; ?></span>
                        </td>
                        <td>
                            <?php
                            if($checkResult->num_rows>0)
                            {
                                echo "<span class='badge done'>Submitted</span><br /><br />";
                                echo "<span class='rating'>Rating: ".$feedbackData['feedback_rating']." / 5</span><br />";
                                echo "<span class='sub-text'>".$feedbackData['feedback_content']."</span>";
                            }
                            else
                            {
                                echo "<span class='badge pending'>Waiting for your feedback</span>";
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if($checkResult->num_rows>0)
                            {
                                echo "-";
                            }
                            else
                            {
                                echo "<a class='feedback-link' href='Feedback.php?bid=".$row['booking_id']."'>Give Feedback</a>";
                            }
                            ?>
                        </td>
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

        <div class="empty-box">No completed services are available for feedback now.</div>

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
