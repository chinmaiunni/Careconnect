<?php
session_start();
include('../Assets/Connection/Connection.php');

$fordate="";
$days="";
$todate="";
$searched=false;

if(isset($_POST['btn_search']))
{
    $fordate=$_POST['txt_fordate'];
    $days=$_POST['txt_days'];

    $todate=date('Y-m-d', strtotime($fordate . ' +'.($days-1).' days'));
    $searched=true;
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>View Nurses</title>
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
        radial-gradient(circle at 15% 8%, rgba(49,202,179,0.22), transparent 28%),
        radial-gradient(circle at 92% 10%, rgba(255,255,255,0.9), transparent 25%),
        linear-gradient(135deg,#eefaf7 0%,#f8fffd 52%,#e8f6f3 100%);
    box-sizing: border-box;
    overflow-x: auto;
}

.nurse-page {
    padding: 54px 18px 0;
}

h2 {
    width: min(960px, 100%);
    margin: 0 auto 34px;
    color: #102d29;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(2.7rem, 5vw, 5rem);
    line-height: 0.96;
    letter-spacing: -0.04em;
    text-align: center !important;
}

h2:before {
    content: "CareConnect Nurses";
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

form {
    width: min(620px, 100%);
    margin: 0 auto 58px;
}

form table {
    width: 100%;
    margin: 0 auto !important;
    border: 1px solid rgba(26,122,110,0.13) !important;
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 26px;
    overflow: hidden;
    background: rgba(255,255,255,0.88);
    box-shadow: 0 24px 65px rgba(13,30,28,0.11);
}

form td {
    padding: 15px 20px;
    border: 0;
    border-bottom: 1px solid rgba(26,122,110,0.10);
    color: #244a45;
    font-size: 0.96rem;
    font-weight: 800;
}

form td:first-child {
    width: 34%;
}

form tr:last-child td {
    border-bottom: 0;
    padding: 20px;
    text-align: center;
    background: rgba(26,122,110,0.035);
}

input[type="date"],
input[type="number"] {
    width: 100%;
    min-height: 44px;
    border: 1px solid rgba(26,122,110,0.18);
    border-radius: 999px;
    outline: none;
    padding: 0 16px;
    box-sizing: border-box;
    color: #173632;
    background: rgba(255,255,255,0.92);
    font-family: inherit;
    font-size: 0.95rem;
    font-weight: 700;
}

input[type="date"]:focus,
input[type="number"]:focus {
    border-color: #1a7a6e;
    box-shadow: 0 0 0 4px rgba(26,122,110,0.10);
}

input[type="submit"] {
    min-height: 48px;
    padding: 0 28px;
    border: 0;
    border-radius: 999px;
    color: #ffffff;
    background: linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow: 0 18px 34px rgba(26,122,110,0.24);
    font-family: inherit;
    font-size: 0.95rem;
    font-weight: 800;
    cursor: pointer;
    min-width: 260px;
}

input[type="submit"]:hover {
    transform: translateY(-1px);
    box-shadow: 0 22px 42px rgba(26,122,110,0.28);
}

a {
    color: #1a7a6e;
    font-weight: 800;
    text-decoration: none;
}

a:hover {
    color: #125b52;
}

.results-heading {
    width: min(1080px, 100%);
    margin: 4px auto 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.results-heading h3 {
    margin: 0;
    color: #102d29;
    font-size: 1.45rem;
    letter-spacing: -0.03em;
}

.results-heading span {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    color: #1a7a6e;
    background: rgba(26,122,110,0.09);
    font-size: 0.84rem;
    font-weight: 800;
}

.nurse-card-grid {
    width: min(1080px, 100%);
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.nurse-card {
    min-height: 270px;
    padding: 22px;
    border: 1px solid rgba(26,122,110,0.13);
    border-radius: 24px;
    background: rgba(255,255,255,0.84);
    box-shadow: 0 24px 60px rgba(13,30,28,0.11);
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.nurse-card-top {
    display: grid;
    grid-template-columns: 86px minmax(0, 1fr);
    gap: 16px;
    align-items: center;
}

.nurse-photo {
    width: 76px;
    height: 76px;
    border-radius: 24px;
    object-fit: cover;
    border: 4px solid #ffffff;
    box-shadow: 0 14px 28px rgba(13,30,28,0.16);
}

.nurse-name {
    margin: 0 0 7px;
    color: #102d29;
    font-size: 1.3rem;
    font-weight: 800;
    letter-spacing: -0.03em;
}

.nurse-place {
    color: #1a7a6e;
    font-size: 0.92rem;
    font-weight: 800;
}

.nurse-since {
    margin-top: 4px;
    color: #6b7e7a;
    font-size: 0.84rem;
    font-weight: 600;
}

.service-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.service-tag {
    display: inline-flex;
    padding: 7px 10px;
    border-radius: 999px;
    color: #244a45;
    background: rgba(26,122,110,0.08);
    border: 1px solid rgba(26,122,110,0.10);
    font-size: 0.8rem;
    font-weight: 800;
}

.nurse-contact {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.contact-box {
    min-width: 0;
    padding: 12px;
    border-radius: 16px;
    background: rgba(248,252,251,0.9);
    border: 1px solid rgba(26,122,110,0.10);
}

.contact-label {
    color: #6b7e7a;
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

.contact-value {
    margin-top: 4px;
    color: #173632;
    font-size: 0.9rem;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.nurse-card-bottom {
    margin-top: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}

.availability-note {
    color: #6b7e7a;
    font-size: 0.88rem;
    font-weight: 700;
}

.book-card-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 0 20px;
    border-radius: 999px;
    color: #ffffff;
    background: linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow: 0 16px 30px rgba(26,122,110,0.22);
    white-space: nowrap;
}

.book-card-btn:hover {
    color: #ffffff;
    transform: translateY(-1px);
}

.empty-result {
    width: min(1080px, 100%);
    margin: 0 auto;
    padding: 34px 22px;
    border-radius: 24px;
    background: rgba(255,255,255,0.84);
    border: 1px solid rgba(26,122,110,0.13);
    color: #61736f;
    text-align: center;
    font-weight: 700;
    box-shadow: 0 24px 60px rgba(13,30,28,0.10);
}

center a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 0 20px;
    border: 1px solid rgba(26,122,110,0.16);
    border-radius: 999px;
    color: #244a45;
    background: rgba(255,255,255,0.78);
}

center a:hover {
    color: #ffffff;
    background: #1a7a6e;
}

br {
    line-height: 22px;
}

@media (max-width: 760px) {
    body {
        padding: 0;
    }

    form {
        overflow-x: auto;
        margin-bottom: 38px;
    }

    form td,
    form td:first-child {
        width: auto;
        display: block;
        padding: 13px 16px;
        border-bottom: 0;
    }

    form tr {
        display: block;
        border-bottom: 1px solid rgba(26,122,110,0.10);
    }

    form tr:last-child {
        border-bottom: 0;
    }

    input[type="submit"] {
        width: 100%;
        min-width: 0;
    }

    .nurse-card-grid {
        grid-template-columns: 1fr;
    }

    .nurse-contact {
        grid-template-columns: 1fr;
    }

    .nurse-card-bottom {
        align-items: stretch;
        flex-direction: column;
    }

    .book-card-btn {
        width: 100%;
    }
}
</style>
</head>

<body>

<?php include("header.php"); ?>

<div class="nurse-page">

<h2 align="center">Available Home Nurses</h2>

<form method="post">

<table border="1" align="center" cellpadding="10">

<tr>
<td>Starting Date</td>
<td>
<input type="date"
name="txt_fordate"
value="<?php echo $fordate; ?>"
min="<?php echo date('Y-m-d'); ?>"
required />
</td>
</tr>

<tr>
<td>No of Days</td>
<td>
<input type="number"
name="txt_days"
value="<?php echo $days; ?>"
min="1"
required />
</td>
</tr>

<tr>
<td colspan="2" align="center">
<input type="submit" name="btn_search" value="Search Available Nurses" />
</td>
</tr>

</table>

</form>

<br>

<?php
if($searched==true)
{
?>

<?php
$i=0;

$bookingCheck=$con->prepare("select booking_id from tbl_booking where user_id=? and booking_status not in (2,6) and ? <= booking_todate and ? >= booking_fordate limit 1");
$bookingCheck->bind_param('iss', $_SESSION['uid'], $fordate, $todate);
$bookingCheck->execute();
$bookingCheck->store_result();
$alreadyBooked=$bookingCheck->num_rows>0;
$bookingCheck->close();

$selQry="select * from tbl_homenurse h
left join tbl_login l on h.login_id=l.login_id
inner join tbl_place p on h.place_id=p.place_id
where h.nurse_status='1'
and h.nurse_id not in
(
    select nurse_id from tbl_booking
    where booking_status not in (2,6)
    and ('".$fordate."' <= booking_todate
    and '".$todate."' >= booking_fordate)
)";

$result=$con->query($selQry);
?>

<div class="results-heading">
    <h3>Matching nurses for your dates</h3>
    <span><?php echo $fordate; ?> to <?php echo $todate; ?></span>
</div>

<div class="nurse-card-grid">

<?php

while($row=$result->fetch_assoc())
{
    $i++;

    $services="";

    $selService="select * from tbl_servicetaken st
    inner join tbl_servicetypes s on st.service_id=s.service_id
    where st.nurse_id='".$row['nurse_id']."'";

    $resService=$con->query($selService);

    while($dataService=$resService->fetch_assoc())
    {
        $services .= $dataService['service_type'].", ";
    }

    $services=rtrim($services,", ");
    $serviceList=explode(", ",$services);
?>

    <div class="nurse-card">
        <div class="nurse-card-top">
            <img class="nurse-photo" src="../Assets/File/HomeNurse/<?php echo $row['nurse_photo']; ?>" width="76" height="76" />
            <div>
                <h3 class="nurse-name"><?php echo $row['nurse_name']; ?></h3>
                <div class="nurse-place"><?php echo $row['place_name']; ?></div>
                <div class="nurse-since">CareConnect since <?php echo $row['nurse_doj']; ?></div>
            </div>
        </div>

        <div class="service-tags">
            <?php
            for($j=0;$j<count($serviceList);$j++)
            {
                if($serviceList[$j]!="")
                {
            ?>
                    <span class="service-tag"><?php echo $serviceList[$j]; ?></span>
            <?php
                }
            }
            ?>
        </div>

        <div class="nurse-contact">
            <div class="contact-box">
                <div class="contact-label">Contact</div>
                <div class="contact-value"><?php echo $row['nurse_contact']; ?></div>
            </div>
            <div class="contact-box">
                <div class="contact-label">Email</div>
                <div class="contact-value"><?php echo $row['login_email']; ?></div>
            </div>
        </div>

        <div class="nurse-card-bottom">
            <div class="availability-note">Available for <?php echo $days; ?> day(s)</div>
            <a class="book-card-btn" <?php if($alreadyBooked) { ?>onclick="return confirm('You already have a booking with another nurse during this period. Do you want to continue?');"<?php } ?> href="BookNurse.php?nid=<?php echo $row['nurse_id']; ?>&fordate=<?php echo $fordate; ?>&days=<?php echo $days; ?>">
                Book Nurse
            </a>
        </div>
    </div>

<?php
}
?>

</div>

<?php
if($i==0)
{
?>

<div class="empty-result">No nurses available for selected date range</div>

<?php
}
?>

<?php
}
?>

<br>

<center>
<a href="Homepage.php">Back</a>
</center>

</div>

<?php include("footer.php"); ?>

</body>
</html>
