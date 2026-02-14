<?php 
include_once("../config/config.php");
include_once("../config/database.php");
include_once("../includes/mailer.php");

$code = rand(100000, 999999);


if(isset($_POST['by_email'])) {
    $email = $_POST['email'];

    // check user
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM users WHERE email='$email'"));

    if($user == 0) {
        $_SESSION['error'] = "No Account found!";
        header("Location: forgot_email.php");
        exit;
    }

    $to = $email;
    $subject = "Password Reset Code";
    // HTML message
    $htmlMessage = '
    <div style="font-family: Arial, sans-serif; text-align: center; padding: 30px; background-color: #f9f9f9;">
        <h2 style="color: #333;">Forgot Your Password?</h2>
        <p style="color: #555; font-size: 16px; line-height: 1.5;">
            You requested to reset your password for your Elegance Salon account.
            Use the code below to reset your password. This code is valid for the next 15 minutes.
        </p>

        <div style="margin: 30px 0;">
            <span style="
                display: inline-block;
                font-size: 35px;
                font-weight: bolder;
                padding: 15px 25px;
                color: black;
                letter-spacing: 10px;
            ">' . htmlspecialchars($code) . '</span>
        </div>

        <p style="color: #777; font-size: 14px;">
            If you did not request a password reset, please ignore this email.
        </p>
    </div>
    ';
    
    // “Email feature implemented using EmailJS => path '../includes/mailer.php'.
    // Disabled for security before submission.”

    if(sendEmail($to, $subject, $htmlMessage)){
        $_SESSION['reset_code'] = $code;
        $_SESSION['user_email'] = $email;
        $_SESSION['success'] = "OTP sent successfully";

        header("Location: send_code.php");
        exit;
    } else {
        $_SESSION['error'] = "Email sending failed";

        header("Location: forgot_email.php");
        exit;
    }  
}

if(isset($_POST['by_phone'])) {
    $phone = $_POST['phone'];

    // check user
    $query = mysqli_query($conn, "SELECT id FROM users WHERE phone='$phone'");

    if(mysqli_fetch_assoc($query) == 0) {
        $_SESSION['error'] = 'No Account found!';
        header("Location: forgot_phone.php");
        exit;
    }

    // SMS (placeholder API will be implemented in future)

    $_SESSION['user_phone'] = $phone;

}
    header("Location: verify_code.php");
    exit;

?>