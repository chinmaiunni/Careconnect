<?php
session_start();
include("../Assets/Connection/Connection.php");

if(!isset($_GET['bid']))
{
    header("location:MyFeedback.php");
    exit();
}

$bid=$_GET['bid'];

$checkQry="select * from tbl_feedback
where booking_id='".$bid."'
and user_id='".$_SESSION['uid']."'";

$checkResult=$con->query($checkQry);

if($checkResult->num_rows>0)
{
?>
<script>
alert("Feedback Already Submitted");
window.location="MyFeedback.php";
</script>
<?php
exit();
}

if(isset($_POST['btn_submit']))
{
    $rating=$_POST['sel_rating'];
    $feedback=$_POST['txt_feedback'];

    $insQry="insert into tbl_feedback
    (
        user_id,
        booking_id,
        feedback_rating,
        feedback_content,
        feedback_date
    )
    values
    (
        '".$_SESSION['uid']."',
        '".$bid."',
        '".$rating."',
        '".$feedback."',
        CURDATE()
    )";

    if($con->query($insQry))
    {
        ?>
        <script>
        alert("Thank You For Your Feedback");
        window.location="MyFeedback.php";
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
<title>CareConnect - Feedback</title>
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

.feedback-page{
    width:min(720px,calc(100% - 36px));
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

.feedback-card{
    border:1px solid rgba(26,122,110,0.13);
    border-radius:28px;
    background:rgba(255,255,255,0.88);
    box-shadow:0 26px 70px rgba(13,30,28,0.12);
    overflow:hidden;
}

.card-head{
    padding:24px 26px;
    border-bottom:1px solid rgba(26,122,110,0.10);
}

.card-head h3{
    margin:0;
    color:#102d29;
    font-size:1.35rem;
    letter-spacing:-0.03em;
}

.card-head p{
    margin:8px 0 0;
    color:#61736f;
    line-height:1.6;
    font-size:0.95rem;
}

.form-grid{
    padding:24px 26px 26px;
    display:grid;
    gap:18px;
}

.form-row{
    display:grid;
    gap:8px;
}

label{
    color:#6b7e7a;
    font-size:0.75rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.06em;
}

.star-rating{
    display:inline-flex;
    flex-direction:row-reverse;
    justify-content:flex-end;
    gap:8px;
}

.star-rating input[type="radio"]{
    display:none;
}

.star-rating label{
    font-size:42px;
    color:#d6e1de;
    cursor:pointer;
    transition:color 0.15s ease, transform 0.15s ease;
    line-height:1;
    user-select:none;
}

.star-rating input[type="radio"]:checked ~ label{
    color:#f5a623;
}

.star-rating label:hover,
.star-rating label:hover ~ label{
    color:#f5a623 !important;
    transform:scale(1.12);
}

.star-rating:hover input[type="radio"]:checked ~ label{
    color:#d6e1de;
}

.star-hint{
    color:#61736f;
    font-size:0.9rem;
    font-weight:700;
}

textarea{
    width:100%;
    min-height:150px;
    border:1px solid rgba(26,122,110,0.18);
    border-radius:22px;
    outline:none;
    padding:13px 16px;
    box-sizing:border-box;
    color:#173632;
    background:rgba(255,255,255,0.92);
    font-family:inherit;
    font-size:0.95rem;
    font-weight:700;
    resize:vertical;
}

textarea:focus{
    border-color:#1a7a6e;
    box-shadow:0 0 0 4px rgba(26,122,110,0.10);
}

.actions{
    display:flex;
    justify-content:center;
    gap:12px;
    flex-wrap:wrap;
}

.submit-btn,
.back-link{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:48px;
    padding:0 24px;
    border-radius:999px;
    text-decoration:none;
    font-family:inherit;
    font-size:0.95rem;
    font-weight:800;
}

.submit-btn{
    border:0;
    color:#ffffff;
    background:linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow:0 18px 34px rgba(26,122,110,0.24);
    cursor:pointer;
}

.back-link{
    color:#1a7a6e;
    background:rgba(255,255,255,0.82);
    border:1px solid rgba(26,122,110,0.16);
}

@media(max-width:620px){
    .feedback-page{
        width:min(100% - 24px,720px);
        padding-top:38px;
    }
}
</style>
</head>

<body>

<?php include("header.php"); ?>

<div class="feedback-page">
    <h2 class="page-title">Feedback</h2>

    <div class="feedback-card">
        <div class="card-head">
            <h3>Share Your Experience</h3>
            <p>Your feedback helps improve the care service quality.</p>
        </div>

        <form method="post" onsubmit="return validateRating()">
            <div class="form-grid">
                <div class="form-row">
                    <label>Service Rating</label>
                    <div class="star-rating">
                        <input type="radio" id="star5" name="sel_rating" value="5" onchange="updateHint(5)" />
                        <label for="star5" title="5 stars">&#9733;</label>

                        <input type="radio" id="star4" name="sel_rating" value="4" onchange="updateHint(4)" />
                        <label for="star4" title="4 stars">&#9733;</label>

                        <input type="radio" id="star3" name="sel_rating" value="3" onchange="updateHint(3)" />
                        <label for="star3" title="3 stars">&#9733;</label>

                        <input type="radio" id="star2" name="sel_rating" value="2" onchange="updateHint(2)" />
                        <label for="star2" title="2 stars">&#9733;</label>

                        <input type="radio" id="star1" name="sel_rating" value="1" onchange="updateHint(1)" />
                        <label for="star1" title="1 star">&#9733;</label>
                    </div>
                    <span class="star-hint" id="starHint">Click a star to rate</span>
                </div>

                <div class="form-row">
                    <label for="txt_feedback">Feedback</label>
                    <textarea name="txt_feedback" id="txt_feedback" required></textarea>
                </div>

                <div class="actions">
                    <input class="submit-btn" type="submit" name="btn_submit" value="Submit Feedback" />
                    <a class="back-link" href="MyFeedback.php">Back</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include("footer.php"); ?>

<script type="text/javascript">
var labels = ["", "Poor", "Fair", "Good", "Very Good", "Excellent"];

function updateHint(val) {
    document.getElementById("starHint").innerText =
        val + " star" + (val > 1 ? "s" : "") + " - " + labels[val];
}

function validateRating() {
    if (!document.querySelector('input[name="sel_rating"]:checked')) {
        alert("Please select a star rating before submitting.");
        return false;
    }
    return true;
}
</script>

</body>
</html>
