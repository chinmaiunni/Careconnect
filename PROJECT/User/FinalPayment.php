<?php
session_start();
include("../Assets/Connection/Connection.php");

if(!isset($_SESSION['uid']))
{
    header("location:../Guest/Login.php");
}

if(!isset($_GET['bid']))
{
    header("location:MyBookings.php");
}

$bid=$_GET['bid'];
$uid=$_SESSION['uid'];
$error="";

$selQry="select * from tbl_booking
         where booking_id='".$bid."'
         and user_id='".$uid."'";

$result=$con->query($selQry);
$data=$result->fetch_assoc();

if(!$data)
{
    ?>
    <script>
    alert("Invalid Booking");
    window.location="MyBookings.php";
    </script>
    <?php
    exit();
}

if($data['booking_status']!=4)
{
    ?>
    <script>
    alert("Final payment is not allowed for this booking");
    window.location="MyBookings.php";
    </script>
    <?php
    exit();
}

$totalAmount=$data['booking_amount'];
$advanceAmount=$data['booking_advance'];

if($advanceAmount==0)
{
    $advanceAmount=$totalAmount*0.10;
}

$remainingAmount=$totalAmount-$advanceAmount;
$finalAmount=$remainingAmount;

if(isset($_POST['btn_pay']))
{
    $name=trim($_POST['txt_name']);
    $card=str_replace(" ","",$_POST['txt_card']);
    $exp=trim($_POST['txt_exp']);
    $cvv=trim($_POST['txt_cvv']);

    if(!preg_match("/^(?=.*[A-Za-z])[A-Za-z ]{3,50}$/",$name))
    {
        $error="Enter a valid card holder name";
    }
    else if(!preg_match("/^[0-9]{16}$/",$card))
    {
        $error="Card number must be 16 digits";
    }
    else if(!preg_match("/^(0[1-9]|1[0-2])\/[0-9]{2}$/",$exp))
    {
        $error="Expiry date must be in MM/YY format";
    }
    else if(!preg_match("/^[0-9]{3}$/",$cvv))
    {
        $error="CVV must be 3 digits";
    }
    else
    {
        $month=substr($exp,0,2);
        $year="20".substr($exp,3,2);

        if($year < date("Y") || ($year == date("Y") && $month < date("m")))
        {
            $error="Card is expired";
        }
        else
        {
            $updQry="update tbl_booking
                     set booking_status='5'
                     where booking_id='".$bid."'
                     and user_id='".$uid."'
                     and booking_status='4'";

            if($con->query($updQry))
            {
                ?>
                <script>
                alert("Final Payment Successful");
                window.location="MyBookings.php";
                </script>
                <?php
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CareConnect - Final Payment</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="../Assets/Templates/Main/templatemo-622-clearwave.css" />

<script>
function formatCardNumber(input)
{
    var value=input.value.replace(/\D/g,'').slice(0,16);
    var formatted=value.replace(/(.{4})/g,'$1 ').trim();
    input.value=formatted;
}

function formatExpiry(input)
{
    var value=input.value.replace(/\D/g,'').slice(0,4);

    if(value.length>=3)
    {
        value=value.slice(0,2)+"/"+value.slice(2);
    }

    input.value=value;
}

function onlyNumbers(input,max)
{
    input.value=input.value.replace(/\D/g,'').slice(0,max);
}
</script>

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

.payment-page{
    width:min(1040px,calc(100% - 36px));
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
    content:"CareConnect Checkout";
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

.checkout-layout{
    display:grid;
    grid-template-columns:0.9fr 1.1fr;
    gap:22px;
    align-items:start;
}

.summary-panel,
.payment-panel{
    border:1px solid rgba(26,122,110,0.13);
    border-radius:28px;
    background:rgba(255,255,255,0.88);
    box-shadow:0 26px 70px rgba(13,30,28,0.12);
    overflow:hidden;
}

.summary-panel{
    padding:26px;
}

.summary-label{
    display:inline-flex;
    padding:8px 12px;
    border-radius:999px;
    color:#1a7a6e;
    background:rgba(26,122,110,0.09);
    font-size:0.82rem;
    font-weight:800;
}

.summary-title{
    margin:18px 0 8px;
    color:#102d29;
    font-size:1.42rem;
    font-weight:800;
    letter-spacing:-0.03em;
}

.summary-copy{
    margin:0 0 20px;
    color:#61736f;
    line-height:1.65;
    font-size:0.95rem;
}

.amount-row{
    display:flex;
    justify-content:space-between;
    gap:18px;
    padding:15px 0;
    border-bottom:1px solid rgba(26,122,110,0.10);
    color:#244a45;
    font-weight:700;
}

.amount-row strong{
    color:#102d29;
}

.amount-row.final{
    margin-top:8px;
    padding:18px;
    border:0;
    border-radius:20px;
    background:rgba(26,122,110,0.07);
    color:#102d29;
    font-size:1.06rem;
    font-weight:800;
}

.payment-head{
    padding:24px 26px;
    border-bottom:1px solid rgba(26,122,110,0.10);
}

.payment-head h3{
    margin:0;
    color:#102d29;
    font-size:1.35rem;
    letter-spacing:-0.03em;
}

.payment-head p{
    margin:8px 0 0;
    color:#61736f;
    line-height:1.6;
    font-size:0.95rem;
}

.payment-form{
    padding:24px 26px 26px;
    display:grid;
    gap:16px;
}

.form-row{
    display:grid;
    gap:8px;
}

.two-col{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
}

label{
    color:#6b7e7a;
    font-size:0.75rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.06em;
}

input[type=text],
input[type=password]{
    width:100%;
    min-height:48px;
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

input:focus{
    border-color:#1a7a6e;
    box-shadow:0 0 0 4px rgba(26,122,110,0.10);
}

.error{
    padding:13px 15px;
    border-radius:18px;
    color:#9b2f2f;
    background:#ffe8e8;
    border:1px solid #ffcaca;
    font-weight:800;
    text-align:center;
}

.pay-btn{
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

.pay-btn:hover{
    transform:translateY(-1px);
    box-shadow:0 22px 42px rgba(26,122,110,0.28);
}

.back-wrap{
    margin-top:24px;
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

@media(max-width:860px){
    .checkout-layout{ grid-template-columns:1fr; }
}

@media(max-width:620px){
    .payment-page{
        width:min(100% - 24px,1040px);
        padding-top:38px;
    }

    .two-col{ grid-template-columns:1fr; }
}
</style>
</head>

<body>

<?php include("header.php"); ?>

<div class="payment-page">
    <h2 class="page-title">Final Payment</h2>

    <div class="checkout-layout">
        <div class="summary-panel">
            <div class="summary-label">Final Step</div>
            <h3 class="summary-title">Close the care payment</h3>
            <p class="summary-copy">This payment includes the remaining amount for the booked service.</p>

            <div class="amount-row">
                <span>Total Service Amount</span>
                <strong>Rs. <?php echo $totalAmount; ?></strong>
            </div>
            <div class="amount-row">
                <span>Advance Paid</span>
                <strong>Rs. <?php echo $advanceAmount; ?></strong>
            </div>
            <div class="amount-row">
                <span>Remaining Amount</span>
                <strong>Rs. <?php echo $remainingAmount; ?></strong>
            </div>
            <div class="amount-row final">
                <span>Final Amount To Pay</span>
                <strong>Rs. <?php echo $finalAmount; ?></strong>
            </div>
        </div>

        <div class="payment-panel">
            <div class="payment-head">
                <h3>Payment Details</h3>
                <p>Enter card details to complete the final payment.</p>
            </div>

            <form method="post" class="payment-form">
                <?php
                if($error!="")
                {
                ?>
                <div class="error"><?php echo $error; ?></div>
                <?php
                }
                ?>

                <div class="form-row">
                    <label>Card Holder Name</label>
                    <input type="text" name="txt_name" minlength="3" maxlength="50" pattern="(?=.*[A-Za-z])[A-Za-z ]{3,50}" title="Enter a 3 to 50 character card holder name using letters and spaces" autocomplete="cc-name" required />
                </div>

                <div class="form-row">
                    <label>Card Number</label>
                    <input type="text" name="txt_card" maxlength="19" pattern="[0-9 ]{19}" placeholder="1234 5678 9012 3456" title="Enter 16 digit card number" oninput="formatCardNumber(this)" required />
                </div>

                <div class="two-col">
                    <div class="form-row">
                        <label>Expiry Date</label>
                        <input type="text" name="txt_exp" placeholder="MM/YY" maxlength="5" pattern="(0[1-9]|1[0-2])/[0-9]{2}" oninput="formatExpiry(this)" required />
                    </div>
                    <div class="form-row">
                        <label>CVV</label>
                        <input type="password" name="txt_cvv" maxlength="3" pattern="[0-9]{3}" title="Enter 3 digit CVV" oninput="onlyNumbers(this,3)" required />
                    </div>
                </div>

                <button class="pay-btn" type="submit" name="btn_pay">Pay Rs. <?php echo $finalAmount; ?></button>
            </form>
        </div>
    </div>

    <div class="back-wrap">
        <a class="back-link" href="MyBookings.php">Back To Bookings</a>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
