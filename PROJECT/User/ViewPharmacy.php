<?php
session_start();
include('../Assets/Connection/Connection.php');
if(!isset($_SESSION['uid'])) { header("location:../Guest/Login.php"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CareConnect - Pharmacies</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../Assets/Templates/Main/templatemo-622-clearwave.css">
<style>
body{margin:0;min-height:100vh;font-family:"DM Sans",Arial,sans-serif;color:#173632;background:radial-gradient(circle at 16% 10%,rgba(49,202,179,.2),transparent 28%),radial-gradient(circle at 90% 8%,rgba(255,255,255,.85),transparent 24%),linear-gradient(135deg,#eefaf7 0%,#f8fffd 52%,#e8f6f3 100%)}.pharmacy-page{width:min(1180px,calc(100% - 36px));margin:0 auto;padding:54px 0 0}.page-intro{max-width:680px;margin:0 auto 34px;text-align:center}.eyebrow{display:inline-flex;padding:9px 14px;border-radius:999px;color:#1a7a6e;background:rgba(26,122,110,.09);font-size:.86rem;font-weight:800}.page-title{margin:16px 0 12px;color:#102d29;font-family:"Playfair Display",Georgia,serif;font-size:clamp(2.6rem,5vw,4.8rem);line-height:.98;letter-spacing:-.045em}.page-copy{margin:0;color:#63807a;font-size:1.03rem;line-height:1.7}.pharmacy-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}.pharmacy-card{display:flex;flex-direction:column;min-height:350px;padding:24px;border:1px solid rgba(26,122,110,.13);border-radius:25px;background:rgba(255,255,255,.82);box-shadow:0 18px 45px rgba(19,62,55,.08);transition:transform .22s ease,box-shadow .22s ease}.pharmacy-card:hover{transform:translateY(-5px);box-shadow:0 24px 54px rgba(19,62,55,.14)}.card-top{display:flex;align-items:center;gap:15px}.pharmacy-photo{width:62px;height:62px;flex:0 0 62px;object-fit:cover;border-radius:18px;background:#e2f5f0;border:1px solid rgba(26,122,110,.12)}.photo-fallback{display:flex;align-items:center;justify-content:center;color:#1a7a6e;font-size:1.35rem;font-weight:800}.pharmacy-name{margin:0;color:#102d29;font-size:1.25rem;line-height:1.25}.owner-name{margin:5px 0 0;color:#6b7e7a;font-size:.9rem}.detail-list{display:grid;gap:13px;margin:28px 0}.detail{display:grid;gap:3px}.detail-label{color:#7b918c;font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase}.detail-value{color:#284d47;font-size:.94rem;line-height:1.45;overflow-wrap:anywhere}.request-btn{display:inline-flex;align-items:center;justify-content:center;min-height:47px;margin-top:auto;padding:0 16px;border-radius:14px;color:#fff;background:linear-gradient(135deg,#1a7a6e,#36b9a5);box-shadow:0 12px 22px rgba(26,122,110,.2);text-decoration:none;font-size:.91rem;font-weight:800}.request-btn:hover{filter:brightness(.96)}.empty-state{grid-column:1/-1;padding:54px 24px;border:1px dashed rgba(26,122,110,.3);border-radius:24px;color:#64807a;background:rgba(255,255,255,.58);text-align:center}.empty-state strong{display:block;margin-bottom:7px;color:#173632;font-size:1.1rem}@media(max-width:900px){.pharmacy-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:580px){.pharmacy-page{width:min(100% - 28px,1180px);padding-top:36px}.pharmacy-grid{grid-template-columns:1fr}.pharmacy-card{min-height:0}}
</style></head>
<body>
<?php include('header.php'); ?>
<main class="pharmacy-page"><section class="page-intro"><span class="eyebrow">Medicine support</span><h1 class="page-title">Choose your pharmacy</h1><p class="page-copy">Send your prescription to a registered pharmacy and follow every update from confirmation to delivery.</p></section><section class="pharmacy-grid">
<?php
$userId=(int)$_SESSION['uid'];
$userResult=$con->query("select place_id from tbl_newuser where user_id='".$userId."'");
$userData=$userResult ? $userResult->fetch_assoc() : null;
$userPlaceId=$userData ? (int)$userData['place_id'] : 0;
$i=0;$selQry="select p.*, l.login_email from tbl_pharmacy p left join tbl_login l on p.login_id=l.login_id where pharmacy_status='1' and FIND_IN_SET('".$userPlaceId."', pharmacy_delivery_areas)";$result=$con->query($selQry);
while($row=$result->fetch_assoc()) { $i++;$photo="../Assets/File/Pharmacy/".$row['pharmacy_photo']; ?>
<article class="pharmacy-card"><div class="card-top"><?php if(!empty($row['pharmacy_photo'])) { ?><img class="pharmacy-photo" src="<?php echo $photo; ?>" alt="<?php echo $row['pharmacy_name']; ?>"><?php } else { ?><div class="pharmacy-photo photo-fallback">+</div><?php } ?><div><h2 class="pharmacy-name"><?php echo $row['pharmacy_name']; ?></h2><p class="owner-name">Managed by <?php echo $row['pharmacy_owner']; ?></p></div></div><div class="detail-list"><div class="detail"><span class="detail-label">Contact</span><span class="detail-value"><?php echo $row['pharmacy_contact']; ?></span></div><div class="detail"><span class="detail-label">Email</span><span class="detail-value"><?php echo $row['login_email']; ?></span></div><div class="detail"><span class="detail-label">Address</span><span class="detail-value"><?php echo $row['pharmacy_address']; ?></span></div></div><a class="request-btn" href="SendPrescription.php?pid=<?php echo $row['pharmacy_id']; ?>">Send prescription</a></article>
<?php } if($i==0) { ?><div class="empty-state"><strong>No pharmacies deliver to your area yet</strong>Please check again later or contact a nearby pharmacy directly.</div><?php } ?>
</section></main>
<?php include('footer.php'); ?>
</body></html>
