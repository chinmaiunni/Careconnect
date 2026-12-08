<?php
session_start();
include("../Assets/Connection/Connection.php");

$nurse=$_SESSION['nid'];

if(isset($_POST['btn_submit']))
{
    $service=$_POST['sel_service'];

    $checkQry="select * from tbl_servicetaken
               where nurse_id='".$nurse."'
               and service_id='".$service."'";

    $checkRes=$con->query($checkQry);

    if($checkRes->num_rows>0)
    {
        ?>
        <script>
        alert("Service Already Added");
        window.location="SelectServices.php";
        </script>
        <?php
    }
    else
    {
        $insQry="insert into tbl_servicetaken
                (nurse_id,service_id)
                values
                ('".$nurse."','".$service."')";

        if($con->query($insQry))
        {
            ?>
            <script>
            alert("Service Added Successfully");
            window.location="SelectServices.php";
            </script>
            <?php
        }
    }
}

if(isset($_GET['did']))
{
    $delQry="delete from tbl_servicetaken
             where servicetaken_id='".$_GET['did']."'
             and nurse_id='".$nurse."'";

    if($con->query($delQry))
    {
        ?>
        <script>
        alert("Deleted Successfully");
        window.location="SelectServices.php";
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
<title>CareConnect - Select Services</title>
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

.services-page{
    width:min(980px,calc(100% - 36px));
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
    content:"Nurse Services";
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

.add-card,
.service-panel{
    border:1px solid rgba(26,122,110,0.13);
    border-radius:28px;
    background:rgba(255,255,255,0.88);
    box-shadow:0 26px 70px rgba(13,30,28,0.12);
    overflow:hidden;
}

.add-card{
    margin-bottom:24px;
}

.card-head,
.panel-head{
    padding:22px 24px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    border-bottom:1px solid rgba(26,122,110,0.10);
}

.card-head h3,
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

.add-form{
    padding:24px;
    display:grid;
    grid-template-columns:minmax(0,1fr) auto;
    gap:14px;
    align-items:end;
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

select{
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

select:focus{
    border-color:#1a7a6e;
    box-shadow:0 0 0 4px rgba(26,122,110,0.10);
}

input[type="submit"]{
    min-height:48px;
    padding:0 24px;
    border:0;
    border-radius:999px;
    color:#ffffff;
    background:linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow:0 18px 34px rgba(26,122,110,0.24);
    font-family:inherit;
    font-size:0.95rem;
    font-weight:800;
    cursor:pointer;
    white-space:nowrap;
}

input[type="submit"]:hover{
    transform:translateY(-1px);
    box-shadow:0 22px 42px rgba(26,122,110,0.28);
}

.table-wrap{
    overflow-x:auto;
}

.service-table{
    width:100%;
    min-width:720px;
    border-collapse:separate;
    border-spacing:0;
}

.service-table th{
    padding:15px 16px;
    color:#ffffff;
    background:#146b61;
    font-size:0.76rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.06em;
    text-align:left;
}

.service-table th:first-child{
    width:64px;
}

.service-table td{
    padding:16px;
    border-bottom:1px solid rgba(26,122,110,0.10);
    color:#244a45;
    font-size:0.92rem;
    vertical-align:middle;
}

.service-table tr:last-child td{
    border-bottom:0;
}

.service-table tbody tr:hover td{
    background:rgba(26,122,110,0.045);
}

.service-name{
    color:#102d29;
    font-size:1rem;
    font-weight:800;
}

.amount{
    color:#102d29;
    font-weight:800;
}

.delete-link{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:34px;
    padding:0 13px;
    border-radius:999px;
    color:#ffffff;
    background:#f26d6d;
    box-shadow:0 10px 20px rgba(242,109,109,0.16);
    text-decoration:none;
    font-size:0.82rem;
    font-weight:800;
}

.empty-box{
    padding:30px 22px;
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

@media(max-width:720px){
    .services-page{
        width:min(100% - 24px,980px);
        padding-top:38px;
    }

    .add-form{
        grid-template-columns:1fr;
    }

    input[type="submit"]{
        width:100%;
    }

    .card-head,
    .panel-head{
        align-items:flex-start;
        flex-direction:column;
    }
}
</style>
</head>

<body>

<?php include("header.php"); ?>

<div class="services-page">
    <h2 class="page-title">Select Services</h2>

    <div class="add-card">
        <div class="card-head">
            <h3>Add Care Service</h3>
        </div>

        <form method="post" class="add-form">
            <div class="form-row">
                <label for="sel_service">Service</label>
                <select name="sel_service" id="sel_service" required>
                    <option value="">--Select Service--</option>

                    <?php
                    $selService="select * from tbl_servicetypes
                                 where service_id not in
                                 (
                                    select service_id from tbl_servicetaken
                                    where nurse_id='".$nurse."'
                                 )";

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
            </div>

            <input type="submit" name="btn_submit" value="Add Service" />
        </form>
    </div>

    <div class="service-panel">
        <div class="panel-head">
            <h3>Selected Services</h3>
            <span>Daily and monthly charges</span>
        </div>

<?php
$i=0;

$selQry="select st.servicetaken_id,
         s.service_type,
         d.amount as daily_amount,
         m.amount as monthly_amount
         from tbl_servicetaken st
         inner join tbl_servicetypes s
         on st.service_id=s.service_id
         left join tbl_servicecharge d
         on s.service_id=d.service_id and d.package_id='1'
         left join tbl_servicecharge m
         on s.service_id=m.service_id and m.package_id='2'
         where st.nurse_id='".$nurse."'";

$result=$con->query($selQry);

if($result->num_rows>0)
{
?>

        <div class="table-wrap">
            <table class="service-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Service Type</th>
                        <th>Daily Charge</th>
                        <th>Monthly Charge</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

<?php
    while($row=$result->fetch_assoc())
    {
        $i++;
?>

                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><div class="service-name"><?php echo $row['service_type']; ?></div></td>
                        <td><span class="amount">Rs. <?php echo $row['daily_amount']; ?></span></td>
                        <td><span class="amount">Rs. <?php echo $row['monthly_amount']; ?></span></td>
                        <td>
                            <a class="delete-link" href="SelectServices.php?did=<?php echo $row['servicetaken_id']; ?>"
                            onclick="return confirm('Are you sure you want to delete this service?')">
                            Delete
                            </a>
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

        <div class="empty-box">No services selected yet.</div>

<?php
}
?>

    </div>

    <div class="back-wrap">
        <a class="back-link" href="Homepage.php">Back To Dashboard</a>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
