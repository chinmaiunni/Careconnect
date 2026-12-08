<?php
session_start();
include('../Assets/Connection/Connection.php');

if(!isset($_SESSION['uid']))
{
    header("location:../Guest/Login.php");
}

$rid=$_GET['rid'];
$error="";

$selQry="select * from tbl_pharmacyrequest r
inner join tbl_pharmacy p on r.pharmacy_id=p.pharmacy_id
where r.request_id='".$rid."'
and r.user_id='".$_SESSION['uid']."'";

$result=$con->query($selQry);
$data=$result->fetch_assoc();

if(!$data || $data['request_status']!=1)
{
    ?>
    <script>
    alert("Invalid medicine request");
    window.location="MyMedicineRequests.php";
    </script>
    <?php
    exit();
}

// Count other pending or accepted requests for the same medicine.
$otherStmt=$con->prepare("select count(*) from tbl_pharmacyrequest where user_id=? and request_id!=? and lower(trim(request_medicine))=lower(trim(?)) and request_status in (0,1)");
$otherStmt->bind_param('iis', $_SESSION['uid'], $rid, $data['request_medicine']);
$otherStmt->execute();
$otherStmt->bind_result($otherRequests);
$otherStmt->fetch();
$otherStmt->close();

// Cancel only pending or accepted requests, not confirmed orders.
function cancelOtherRequests($con, $userId, $requestId, $medicine)
{
    $stmt=$con->prepare("update tbl_pharmacyrequest set request_status=2, request_reply='Cancelled by user after choosing another pharmacy.' where user_id=? and request_id!=? and lower(trim(request_medicine))=lower(trim(?)) and request_status in (0,1)");
    $stmt->bind_param('iis', $userId, $requestId, $medicine);
    $success=$stmt->execute();
    $stmt->close();
    return $success;
}

if(isset($_POST['btn_pay']))
{
    $method=$_POST['sel_payment'];
    $otp=rand(1000,9999);

    if($method=="Online")
    {
        $name=trim($_POST['txt_name']);
        $card=str_replace(" ","",$_POST['txt_card']);
        $exp=trim($_POST['txt_exp']);
        $cvv=trim($_POST['txt_cvv']);

        if(!preg_match("/^[A-Za-z ]{3,50}$/",$name))
        {
            $error="Enter valid card holder name";
        }
        else if(!preg_match("/^[0-9]{16}$/",$card))
        {
            $error="Card number must be 16 digits";
        }
        else if(!preg_match("/^(0[1-9]|1[0-2])\/[0-9]{2}$/",$exp))
        {
            $error="Expiry must be MM/YY";
        }
        else if(!preg_match("/^[0-9]{3}$/",$cvv))
        {
            $error="CVV must be 3 digits";
        }
    }

    if(($method=="COD" || $method=="Online") && $error=="")
    {
        $paymentMethod=$method=="COD" ? "Cash on Delivery" : "Online Payment";
        $status=$method=="COD" ? 3 : 4;

        // Save the order and optional cancellations together.
        $con->begin_transaction();
        $updQry="update tbl_pharmacyrequest set
                 payment_method='".$paymentMethod."', delivery_otp='".$otp."', request_status='".$status."'
                 where request_id='".$rid."' and user_id='".$_SESSION['uid']."' and request_status='1'";

        $updated=$con->query($updQry) && $con->affected_rows>0;
        $cancelled=true;
        if($updated && !empty($_POST['cancel_other']))
        {
            $cancelled=cancelOtherRequests($con, $_SESSION['uid'], $rid, $data['request_medicine']);
        }

        if($updated && $cancelled)
        {
            $con->commit();
            ?>
            <script>
            alert("Order confirmed successfully");
            window.location="MyMedicineRequests.php";
            </script>
            <?php
        }
        else
        {
            $con->rollback();
            $error="Unable to confirm the order. Please refresh and try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CareConnect - Medicine Payment</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="../Assets/Templates/Main/templatemo-622-clearwave.css" />

<script>
function togglePayment()
{
    var method=document.getElementById("sel_payment").value;

    if(method=="Online")
    {
        document.getElementById("onlineBox").style.display="grid";
    }
    else
    {
        document.getElementById("onlineBox").style.display="none";
    }
}

function formatCard(input)
{
    var value=input.value.replace(/\D/g,'').slice(0,16);
    input.value=value.replace(/(.{4})/g,'$1 ').trim();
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
    content:"Pharmacy Checkout";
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

.summary-item{
    padding:15px 0;
    border-bottom:1px solid rgba(26,122,110,0.10);
}

.summary-item:last-child{
    border-bottom:0;
}

.summary-item span{
    display:block;
    color:#6b7e7a;
    font-size:0.75rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.06em;
}

.summary-item strong{
    display:block;
    margin-top:5px;
    color:#102d29;
    font-size:1rem;
}

.summary-amount{
    margin-top:16px;
    padding:18px;
    border-radius:20px;
    background:rgba(26,122,110,0.07);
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

.form-row,
#onlineBox{
    display:grid;
    gap:8px;
}

#onlineBox{
    display:none;
    gap:16px;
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

select,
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

select:focus,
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
    <h2 class="page-title">Medicine Payment</h2>

    <div class="checkout-layout">
        <div class="summary-panel">
            <div class="summary-label">Medicine Request</div>
            <h3 class="summary-title"><?php echo $data['pharmacy_name']; ?></h3>

            <div class="summary-item">
                <span>Medicine</span>
                <strong><?php echo $data['request_medicine']; ?></strong>
            </div>

            <div class="summary-amount">
                <div class="summary-item">
                    <span>Amount To Pay</span>
                    <strong>Rs. <?php echo $data['request_amount']; ?></strong>
                </div>
            </div>
        </div>

        <div class="payment-panel">
            <div class="payment-head">
                <h3>Choose Payment Method</h3>
                <p>Select cash on delivery or complete online payment now.</p>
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
                    <label for="sel_payment">Payment Method</label>
                    <select name="sel_payment" id="sel_payment" onchange="togglePayment()" required>
                        <option value="">--Select--</option>
                        <option value="COD">Cash on Delivery</option>
                        <option value="Online">Online Payment</option>
                    </select>
                </div>

                <div id="onlineBox">
                    <div class="form-row">
                        <label>Card Holder Name</label>
                        <input type="text" name="txt_name" />
                    </div>

                    <div class="form-row">
                        <label>Card Number</label>
                        <input type="text" name="txt_card" maxlength="19" placeholder="1234 5678 9012 3456" oninput="formatCard(this)" />
                    </div>

                    <div class="two-col">
                        <div class="form-row">
                            <label>Expiry</label>
                            <input type="text" name="txt_exp" maxlength="5" placeholder="MM/YY" oninput="formatExpiry(this)" />
                        </div>
                        <div class="form-row">
                            <label>CVV</label>
                            <input type="password" name="txt_cvv" maxlength="3" oninput="onlyNumbers(this,3)" />
                        </div>
                    </div>
                </div>

                <?php if($otherRequests>0) { ?>
                <p>You have <?php echo (int)$otherRequests; ?> other pending or accepted request(s) for this medicine.</p>
                <label><input type="checkbox" name="cancel_other" value="1"> Cancel those requests when I confirm this order</label>
                <?php } ?>
                <button class="pay-btn" type="submit" name="btn_pay">Confirm Payment</button>
            </form>
        </div>
    </div>

    <div class="back-wrap">
        <a class="back-link" href="MyMedicineRequests.php">Back To Medicine Requests</a>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
