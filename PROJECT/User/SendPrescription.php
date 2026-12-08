<?php
session_start();
include('../Assets/Connection/Connection.php');
if(!isset($_SESSION['uid'])) { header("location:../Guest/Login.php"); }
$pid=$_GET['pid'];
$selQry="select * from tbl_pharmacy where pharmacy_id='".$pid."' and pharmacy_status='1'";
$result=$con->query($selQry);$data=$result->fetch_assoc();
if(!$data) { ?><script>alert("Invalid Pharmacy");window.location="ViewPharmacy.php";</script><?php exit(); }
$pendingMedicines=[];
$pendingStmt=$con->prepare("select request_medicine from tbl_pharmacyrequest where user_id=? and pharmacy_id=? and request_status in (0,1)");
$pendingStmt->bind_param('ii', $_SESSION['uid'], $pid);
$pendingStmt->execute();
$pendingStmt->bind_result($pendingMedicine);
while($pendingStmt->fetch()) { $pendingMedicines[]=trim($pendingMedicine); }
$pendingStmt->close();
if(isset($_POST['btn_submit']))
{
    $medicine=mysqli_real_escape_string($con,$_POST['txt_medicine']);$message=mysqli_real_escape_string($con,$_POST['txt_message']);
    $prescription=$_FILES['file_prescription']['name'];$tmp=$_FILES['file_prescription']['tmp_name'];
    $ext=strtolower(pathinfo($prescription,PATHINFO_EXTENSION));$allowed=array("jpg","jpeg","png","pdf");
    if(!in_array($ext,$allowed)){ ?><script>alert("Only JPG, JPEG, PNG or PDF files are allowed");</script><?php }
    else
    {
        $folder="../Assets/File/Prescription/";
        if(!file_exists($folder)){mkdir($folder,0777,true);}
        $newFile="Prescription_".time().".".$ext;move_uploaded_file($tmp,$folder.$newFile);
        $insQry="insert into tbl_pharmacyrequest (user_id,pharmacy_id,request_medicine,request_message,request_prescription,request_date,request_amount,request_reply,payment_method,delivery_otp,request_status) values ('".$_SESSION['uid']."','".$pid."','".$medicine."','".$message."','".$newFile."',CURDATE(),'0','','','','0')";
        if($con->query($insQry)){ ?><script>alert("Prescription sent successfully");window.location="MyMedicineRequests.php";</script><?php }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>CareConnect - Send Prescription</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet"><link rel="stylesheet" href="../Assets/Templates/Main/templatemo-622-clearwave.css"><style>
body{margin:0;min-height:100vh;font-family:"DM Sans",Arial,sans-serif;color:#173632;background:radial-gradient(circle at 16% 10%,rgba(49,202,179,.2),transparent 28%),linear-gradient(135deg,#eefaf7,#f8fffd 52%,#e8f6f3)}.request-page{width:min(920px,calc(100% - 36px));margin:0 auto;padding-top:54px}.back-link{display:inline-flex;align-items:center;gap:8px;margin-bottom:24px;color:#1a7a6e;text-decoration:none;font-size:.92rem;font-weight:800}.request-card{display:grid;grid-template-columns:.78fr 1.22fr;overflow:hidden;border:1px solid rgba(26,122,110,.13);border-radius:28px;background:rgba(255,255,255,.86);box-shadow:0 24px 55px rgba(19,62,55,.1)}.request-aside{padding:42px 34px;color:#effffb;background:linear-gradient(155deg,#123e38,#1a7a6e)}.eyebrow{display:inline-flex;padding:8px 12px;border-radius:999px;color:#cefff5;background:rgba(255,255,255,.12);font-size:.76rem;font-weight:800}.request-aside h1{margin:20px 0 15px;font-family:"Playfair Display",Georgia,serif;font-size:2.65rem;line-height:1;letter-spacing:-.04em}.request-aside p{margin:0;color:rgba(239,255,251,.75);line-height:1.65}.pharmacy-summary{margin-top:42px;padding:18px;border:1px solid rgba(255,255,255,.14);border-radius:17px;background:rgba(255,255,255,.1)}.pharmacy-summary small{display:block;margin-bottom:5px;color:#a4e5d8;font-size:.72rem;font-weight:800;letter-spacing:.08em;text-transform:uppercase}.pharmacy-summary strong{font-size:1.02rem}.request-form{padding:40px}.field{display:grid;gap:8px;margin-bottom:21px}.field label{color:#315650;font-size:.87rem;font-weight:800}.field input,.field textarea{box-sizing:border-box;width:100%;border:1px solid rgba(26,122,110,.18);border-radius:13px;outline:none;color:#173632;background:#fbfffe;font:inherit}.field input{height:48px;padding:0 14px}.field textarea{min-height:124px;padding:13px 14px;resize:vertical}.field input:focus,.field textarea:focus{border-color:#1a7a6e;box-shadow:0 0 0 4px rgba(26,122,110,.1)}.file-box{padding:15px;border:1px dashed rgba(26,122,110,.35);border-radius:14px;background:#f4fcfa}.file-box input{font-size:.88rem}.file-note{display:block;margin-top:8px;color:#728985;font-size:.78rem}.submit-btn{width:100%;min-height:50px;border:0;border-radius:14px;color:#fff;background:linear-gradient(135deg,#1a7a6e,#36b9a5);box-shadow:0 13px 25px rgba(26,122,110,.22);font:inherit;font-size:.94rem;font-weight:800;cursor:pointer}.submit-btn:hover{filter:brightness(.97)}@media(max-width:700px){.request-page{width:min(100% - 28px,920px);padding-top:36px}.request-card{grid-template-columns:1fr}.request-aside,.request-form{padding:30px 24px}.pharmacy-summary{margin-top:28px}}
</style></head><body>
<?php include('header.php'); ?>
<main class="request-page"><a class="back-link" href="ViewPharmacy.php">← Back to pharmacies</a><section class="request-card"><aside class="request-aside"><span class="eyebrow">Medicine support</span><h1>Send a prescription.</h1><p>Tell the pharmacy what you need and attach a clear prescription. They will confirm the amount and next steps.</p><div class="pharmacy-summary"><small>Sending to</small><strong><?php echo $data['pharmacy_name']; ?></strong></div></aside><form class="request-form" method="post" enctype="multipart/form-data"><div class="field"><label for="medicine">Medicine needed</label><input id="medicine" type="text" name="txt_medicine" required></div><div class="field"><label for="message">Message</label><textarea id="message" name="txt_message" required></textarea></div><div class="field"><label for="prescription">Upload prescription</label><div class="file-box"><input id="prescription" type="file" name="file_prescription" accept=".jpg,.jpeg,.png,.pdf" required><span class="file-note">Accepted formats: JPG, JPEG, PNG, PDF</span></div></div><button class="submit-btn" type="submit" name="btn_submit">Send request</button></form></section></main>
<script>
var pendingMedicines=<?php echo json_encode($pendingMedicines, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
document.querySelector('.request-form').addEventListener('submit', function(event) {
    var medicine=document.getElementById('medicine').value.trim().toLowerCase();
    var duplicate=pendingMedicines.some(function(item) { return item.trim().toLowerCase() === medicine; });
    if(duplicate && !confirm('You already have a pending or accepted request for this medicine at this pharmacy. Do you want to continue?')) {
        event.preventDefault();
    }
});
</script>
<?php include('footer.php'); ?>
</body></html>
