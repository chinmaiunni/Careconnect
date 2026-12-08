<?php
session_start();
include("../Assets/Connection/Connection.php");

$booking=$_GET['bid'];

$selQry="select * from tbl_booking b
inner join tbl_homenurse h on b.nurse_id=h.nurse_id
where b.booking_id='".$booking."'";

$result=$con->query($selQry);
$data=$result->fetch_assoc();

if(isset($_POST['btn_submit']))
{
    $title=$_POST['txt_title'];
    $content=$_POST['txt_content'];

    $insQry="insert into tbl_complaint
    (
        user_id,
        nurse_id,
        booking_id,
        complaint_title,
        complaint_content,
        complaint_date,
        complaint_reply,
        complaint_status
    )
    values
    (
        '".$_SESSION['uid']."',
        '".$data['nurse_id']."',
        '".$booking."',
        '".$title."',
        '".$content."',
        CURDATE(),
        '',
        '0'
    )";

    if($con->query($insQry))
    {
        ?>
        <script>
        alert("Complaint Submitted Successfully");
        window.location="MyBookings.php";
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
<title>CareConnect - Complaint</title>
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

.complaint-page{
    width:min(760px,calc(100% - 36px));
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
    content:"CareConnect Support";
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

.complaint-card{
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
    gap:16px;
}

.info-box{
    padding:15px;
    border-radius:18px;
    background:rgba(26,122,110,0.055);
    border:1px solid rgba(26,122,110,0.10);
}

.label{
    color:#6b7e7a;
    font-size:0.75rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.06em;
}

.value{
    margin-top:5px;
    color:#102d29;
    font-size:1rem;
    font-weight:800;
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

input[type="text"],
textarea{
    width:100%;
    border:1px solid rgba(26,122,110,0.18);
    outline:none;
    padding:13px 16px;
    box-sizing:border-box;
    color:#173632;
    background:rgba(255,255,255,0.92);
    font-family:inherit;
    font-size:0.95rem;
    font-weight:700;
}

input[type="text"]{
    min-height:48px;
    border-radius:999px;
}

textarea{
    min-height:150px;
    border-radius:22px;
    resize:vertical;
}

input:focus,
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
    .complaint-page{
        width:min(100% - 24px,760px);
        padding-top:38px;
    }
}
</style>
</head>

<body>

<?php include("header.php"); ?>

<div class="complaint-page">
    <h2 class="page-title">Complaint</h2>

    <div class="complaint-card">
        <div class="card-head">
            <h3>Complaint Against Home Nurse</h3>
            <p>Submit your concern clearly. Admin will review and reply from the complaint section.</p>
        </div>

        <form method="post">
            <div class="form-grid">
                <div class="info-box">
                    <div class="label">Nurse Name</div>
                    <div class="value"><?php echo $data['nurse_name']; ?></div>
                </div>

                <div class="form-row">
                    <label for="txt_title">Complaint Title</label>
                    <input type="text" name="txt_title" id="txt_title" required />
                </div>

                <div class="form-row">
                    <label for="txt_content">Complaint Description</label>
                    <textarea name="txt_content" id="txt_content" required></textarea>
                </div>

                <div class="actions">
                    <input class="submit-btn" type="submit" name="btn_submit" value="Submit Complaint" />
                    <a class="back-link" href="MyBookings.php">Back</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
