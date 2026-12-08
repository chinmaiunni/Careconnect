<?php
session_start();
include('../Assets/Connection/Connection.php');

$nurse=$_GET['nid'];
$fordate=$_GET['fordate'];
$days=$_GET['days'];

$todate=date('Y-m-d', strtotime($fordate . ' +'.($days-1).' days'));

if(isset($_POST['btn_book']))
{
    $service=$_POST['sel_service'];
    $fordate=$_POST['txt_fordate'];
    $days=$_POST['txt_days'];
    $amount=$_POST['txt_amount'];

    $todate=date('Y-m-d', strtotime($fordate . ' +'.($days-1).' days'));

    if($days > 28)
    {
        $package=2;
    }
    else
    {
        $package=1;
    }

    $checkQry="select * from tbl_booking
               where nurse_id='".$nurse."'
               and booking_status not in (2,6)
               and ('".$fordate."' <= booking_todate
               and '".$todate."' >= booking_fordate)";

    $checkResult=$con->query($checkQry);

    if($checkResult->num_rows > 0)
    {
        ?>
        <script>
        alert("This nurse is not available for the selected date range");
        window.location="ViewNurses.php";
        </script>
        <?php
    }
    else
    {
        $insQry="insert into tbl_booking
        (
            user_id,
            nurse_id,
            service_id,
            booking_fordate,
            booking_todate,
            booking_days,
            booking_amount,
            package_id,
            booking_status
        )
        values
        (
            '".$_SESSION['uid']."',
            '".$nurse."',
            '".$service."',
            '".$fordate."',
            '".$todate."',
            '".$days."',
            '".$amount."',
            '".$package."',
            '0'
        )";

        if($con->query($insQry))
        {
            ?>
            <script>
            alert("Booking Added Successfully");
            window.location="MyBookings.php";
            </script>
            <?php
        }
    }
}

$selNurse="select * from tbl_homenurse h
left join tbl_login l on h.login_id=l.login_id
left join tbl_place p on h.place_id=p.place_id
where h.nurse_id='".$nurse."'";

$resNurse=$con->query($selNurse);
$dataNurse=$resNurse->fetch_assoc();

$profileServices="";
$selProfileService="select * from tbl_servicetaken st
inner join tbl_servicetypes s
on st.service_id=s.service_id
where st.nurse_id='".$nurse."'";

$resProfileService=$con->query($selProfileService);

while($rowProfileService=$resProfileService->fetch_assoc())
{
    $profileServices .= $rowProfileService['service_type'].", ";
}

$profileServices=rtrim($profileServices,", ");
$profileServiceList=explode(", ",$profileServices);
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Book Nurse</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="../Assets/Templates/Main/templatemo-622-clearwave.css" />

<script>

function getAmount()
{
    var sid=document.getElementById("sel_service").value;
    var days=document.getElementById("txt_days").value;

    if(sid!="" && days!="")
    {
        var ajax=new XMLHttpRequest();

        ajax.open("GET","AjaxAmount.php?sid="+sid+"&days="+days,true);

        ajax.onreadystatechange=function()
        {
            if(ajax.readyState==4 && ajax.status==200)
            {
                document.getElementById("txt_amount").value=ajax.responseText;
            }
        }

        ajax.send();
    }
}

</script>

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

.book-page {
    width: min(1080px, calc(100% - 36px));
    margin: 0 auto;
    padding: 54px 0 0;
}

.book-title {
    margin: 0 auto 36px;
    color: #102d29;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(2.7rem, 5vw, 5rem);
    line-height: 0.96;
    letter-spacing: -0.04em;
    text-align: center;
}

.book-title:before {
    content: "CareConnect Booking";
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

.booking-layout {
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    gap: 22px;
    align-items: start;
}

.nurse-summary,
.booking-card {
    border: 1px solid rgba(26,122,110,0.13);
    border-radius: 28px;
    background: rgba(255,255,255,0.86);
    box-shadow: 0 26px 70px rgba(13,30,28,0.12);
}

.nurse-summary {
    padding: 26px;
    position: sticky;
    top: 112px;
}

.summary-photo {
    width: 94px;
    height: 94px;
    border-radius: 28px;
    object-fit: cover;
    border: 5px solid #ffffff;
    box-shadow: 0 16px 32px rgba(13,30,28,0.16);
}

.summary-name {
    margin: 18px 0 8px;
    color: #102d29;
    font-size: 1.55rem;
    font-weight: 800;
    letter-spacing: -0.035em;
}

.summary-pill {
    display: inline-flex;
    margin-bottom: 22px;
    padding: 8px 12px;
    border-radius: 999px;
    color: #1a7a6e;
    background: rgba(26,122,110,0.09);
    font-size: 0.84rem;
    font-weight: 800;
}

.summary-list {
    display: grid;
    gap: 11px;
}

.summary-list.two-col {
    grid-template-columns: 1fr 1fr;
}

.summary-item {
    padding: 13px;
    border-radius: 17px;
    background: rgba(248,252,251,0.9);
    border: 1px solid rgba(26,122,110,0.10);
}

.summary-label {
    color: #6b7e7a;
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

.summary-value {
    margin-top: 5px;
    color: #173632;
    font-size: 0.98rem;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.profile-services {
    margin-top: 18px;
}

.profile-service-title {
    margin-bottom: 10px;
    color: #102d29;
    font-size: 0.95rem;
    font-weight: 800;
}

.profile-service-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.profile-service-tags span {
    display: inline-flex;
    padding: 7px 10px;
    border-radius: 999px;
    color: #244a45;
    background: rgba(26,122,110,0.08);
    border: 1px solid rgba(26,122,110,0.10);
    font-size: 0.8rem;
    font-weight: 800;
}

.profile-note {
    margin-top: 18px;
    padding: 14px;
    border-radius: 18px;
    color: #61736f;
    background: rgba(26,122,110,0.055);
    line-height: 1.6;
    font-size: 0.9rem;
    font-weight: 700;
}

.booking-card {
    overflow: hidden;
}

.booking-card-head {
    padding: 24px 26px;
    border-bottom: 1px solid rgba(26,122,110,0.10);
}

.booking-card-head h3 {
    margin: 0;
    color: #102d29;
    font-size: 1.35rem;
    letter-spacing: -0.03em;
}

.booking-card-head p {
    margin: 8px 0 0;
    color: #61736f;
    line-height: 1.6;
    font-size: 0.95rem;
}

form {
    margin: 0;
}

form table {
    width: 100%;
    border: 0 !important;
    border-collapse: separate;
    border-spacing: 0;
}

form td {
    padding: 16px 26px;
    border: 0;
    border-bottom: 1px solid rgba(26,122,110,0.10);
    color: #244a45;
    font-size: 0.96rem;
    font-weight: 800;
}

form td:first-child {
    width: 35%;
}

form tr:last-child td {
    border-bottom: 0;
    padding: 22px 26px 26px;
    text-align: center;
    background: rgba(26,122,110,0.035);
}

.readonly-value {
    color: #102d29;
    font-size: 1rem;
    font-weight: 800;
}

select,
input[type="text"] {
    width: 100%;
    min-height: 46px;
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

select:focus,
input[type="text"]:focus {
    border-color: #1a7a6e;
    box-shadow: 0 0 0 4px rgba(26,122,110,0.10);
}

input[type="submit"] {
    min-height: 50px;
    min-width: 220px;
    padding: 0 30px;
    border: 0;
    border-radius: 999px;
    color: #ffffff;
    background: linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow: 0 18px 34px rgba(26,122,110,0.24);
    font-family: inherit;
    font-size: 0.98rem;
    font-weight: 800;
    cursor: pointer;
}

input[type="submit"]:hover {
    transform: translateY(-1px);
    box-shadow: 0 22px 42px rgba(26,122,110,0.28);
}

.back-wrap {
    margin-top: 24px;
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

@media(max-width:900px) {
    .booking-layout {
        grid-template-columns: 1fr;
    }

    .nurse-summary {
        position: static;
    }
}

@media(max-width:620px) {
    .book-page {
        width: min(100% - 24px, 1080px);
        padding-top: 38px;
    }

    form td,
    form td:first-child {
        width: auto;
        display: block;
        padding: 13px 18px;
        border-bottom: 0;
    }

    form tr {
        display: block;
        border-bottom: 1px solid rgba(26,122,110,0.10);
    }

    form tr:last-child {
        border-bottom: 0;
    }

    .summary-list.two-col {
        grid-template-columns: 1fr;
    }

    input[type="submit"] {
        width: 100%;
        min-width: 0;
    }
}
</style>

</head>

<body>

<?php include("header.php"); ?>

<div class="book-page">

<h2 class="book-title" align="center">Book Nurse</h2>

<div class="booking-layout">

<div class="nurse-summary">
    <img class="summary-photo" src="../Assets/File/HomeNurse/<?php echo $dataNurse['nurse_photo']; ?>" width="94" height="94" />
    <h3 class="summary-name"><?php echo $dataNurse['nurse_name']; ?></h3>
    <div class="summary-pill">Selected home nurse</div>

    <div class="summary-list two-col">
        <div class="summary-item">
            <div class="summary-label">Place</div>
            <div class="summary-value"><?php echo $dataNurse['place_name']; ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Experience</div>
            <div class="summary-value"><?php echo $dataNurse['nurse_experience']; ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Qualification</div>
            <div class="summary-value"><?php echo $dataNurse['nurse_qualification']; ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">CareConnect Since</div>
            <div class="summary-value"><?php echo $dataNurse['nurse_doj']; ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Contact</div>
            <div class="summary-value"><?php echo $dataNurse['nurse_contact']; ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Email</div>
            <div class="summary-value"><?php echo $dataNurse['login_email']; ?></div>
        </div>
    </div>

    <div class="profile-services">
        <div class="profile-service-title">Care services offered</div>
        <div class="profile-service-tags">
            <?php
            for($i=0;$i<count($profileServiceList);$i++)
            {
                if($profileServiceList[$i]!="")
                {
            ?>
                    <span><?php echo $profileServiceList[$i]; ?></span>
            <?php
                }
            }
            ?>
        </div>
    </div>

    <div class="profile-note">
        Review the nurse profile here, then confirm your date and service details on the right.
    </div>
</div>

<div class="booking-card">
    <div class="booking-card-head">
        <h3>Confirm your care service</h3>
        <p>Select the service type offered by this nurse. Amount will be calculated automatically.</p>
    </div>

<form method="post">

<table border="1" align="center">

<tr>
<td>Nurse Name</td>
<td><span class="readonly-value"><?php echo $dataNurse['nurse_name']; ?></span></td>
</tr>

<tr>
<td>Starting Date</td>
<td>
<span class="readonly-value"><?php echo $fordate; ?></span>
<input type="hidden" name="txt_fordate" value="<?php echo $fordate; ?>" />
</td>
</tr>

<tr>
<td>No of Days</td>
<td>
<span class="readonly-value"><?php echo $days; ?></span>
<input type="hidden" name="txt_days" id="txt_days" value="<?php echo $days; ?>" />
</td>
</tr>

<tr>
<td>Ending Date</td>
<td><span class="readonly-value"><?php echo $todate; ?></span></td>
</tr>

<tr>
<td>Service Type</td>
<td>

<select name="sel_service"
id="sel_service"
onchange="getAmount()"
required>

<option value="">--Select Service--</option>

<?php
$selService="select * from tbl_servicetaken st
inner join tbl_servicetypes s
on st.service_id=s.service_id
where st.nurse_id='".$nurse."'";

$resService=$con->query($selService);

while($rowService=$resService->fetch_assoc())
{
?>
<option value="<?php echo $rowService['service_id']; ?>">
<?php echo $rowService['service_type']; ?>
</option>
<?php
}

?>

</select>

</td>
</tr>

<tr>
<td>Amount</td>
<td>
<input type="text"
name="txt_amount"
id="txt_amount"
readonly
required />
</td>
</tr>

<tr>
<td colspan="2" align="center">
<input type="submit"
name="btn_book"
value="Book Now" />
</td>
</tr>

</table>

</form>

</div>

</div>

<div class="back-wrap">
<a class="back-link" href="ViewNurses.php">Back To Nurses</a>
</div>

</div>

<?php include("footer.php"); ?>

</body>
</html>
