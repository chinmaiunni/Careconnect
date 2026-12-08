<?php
session_start();
include("../Assets/Connection/Connection.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>CareConnect - My Complaints</title>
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

.complaint-table{
    width:100%;
    min-width:920px;
    border-collapse:separate;
    border-spacing:0;
}

.complaint-table th{
    padding:15px 16px;
    color:#ffffff;
    background:#146b61;
    font-size:0.76rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.06em;
    text-align:left;
}

.complaint-table td{
    padding:15px 16px;
    border-bottom:1px solid rgba(26,122,110,0.10);
    color:#244a45;
    font-size:0.9rem;
    vertical-align:top;
}

.complaint-table tr:last-child td{
    border-bottom:0;
}

.complaint-table tbody tr:hover td{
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

.status-pill{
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

.pending{
    color:#8a6500;
    background:#fff4d8;
}

.replied{
    color:#16834d;
    background:#e7f8ef;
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
    <h2 class="page-title">My Complaints</h2>

    <div class="panel">
        <div class="panel-head">
            <h3>Complaint History</h3>
            <span>Replies and status</span>
        </div>

<?php
$i=0;

$selQry="select * from tbl_complaint c
inner join tbl_homenurse h
on c.nurse_id=h.nurse_id
where c.user_id='".$_SESSION['uid']."'
order by c.complaint_id desc";

$result=$con->query($selQry);

if($result->num_rows>0)
{
?>

        <div class="table-wrap">
            <table class="complaint-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nurse</th>
                        <th>Complaint</th>
                        <th>Date</th>
                        <th>Reply</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

<?php
    while($row=$result->fetch_assoc())
    {
        $i++;

        if($row['complaint_status']==0)
        {
            $status="Pending";
            $statusClass="pending";
        }
        else
        {
            $status="Replied";
            $statusClass="replied";
        }
?>

                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><span class="main-text"><?php echo $row['nurse_name']; ?></span></td>
                        <td>
                            <span class="main-text"><?php echo $row['complaint_title']; ?></span>
                            <span class="sub-text"><?php echo $row['complaint_content']; ?></span>
                        </td>
                        <td><?php echo $row['complaint_date']; ?></td>
                        <td>
                            <?php
                            if($row['complaint_reply']=="")
                            {
                                echo "Waiting for Reply";
                            }
                            else
                            {
                                echo $row['complaint_reply'];
                            }
                            ?>
                        </td>
                        <td><span class="status-pill <?php echo $statusClass; ?>"><?php echo $status; ?></span></td>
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

        <div class="empty-box">No complaints submitted yet.</div>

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
