<?php
session_start();
include('../Assets/Connection/Connection.php');

if(isset($_POST["btn_login"]))
{
    $Email=trim($_POST['txt_email']);
    $Password=$_POST['txt_pwd'];

    $login="SELECT * FROM tbl_login
            WHERE login_email='".$Email."'
            AND login_password='".$Password."'";

    $rowlogin=$con->query($login);

    if($datalogin=$rowlogin->fetch_assoc())
    {
        if($datalogin['login_type']=="User")
        {
            $user="SELECT * FROM tbl_newuser
                   WHERE login_id='".$datalogin['login_id']."'";
            $rowuser=$con->query($user);

            if($datauser=$rowuser->fetch_assoc())
            {
                $_SESSION['uid']=$datauser['user_id'];
                $_SESSION['uname']=$datauser['user_name'];

                header('location:../User/Homepage.php');
            }
        }
        else if($datalogin['login_type']=="Admin")
        {
            $admin="SELECT * FROM tbl_admindetails
                    WHERE login_id='".$datalogin['login_id']."'";
            $rowadmin=$con->query($admin);

            if($dataadmin=$rowadmin->fetch_assoc())
            {
                $_SESSION['aid']=$dataadmin['admin_id'];
                $_SESSION['aname']=$dataadmin['admin_name'];

                header('location:../Admin/Homepage.php');
            }
        }
        else if($datalogin['login_type']=="Nurse")
        {
            $nurse="SELECT * FROM tbl_homenurse
                    WHERE login_id='".$datalogin['login_id']."'";
            $rownurse=$con->query($nurse);

            if($datanurse=$rownurse->fetch_assoc())
            {
                if($datanurse['nurse_status']==1)
                {
                    $_SESSION['nid']=$datanurse['nurse_id'];
                    $_SESSION['nname']=$datanurse['nurse_name'];

                    header('location:../Homenurse/Homepage.php');
                }
                else if($datanurse['nurse_status']==0)
                {
                    ?>
                    <script>
                    alert("Your home nurse registration is waiting for admin approval");
                    window.location="Login.php";
                    </script>
                    <?php
                }
                else
                {
                    ?>
                    <script>
                    alert("Your home nurse registration has been rejected by admin");
                    window.location="Login.php";
                    </script>
                    <?php
                }
            }
        }
        else if($datalogin['login_type']=="Pharmacy")
        {
            $pharmacy="SELECT * FROM tbl_pharmacy
                       WHERE login_id='".$datalogin['login_id']."'";
            $rowpharmacy=$con->query($pharmacy);

            if($datapharmacy=$rowpharmacy->fetch_assoc())
            {
                if($datapharmacy['pharmacy_status']==1)
                {
                    $_SESSION['pid']=$datapharmacy['pharmacy_id'];
                    $_SESSION['pname']=$datapharmacy['pharmacy_name'];

                    header('location:../Pharmacy/Homepage.php');
                }
                else if($datapharmacy['pharmacy_status']==0)
                {
                    ?>
                    <script>
                    alert("Your pharmacy registration is waiting for admin approval");
                    window.location="Login.php";
                    </script>
                    <?php
                }
                else
                {
                    ?>
                    <script>
                    alert("Your pharmacy registration has been rejected by admin");
                    window.location="Login.php";
                    </script>
                    <?php
                }
            }
        }
    }
    else
    {
        ?>
        <script>
        alert("Invalid Login Details");
        window.location="Login.php";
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
<title>CareConnect Login</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet" />
<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    font-family: "DM Sans", Arial, sans-serif;
    color: #173632;
    background:
        radial-gradient(circle at 18% 12%, rgba(49, 202, 179, 0.28), transparent 28%),
        radial-gradient(circle at 92% 8%, rgba(255, 255, 255, 0.86), transparent 24%),
        linear-gradient(135deg, #eefaf7 0%, #f8fffd 52%, #e8f6f3 100%);
    overflow-x: hidden;
}

body::before,
body::after {
    content: "";
    position: fixed;
    width: 360px;
    height: 360px;
    border-radius: 50%;
    pointer-events: none;
    z-index: 0;
}

body::before {
    left: -120px;
    bottom: -130px;
    background: rgba(26, 122, 110, 0.12);
}

body::after {
    right: -140px;
    top: 35%;
    background: rgba(45, 177, 158, 0.10);
}

.login-page {
    position: relative;
    z-index: 1;
    min-height: 100vh;
    display: grid;
    grid-template-columns: minmax(0, 1.12fr) minmax(380px, 0.88fr);
    align-items: center;
    gap: 46px;
    width: min(1220px, calc(100% - 40px));
    margin: 0 auto;
    padding: 44px 0;
}

.brand-panel {
    position: relative;
    min-height: 720px;
    padding: 30px;
    border: 1px solid rgba(255, 255, 255, 0.74);
    border-radius: 36px;
    overflow: hidden;
    background: #dff5ef;
    box-shadow: 0 36px 95px rgba(13, 30, 28, 0.18);
}

.brand-mark {
    position: relative;
    z-index: 3;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: #ffffff;
    font-size: 1.32rem;
    font-weight: 800;
    letter-spacing: -0.03em;
    text-decoration: none;
    text-shadow: 0 2px 14px rgba(0, 0, 0, 0.28);
}

.brand-icon {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    border-radius: 15px;
    color: #ffffff;
    background: linear-gradient(135deg, #1a7a6e, #43c8b4);
    box-shadow: 0 18px 35px rgba(26, 122, 110, 0.25);
}

.care-photo {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.photo-vignette {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(180deg, rgba(9, 32, 29, 0.20) 0%, rgba(9, 32, 29, 0.08) 32%, rgba(9, 32, 29, 0.78) 100%),
        linear-gradient(90deg, rgba(9, 32, 29, 0.42), rgba(9, 32, 29, 0.02) 58%);
    z-index: 1;
}

.story-content {
    position: absolute;
    left: 34px;
    right: 34px;
    bottom: 34px;
    z-index: 2;
    color: #ffffff;
}

.eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border: 1px solid rgba(255, 255, 255, 0.26);
    border-radius: 999px;
    color: #e9fffb;
    background: rgba(255, 255, 255, 0.14);
    backdrop-filter: blur(12px);
    font-size: 0.86rem;
    font-weight: 700;
}

.hero-title {
    max-width: 590px;
    margin: 24px 0 20px;
    color: #ffffff;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(3rem, 5.6vw, 5.35rem);
    line-height: 0.95;
    letter-spacing: -0.055em;
    text-shadow: 0 8px 34px rgba(0, 0, 0, 0.32);
}

.hero-title em {
    color: #bffff2;
}

.hero-copy {
    max-width: 540px;
    margin: 0;
    color: rgba(255, 255, 255, 0.86);
    font-size: 1.08rem;
    line-height: 1.85;
}

.floating-note {
    position: absolute;
    right: 28px;
    top: 104px;
    z-index: 3;
    width: 214px;
    padding: 16px;
    border: 1px solid rgba(255, 255, 255, 0.40);
    border-radius: 22px;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.18);
    box-shadow: 0 22px 55px rgba(9, 32, 29, 0.20);
    backdrop-filter: blur(16px);
}

.floating-note strong {
    display: block;
    margin-bottom: 5px;
    font-size: 0.95rem;
}

.floating-note span {
    display: block;
    color: rgba(255, 255, 255, 0.82);
    font-size: 0.82rem;
    line-height: 1.45;
}

.pulse-dot {
    width: 11px;
    height: 11px;
    display: inline-block;
    margin-right: 8px;
    border-radius: 50%;
    background: #83ffe8;
    box-shadow: 0 0 0 8px rgba(131, 255, 232, 0.16);
}

.mini-metrics {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    max-width: 520px;
    margin-top: 28px;
}

.metric {
    padding: 14px 12px;
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(12px);
}

.metric strong {
    display: block;
    color: #ffffff;
    font-size: 1.12rem;
}

.metric span {
    color: rgba(255, 255, 255, 0.78);
    font-size: 0.78rem;
}

.login-shell {
    position: relative;
}

.login-shell::before {
    content: "";
    position: absolute;
    inset: -22px;
    border-radius: 38px;
    background:
        linear-gradient(135deg, rgba(26, 122, 110, 0.18), rgba(255, 255, 255, 0.80)),
        radial-gradient(circle at top right, rgba(48, 207, 181, 0.22), transparent 36%);
    filter: blur(0.4px);
    z-index: -1;
}

.login-card {
    width: 100%;
    padding: 38px;
    border: 1px solid rgba(255, 255, 255, 0.82);
    border-radius: 32px;
    background: rgba(255, 255, 255, 0.88);
    box-shadow: 0 34px 90px rgba(13, 30, 28, 0.16);
    backdrop-filter: blur(20px);
}

.card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 32px;
}

.card-badge {
    padding: 8px 12px;
    border-radius: 999px;
    color: #1a7a6e;
    background: rgba(26, 122, 110, 0.09);
    font-size: 0.78rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.login-card h2 {
    margin: 0 0 8px;
    color: #102d29;
    font-size: 2.08rem;
    letter-spacing: -0.04em;
}

.login-card p {
    margin: 0;
    color: #6b7e7a;
    line-height: 1.65;
}

.form-group {
    margin-top: 22px;
}

.form-group label {
    display: block;
    margin-bottom: 9px;
    color: #274642;
    font-size: 0.92rem;
    font-weight: 700;
}

.input-wrap {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #1a7a6e;
    font-weight: 800;
}

.form-control {
    width: 100%;
    height: 56px;
    padding: 0 18px 0 46px;
    border: 1px solid rgba(26, 122, 110, 0.16);
    border-radius: 16px;
    outline: none;
    color: #173632;
    background: rgba(248, 252, 251, 0.9);
    font: inherit;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}

.form-control:focus {
    border-color: rgba(26, 122, 110, 0.58);
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(26, 122, 110, 0.10);
}

.login-button {
    width: 100%;
    height: 58px;
    margin-top: 28px;
    border: 0;
    border-radius: 18px;
    color: #ffffff;
    cursor: pointer;
    background: linear-gradient(135deg, #1a7a6e, #36b9a5);
    box-shadow: 0 18px 34px rgba(26, 122, 110, 0.28);
    font: inherit;
    font-weight: 800;
    letter-spacing: -0.01em;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.login-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 22px 42px rgba(26, 122, 110, 0.34);
}

.register-area {
    margin-top: 28px;
    padding-top: 24px;
    border-top: 1px solid rgba(26, 122, 110, 0.12);
}

.register-title {
    margin-bottom: 14px;
    color: #58706b;
    font-size: 0.9rem;
    font-weight: 700;
}

.register-grid {
    display: grid;
    gap: 10px;
}

.register-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 14px 15px;
    border: 1px solid rgba(26, 122, 110, 0.12);
    border-radius: 15px;
    color: #173632;
    background: rgba(255, 255, 255, 0.72);
    font-weight: 700;
    text-decoration: none;
    transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease;
}

.register-link span {
    color: #1a7a6e;
}

.register-link:hover {
    transform: translateX(4px);
    border-color: rgba(26, 122, 110, 0.32);
    background: #ffffff;
}

.home-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 20px;
    color: #60736f;
    font-size: 0.92rem;
    font-weight: 700;
    text-decoration: none;
}

.home-link:hover {
    color: #1a7a6e;
}

@media (max-width: 980px) {
    .login-page {
        grid-template-columns: 1fr;
        gap: 28px;
        padding: 28px 0;
    }

    .brand-panel {
        min-height: 620px;
    }

    .floating-note {
        top: 88px;
    }
}

@media (max-width: 540px) {
    .login-page {
        width: min(100% - 24px, 1180px);
    }

    .login-card {
        padding: 26px;
        border-radius: 24px;
    }

    .brand-panel {
        min-height: 560px;
        padding: 22px;
        border-radius: 26px;
    }

    .story-content {
        left: 22px;
        right: 22px;
        bottom: 22px;
    }

    .floating-note {
        left: 22px;
        right: 22px;
        top: 82px;
        width: auto;
    }

    .mini-metrics {
        grid-template-columns: 1fr;
    }

    .card-top {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>
</head>

<body>
<?php if (!empty($_SESSION['reset_success'])) { unset($_SESSION['reset_success']); ?>
<script>alert('Password reset successfully. Please log in with your new password.');</script>
<?php } ?>
<main class="login-page">
    <section class="brand-panel">
        <img src="../Assets/Templates/Main/images/careconnect-login-elder.png" alt="Happy older patient receiving home care" class="care-photo" />
        <div class="photo-vignette"></div>
        <a href="../index.php" class="brand-mark">
            <span class="brand-icon">+</span>
            <span>CareConnect</span>
        </a>

        <div class="story-content">
            <h1 class="hero-title">Welcome back to <em>better care.</em></h1>
            <p class="hero-copy">
                Sign in to manage home nurse bookings, medicine requests, payments, complaints, feedback, and provider updates from one elegant dashboard.
            </p>
            <div class="mini-metrics">
                <div class="metric"><strong>24/7</strong><span>Care access</span></div>
                <div class="metric"><strong>One</strong><span>Health space</span></div>
                <div class="metric"><strong>Fast</strong><span>Provider support</span></div>
            </div>
        </div>
    </section>

    <section class="login-shell">
        <form id="form1" name="form1" method="post" action="" class="login-card">
            <div class="card-top">
                <div>
                    <h2>Login</h2>
                    <p>Enter your registered email and password.</p>
                </div>
                <div class="card-badge">Care Portal</div>
            </div>

            <div class="form-group">
                <label for="txt_email">Email Address</label>
                <div class="input-wrap">
                    <span class="input-icon">@</span>
                    <input type="text" name="txt_email" id="txt_email" class="form-control" placeholder="you@example.com" required />
                </div>
            </div>

            <div class="form-group">
                <label for="txt_pwd">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">*</span>
                    <input type="password" name="txt_pwd" id="txt_pwd" class="form-control" placeholder="Enter your password" required />
                </div>
            </div>

            <p style="text-align:right; margin:0 0 18px;"><a href="ForgotPassword.php" style="color:#1a7a6e; font-weight:700;">Forgot Password?</a></p>
            <input type="submit" name="btn_login" id="btn_login" value="Login to Dashboard" class="login-button" />

            <div class="register-area">
                <div class="register-title">Create a new CareConnect account</div>
                <div class="register-grid">
                    <a href="Userreg.php" class="register-link">New User <span>-></span></a>
                    <a href="Homenursereg.php" class="register-link">Home Nurse Registration <span>-></span></a>
                    <a href="Pharmacyreg.php" class="register-link">Pharmacy Registration <span>-></span></a>
                </div>
            </div>

            <a href="../index.php" class="home-link">Back to homepage</a>
        </form>
    </section>
</main>

</body>
</html>
