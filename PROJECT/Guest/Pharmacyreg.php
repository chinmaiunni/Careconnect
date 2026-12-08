<?php
include("../Assets/Connection/Connection.php");

if(isset($_POST["btn_submit"]))
{
    $Owner=trim($_POST['txt_name']);
    $Email=trim($_POST['txt_email']);
    $Contact=trim($_POST['txt_contact']);
    $Pname=trim($_POST['txt_pname']);
    $License=trim($_POST['txt_plno']);
    $Address=trim($_POST['txt_address']);
    $Place=(int)$_POST['sel_place'];
    $DeliveryAreas=array_values(array_unique(array_filter(array_map('intval', explode(',', $_POST['delivery_places'] ?? '')))));
    $Password=$_POST['txt_password'];
    $Cpassword=$_POST['txt_cpassword'];

    if($Password != $Cpassword)
    {
        ?>
        <script>
            alert("Password Mismatch");
        </script>
        <?php
    }
    else if(empty($DeliveryAreas))
    {
        ?>
        <script>
            alert("Select at least one delivery area");
        </script>
        <?php
    }
    else
    {
        $validAreaIds=[];
        foreach($DeliveryAreas as $areaId)
        {
            $areaCheck=$con->query("select place_id from tbl_place where place_id='".$areaId."'");
            if($areaCheck && $areaCheck->num_rows>0) { $validAreaIds[]=$areaId; }
        }
        $DeliveryAreas=array_values(array_unique($validAreaIds));

        if(empty($DeliveryAreas))
        {
            ?>
            <script>alert("Select valid delivery areas");</script>
            <?php
        }
        else
        {
        $DeliveryAreas=implode(',', $DeliveryAreas);
        $Photo=$_FILES['file_photo']['name'];
        $PhotoTmp=$_FILES['file_photo']['tmp_name'];
        $PhotoExt=strtolower(pathinfo($Photo,PATHINFO_EXTENSION));

        $Proof=$_FILES['file_proof']['name'];
        $ProofTmp=$_FILES['file_proof']['tmp_name'];
        $ProofExt=strtolower(pathinfo($Proof,PATHINFO_EXTENSION));

            $checkQry="select * from tbl_login
                       where login_email='".$Email."'";
            $checkResult=$con->query($checkQry);

            $checkPharmacyQry="select * from tbl_pharmacy
                       where pharmacy_contact='".$Contact."'
                       or pharmacy_license='".$License."'";
            $checkPharmacyResult=$con->query($checkPharmacyQry);

            if($checkResult->num_rows>0 || $checkPharmacyResult->num_rows>0)
            {
                ?>
                <script>
                    alert("Email, contact number or license number already registered");
                </script>
                <?php
            }
            else
            {
                $Photo="Pharmacy_".time().".".$PhotoExt;
                $Proof="PharmacyProof_".time().".".$ProofExt;

                $con->begin_transaction();

                $insLogin="insert into tbl_login
                (
                    login_email,
                    login_password,
                    login_type
                )
                values
                (
                    '".$Email."',
                    '".$Password."',
                    'Pharmacy'
                )";

                if($con->query($insLogin))
                {
                    $loginId=$con->insert_id;

                    move_uploaded_file($PhotoTmp,"../Assets/File/Pharmacy/".$Photo);
                    move_uploaded_file($ProofTmp,"../Assets/File/Proof/".$Proof);

                    $insQry="INSERT INTO tbl_pharmacy(pharmacy_owner,pharmacy_contact,pharmacy_name,pharmacy_license,place_id,pharmacy_delivery_areas,pharmacy_address,pharmacy_photo,pharmacy_proof,login_id)
                    VALUES('".$Owner."','".$Contact."','".$Pname."','".$License."','".$Place."','".$DeliveryAreas."','".$Address."','".$Photo."','".$Proof."','".$loginId."')";

                    if($con->query($insQry))
                    {
                        $con->commit();
                        ?>
                        <script>
                            alert("Registration Successful. Please wait for admin approval");
                            window.location="Login.php";
                        </script>
                        <?php
                    }
                    else
                    {
                        $con->rollback();
                        ?>
                        <script>
                            alert("Registration Failed");
                        </script>
                        <?php
                    }
                }
                else
                {
                    $con->rollback();
                    ?>
                    <script>
                        alert("Registration Failed");
                    </script>
                    <?php
                }
            }
        }
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Pharmacy Registration</title>
<style>
body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:linear-gradient(135deg,#edf8f6,#f7fbff);
    color:#183633;
}

.register-header{
    width:760px;
    margin:35px auto 15px;
    text-align:center;
}

.register-header span{
    display:inline-block;
    background:#dff4ef;
    color:#13796d;
    padding:7px 14px;
    border-radius:20px;
    font-size:13px;
    font-weight:bold;
}

.register-header h2{
    margin:14px 0 6px;
    color:#123f39;
}

.register-header p{
    margin:0;
    color:#607370;
}

.register-header a{
    color:#13796d;
    text-decoration:none;
    font-weight:bold;
}

form{
    width:760px;
    margin:0 auto 40px;
    background:#ffffff;
    padding:26px;
    border-radius:14px;
    box-shadow:0 18px 45px rgba(31,75,70,0.14);
}

table{
    width:100%;
    border:none;
    border-collapse:separate;
    border-spacing:0 12px;
}

td{
    border:none;
    padding:7px;
    vertical-align:middle;
}

td:first-child{
    width:230px;
    font-weight:bold;
    color:#234b46;
}

input[type=text],
input[type=email],
input[type=password],
input[type=date],
input[type=number],
input[type=file],
select,
textarea{
    width:100%;
    padding:11px;
    border:1px solid #c9deda;
    border-radius:8px;
    box-sizing:border-box;
    font-size:14px;
}

.delivery-search{position:relative;}
.delivery-search input{width:100%;padding:11px;border:1px solid #c9deda;border-radius:8px;box-sizing:border-box;font-size:14px;}
.place-results{display:none;position:absolute;z-index:3;top:calc(100% + 4px);left:0;right:0;max-height:180px;overflow-y:auto;background:#fff;border:1px solid #c9deda;border-radius:8px;box-shadow:0 10px 24px rgba(31,75,70,.14);}
.place-result{display:block;width:100%;padding:10px 12px;border:0;border-bottom:1px solid #eef4f2;background:#fff;text-align:left;cursor:pointer;color:#234b46;}
.place-result:hover{background:#edf8f6;}
.delivery-chips{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;min-height:16px;}
.delivery-chip{display:inline-flex;align-items:center;gap:7px;padding:7px 10px;border-radius:999px;background:#dff4ef;color:#13796d;font-size:13px;font-weight:bold;}
.delivery-chip button{border:0;background:transparent;color:#13796d;font-size:17px;line-height:1;cursor:pointer;padding:0;}
.delivery-help{display:block;margin-top:7px;color:#607370;font-size:12px;}

textarea{
    min-height:85px;
    resize:vertical;
}

input[type=submit],
input[type=reset]{
    border:none;
    padding:11px 22px;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

input[type=submit]{
    background:#13796d;
    color:#ffffff;
}

input[type=reset]{
    background:#e8f1ef;
    color:#244a45;
}
</style>
</head>

<body>
<div class="register-header">
    <span>Pharmacy Registration</span>
    <h2>Register Your Pharmacy</h2>
    <p>Admin approval is required before login. Already registered? <a href="Login.php">Login here</a></p>
</div>

<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="500" border="1">
    <tr>
      <td>Owner Name</td>
      <td>
        <input type="text" name="txt_name" id="txt_name" required pattern="^[A-Z][a-zA-Z ]*$" title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter" />
      </td>
    </tr>

    <tr>
      <td>Email</td>
      <td>
        <input type="email" name="txt_email" id="txt_email" required />
      </td>
    </tr>

    <tr>
      <td>Contact</td>
      <td>
        <input type="text" name="txt_contact" id="txt_contact" required pattern="[7-9]{1}[0-9]{9}" maxlength="10" title="Phone number with 7-9 and remaing 9 digit with 0-9" />
      </td>
    </tr>

    <tr>
      <td>Pharmacy Name</td>
      <td>
        <input type="text" name="txt_pname" id="txt_pname" required />
      </td>
    </tr>

    <tr>
      <td>License Number</td>
      <td>
        <input type="text" name="txt_plno" id="txt_plno" required />
      </td>
    </tr>

    <tr>
      <td>Address</td>
      <td>
        <textarea name="txt_address" id="txt_address" cols="45" rows="5" required></textarea>
      </td>
    </tr>

    <tr>
      <td>District</td>
      <td>
        <select name="sel_district" id="sel_district" onChange="getPlace(this.value)" required>
          <option value="">--Select District--</option>
          <?php
          $selQry="select * from tbl_district";
          $result=$con->query($selQry);
          while($row=$result->fetch_assoc())
          {
          ?>
          <option value="<?php echo $row['district_id']; ?>">
            <?php echo $row['district_name']; ?>
          </option>
          <?php
          }
          ?>
        </select>
      </td>
    </tr>

    <tr>
      <td>Place</td>
      <td>
        <select name="sel_place" id="sel_place" required>
          <option value="">--Select Place--</option>
        </select>
      </td>
    </tr>

    <tr>
      <td>Delivery Areas</td>
      <td>
        <div class="delivery-search">
          <input type="text" id="delivery_place_search" autocomplete="off" placeholder="Type a place name and select it" />
          <div id="place_results" class="place-results"></div>
        </div>
        <div id="delivery_chips" class="delivery-chips"></div>
        <input type="hidden" name="delivery_places" id="delivery_places" required />
        <small class="delivery-help">Search and add every place where you offer delivery.</small>
      </td>
    </tr>

    <tr>
      <td>Password</td>
      <td>
        <input type="password" name="txt_password" id="txt_password" required minlength="6" title="Password must contain minimum 6 characters" />
      </td>
    </tr>

    <tr>
      <td>Confirm Password</td>
      <td>
        <input type="password" name="txt_cpassword" id="txt_cpassword" required />
      </td>
    </tr>

    <tr>
      <td>Photo</td>
      <td>
        <input type="file" name="file_photo" id="file_photo" accept=".jpg,.jpeg,.png" required />
      </td>
    </tr>

    <tr>
      <td>Proof</td>
      <td>
        <input type="file" name="file_proof" id="file_proof" accept=".jpg,.jpeg,.png,.pdf" required />
      </td>
    </tr>

    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Register" />
        <input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" />
      </td>
    </tr>
  </table>
</form>

<script src="../Assets/JQ/jQuery.js"></script>

<script>
function getPlace(did)
{
    $.ajax({
        url:"../Assets/AjaxPages/AjaxPlace.php?did="+did,
        success:function(result)
        {
            $("#sel_place").html(result);
        }
    });
}

var allPlaces=<?php
$placeData=[];
$placeQuery=$con->query("select p.place_id,p.place_name,d.district_name from tbl_place p inner join tbl_district d on d.district_id=p.district_id order by p.place_name");
while($placeRow=$placeQuery->fetch_assoc()) { $placeData[]=$placeRow; }
echo json_encode($placeData);
?>;
var selectedDeliveryPlaces=[];
var searchInput=document.getElementById('delivery_place_search');
var resultsBox=document.getElementById('place_results');

function renderDeliveryAreas() {
    document.getElementById('delivery_places').value=selectedDeliveryPlaces.map(function(place){ return place.place_id; }).join(',');
    document.getElementById('delivery_chips').innerHTML=selectedDeliveryPlaces.map(function(place){
        return '<span class="delivery-chip">'+place.place_name+' <button type="button" data-place-id="'+place.place_id+'" aria-label="Remove '+place.place_name+'">&times;</button></span>';
    }).join('');
    document.querySelectorAll('.delivery-chip button').forEach(function(button){
        button.addEventListener('click', function(){
            selectedDeliveryPlaces=selectedDeliveryPlaces.filter(function(place){ return String(place.place_id)!==button.dataset.placeId; });
            renderDeliveryAreas();
        });
    });
}

function addDeliveryArea(place) {
    if(!selectedDeliveryPlaces.some(function(item){ return String(item.place_id)===String(place.place_id); })) {
        selectedDeliveryPlaces.push(place);
        renderDeliveryAreas();
    }
    searchInput.value='';
    resultsBox.style.display='none';
}

searchInput.addEventListener('input', function(){
    var term=this.value.trim().toLowerCase();
    if(term.length<2) { resultsBox.style.display='none'; return; }
    var matches=allPlaces.filter(function(place){ return place.place_name.toLowerCase().indexOf(term)!==-1; }).slice(0,8);
    resultsBox.innerHTML=matches.map(function(place){ return '<button type="button" class="place-result" data-place-id="'+place.place_id+'">'+place.place_name+' <small>('+place.district_name+')</small></button>'; }).join('');
    resultsBox.style.display=matches.length ? 'block' : 'none';
    document.querySelectorAll('.place-result').forEach(function(button){
        button.addEventListener('click', function(){
            addDeliveryArea(allPlaces.find(function(place){ return String(place.place_id)===button.dataset.placeId; }));
        });
    });
});

document.getElementById('sel_place').addEventListener('change', function(){
    var registeredPlace=allPlaces.find(function(place){ return String(place.place_id)===String(document.getElementById('sel_place').value); });
    if(registeredPlace) { addDeliveryArea(registeredPlace); }
});

document.getElementById('form1').addEventListener('submit', function(event){
    if(selectedDeliveryPlaces.length===0) { event.preventDefault(); alert('Select at least one delivery area'); }
});
</script>

</body>
</html>
