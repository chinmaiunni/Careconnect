<?php
session_start();
include('../Assets/Connection/Connection.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once('../Assets/PHPMailer/src/Exception.php');
require_once('../Assets/PHPMailer/src/PHPMailer.php');
require_once('../Assets/PHPMailer/src/SMTP.php');

if (!isset($_SESSION['reset_csrf'])) {
    $_SESSION['reset_csrf'] = bin2hex(random_bytes(32));
}
$message = '';
$error = '';
$configPath = 'C:/xampp/careconnect-smtp.ini';

if (isset($_SESSION['password_reset']) && time() > $_SESSION['password_reset']['expires']) {
    unset($_SESSION['password_reset']);
    $error = 'Your OTP has expired. Please request a new one.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $action = $_POST['action'] ?? '';

    if (!hash_equals($_SESSION['reset_csrf'], $token)) {
        $error = 'Invalid request. Please refresh and try again.';
    } elseif ($action === 'request' || ($action === 'resend' && !empty($_SESSION['reset_email']) && empty($_SESSION['password_reset']['verified']))) {
        $email = $action === 'resend' ? $_SESSION['reset_email'] : trim($_POST['email'] ?? '');
        $lastRequest = $_SESSION['reset_last_request'] ?? 0;
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Enter a valid email address.';
        } elseif (time() - $lastRequest < 180) {
            $error = 'Please wait three minutes before requesting another OTP.';
        } elseif (!is_readable($configPath)) {
            $error = 'Email service is not configured. Please contact the administrator.';
        } else {
            $mailConfig = parse_ini_file($configPath, false, INI_SCANNER_RAW);
            if (!$mailConfig || empty($mailConfig['username']) || empty($mailConfig['password']) || $mailConfig['password'] === 'YOUR_APP_PASSWORD') {
                $error = 'Email service is not configured. Please contact the administrator.';
            } else {
                $_SESSION['reset_last_request'] = time();
                unset($_SESSION['password_reset']);
                $stmt = $con->prepare('SELECT login_id, login_email FROM tbl_login WHERE login_email=? LIMIT 1');
                $stmt->bind_param('s', $email);
                $stmt->execute();
                $stmt->bind_result($loginId, $registeredEmail);
                $found = $stmt->fetch();
                $stmt->close();

                $otp = (string)random_int(100000, 999999);
                $sent = false;
                if ($found) {
                    try {
                        $mail = new PHPMailer(true);
                        $mail->isSMTP();
                        $mail->Host = 'smtp.gmail.com';
                        $mail->SMTPAuth = true;
                        $mail->Username = $mailConfig['username'];
                        $mail->Password = str_replace(' ', '', $mailConfig['password']);
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                        $mail->Port = 587;
                        $mail->Timeout = 10;
                        $mail->setFrom($mailConfig['username'], 'CareConnect');
                        $mail->addAddress($registeredEmail);
                        $mail->Subject = 'CareConnect password reset OTP';
                        $mail->Body = "Your CareConnect password reset OTP is: ".$otp."\n\nIt expires in 3 minutes. If you did not request this, ignore this email.";
                        $mail->send();
                        $sent = true;
                    } catch (Exception $e) {
                        $error = 'Unable to send email right now. Please try again later.';
                    }
                }

                if (!$error) {
                    session_regenerate_id(true);
                    $_SESSION['reset_email'] = $email;
                    $_SESSION['password_reset'] = [
                        'login_id' => $found && $sent ? (int)$loginId : 0,
                        'email' => $email,
                        'otp_hash' => hash('sha256', $otp),
                        'expires' => time() + 180,
                        'attempts' => 0,
                        'verified' => false
                    ];
                    $message = 'If the email is registered, an OTP has been sent. Check your inbox and spam folder.';
                }
            }
        }
    } elseif ($action === 'verify' && isset($_SESSION['password_reset'])) {
        $otp = trim($_POST['otp'] ?? '');
        $reset = &$_SESSION['password_reset'];
        if ($reset['verified']) {
            $error = 'OTP has already been verified.';
        } elseif (!preg_match('/^[0-9]{6}$/', $otp)) {
            $error = 'Enter the 6-digit OTP.';
        } else {
            $reset['attempts']++;
            if ($reset['login_id'] > 0 && hash_equals($reset['otp_hash'], hash('sha256', $otp))) {
                $reset['verified'] = true;
                unset($reset['otp_hash']);
                session_regenerate_id(true);
                $message = 'OTP verified. Set your new password.';
            } elseif ($reset['attempts'] >= 5) {
                unset($_SESSION['password_reset']);
                $error = 'Too many incorrect attempts. Request a new OTP.';
            } else {
                $error = 'Incorrect OTP. Please try again.';
            }
        }
    } elseif ($action === 'reset' && !empty($_SESSION['password_reset']['verified'])) {
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        if (strlen($newPassword) < 6 || strlen($newPassword) > 50 || trim($newPassword) === '') {
            $error = 'Password must be between 6 and 50 characters.';
        } elseif ($newPassword !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } else {
            $loginId = (int)$_SESSION['password_reset']['login_id'];
            $stmt = $con->prepare('UPDATE tbl_login SET login_password=? WHERE login_id=?');
            $stmt->bind_param('si', $newPassword, $loginId);
            if ($stmt->execute()) {
                unset($_SESSION['password_reset']);
                unset($_SESSION['reset_email']);
                session_regenerate_id(true);
                $_SESSION['reset_success'] = true;
                header('Location: Login.php');
                exit;
            } else {
                $error = 'Unable to reset password. Please try again.';
            }
            $stmt->close();
        }
    } else {
        $error = 'Please request a new OTP.';
    }
}

$reset = $_SESSION['password_reset'] ?? null;
function resetEscape($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>CareConnect - Forgot Password</title>
<style>
body{margin:0;font-family:Arial,sans-serif;color:#173632;background:linear-gradient(135deg,#edf8f6,#f7fbff);min-height:100vh;display:flex;align-items:center;justify-content:center}
.card{width:min(420px,calc(100% - 72px));background:#fff;padding:32px;border-radius:18px;box-shadow:0 18px 45px rgba(31,75,70,.14)}
h1{margin:0 0 12px;color:#123f39;font-size:26px}p{line-height:1.5;color:#607370}label{display:block;font-weight:bold;margin:18px 0 8px}
input{box-sizing:border-box;width:100%;padding:12px;border:1px solid #c9deda;border-radius:8px;font-size:15px}
button{width:100%;margin-top:20px;padding:12px;border:0;border-radius:8px;background:#13796d;color:white;font-weight:bold;cursor:pointer}
a{color:#13796d;font-weight:bold}.error{color:#a23d3d}.message{color:#13796d}
</style>
</head>
<body><main class="card">
<h1>Forgot Password</h1>
<?php if ($error !== '') { ?><p class="error" role="alert"><?php echo resetEscape($error); ?></p><?php } ?>
<?php if ($message !== '') { ?><p class="message" role="status"><?php echo resetEscape($message); ?></p><?php } ?>
<?php if (!$reset) { ?>
<p>Enter your registered email to receive a password reset OTP.</p>
<form method="post">
<input type="hidden" name="csrf_token" value="<?php echo resetEscape($_SESSION['reset_csrf']); ?>" />
<input type="hidden" name="action" value="request" />
<label for="email">Email address</label><input type="email" id="email" name="email" required />
<button type="submit">Send OTP</button>
</form>
<?php if (!empty($_SESSION['reset_email'])) { ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?php echo resetEscape($_SESSION['reset_csrf']); ?>" />
<input type="hidden" name="action" value="resend" />
<button type="submit">Resend OTP</button>
</form>
<?php } ?>
<?php } elseif (!$reset['verified']) { ?>
<p>Enter the 6-digit OTP sent to your email. It expires in 3 minutes. You can resend it after 3 minutes.</p>
<form method="post">
<input type="hidden" name="csrf_token" value="<?php echo resetEscape($_SESSION['reset_csrf']); ?>" />
<input type="hidden" name="action" value="verify" />
<label for="otp">OTP</label><input type="text" id="otp" name="otp" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required />
<button type="submit">Verify OTP</button>
</form>
<form method="post">
<input type="hidden" name="csrf_token" value="<?php echo resetEscape($_SESSION['reset_csrf']); ?>" />
<input type="hidden" name="action" value="resend" />
<button type="submit">Resend OTP</button>
</form>
<?php } else { ?>
<p>Enter and confirm your new password.</p>
<form method="post">
<input type="hidden" name="csrf_token" value="<?php echo resetEscape($_SESSION['reset_csrf']); ?>" />
<input type="hidden" name="action" value="reset" />
<label for="new_password">New password</label><input type="password" id="new_password" name="new_password" minlength="6" maxlength="50" required />
<label for="confirm_password">Confirm password</label><input type="password" id="confirm_password" name="confirm_password" minlength="6" maxlength="50" required />
<button type="submit">Reset Password</button>
</form>
<?php } ?>
<p><a href="Login.php">Back to login</a></p>
</main></body></html>
